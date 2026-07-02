<?php

namespace App\Http\Controllers\Student;

use App\Models\Event;
use App\Models\Team;
use App\Models\Student;
use App\Models\Sport;
use App\Models\SportRegistration;
use App\Models\StudentTeamMembership;
use App\Models\TeamJoinRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class TeamController extends StudentController
{
    /**
     * Display a listing of teams.
     * Students can see their own teams and all teams created by verified students.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $student = $this->student();
        
        // Get student's own teams (teams they are members of)
        $myTeams = Team::with(['event', 'sport', 'captain', 'viceCaptain', 'creator', 'members'])
            ->where(function($query) use ($student) {
                $query->where('captain_id', $student->id)
                    ->orWhere('vice_captain_id', $student->id)
                    ->orWhereHas('members', function($q) use ($student) {
                        $q->where('student_id', $student->id);
                    });
            })
            ->latest()
            ->get();
        
        // Get all available teams (excluding teams student is already member of)
        $allTeams = Team::with(['event', 'sport', 'captain', 'viceCaptain', 'creator', 'members'])
            ->where('status', 'approved') // Only show approved teams
            ->whereDoesntHave('members', function($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->where('captain_id', '!=', $student->id)
            ->where('vice_captain_id', '!=', $student->id)
            ->latest()
            ->paginate(10);

        // Get student's join requests to show status
        $joinRequests = TeamJoinRequest::where('student_id', $student->id)
            ->with('team')
            ->get()
            ->keyBy('team_id');
        
        // Check if student can create teams (is verified and has approved event registrations)
        $canCreateTeam = $student->isVerified() && $student->eventRegistrations()->where('status', 'approved')->exists();
        
        return view('student.teams.index', compact('myTeams', 'allTeams', 'joinRequests', 'canCreateTeam'));
    }

    /**
     * Show the form for creating a new team.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $student = $this->student();
        
        // Only verified students with approved sport registrations can create teams
        if (!$student->isVerified()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Only verified students can create teams.');
        }
        
        if (!$student->sportRegistrations()->approved()->exists()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You must have at least one approved sport registration to create a team.');
        }
        
        // Get student's approved sport registrations
        $approvedRegistrations = $student->sportRegistrations()
            ->approved()
            ->with(['sport'])
            ->get();

        // Group sports by type
        $individualRegistrations = $approvedRegistrations->filter(fn($reg) => $reg->sport->type === 'individual');
        $teamRegistrations = $approvedRegistrations->filter(fn($reg) => $reg->sport->type === 'team');

        // Format sports data for JavaScript
        $sportsByType = [
            'individual' => $individualRegistrations->groupBy('sport.category')->map(function($registrations, $category) {
                return $registrations->map(fn($reg) => [
                    'id' => $reg->sport->id,
                    'name' => $reg->sport->name,
                    'category' => $reg->sport->category,
                    'type' => $reg->sport->type,
                    'max_players' => $reg->sport->max_players,
                ])->unique('id')->values();
            })->values()->flatten(1),
            'team' => $teamRegistrations->map(fn($reg) => [
                'id' => $reg->sport->id,
                'name' => $reg->sport->name,
                'category' => $reg->sport->category,
                'type' => $reg->sport->type,
                'max_players' => $reg->sport->max_players,
            ])->unique('id')->values()
        ];

        // Get eligible students (peers with approved registrations)
        $eligibleStudents = Student::with('user', 'department')
            ->where('id', '!=', $student->id)
            ->whereHas('sportRegistrations', fn($q) => $q->approved())
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->user->name,
                'registration_number' => $s->registration_number,
                'department' => $s->department?->name ?? 'N/A',
                'performance_index' => $this->calculatePerformanceIndex($s),
            ]);
        
        return view('student.teams.create', compact('sportsByType', 'eligibleStudents'));
    }

    /**
     * Store a newly created team in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $student = $this->student();
        
        // Only verified students with approved registrations can create teams
        if (!$student->isVerified()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Only verified students can create teams.');
        }
        
        if (!$student->sportRegistrations()->approved()->exists()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You must have at least one approved sport registration to create a team.');
        }
        
        $teamType = $request->input('team_type');
        
        // Validate team type
        if (!in_array($teamType, ['individual', 'team'])) {
            return redirect()->route('student.teams.create')
                ->with('error', 'Invalid team type selected.');
        }
        
        // Get the sport and validate it matches the team type
        $sport = Sport::find($request->input('sport_id'));
        if (!$sport || $sport->type !== $teamType) {
            return redirect()->route('student.teams.create', ['type' => $teamType])
                ->with('error', 'Selected sport does not match the team type.')
                ->withInput();
        }
        
        // Determine max_players based on team type and sport limits
        $sportMaxPlayers = (int) ($sport->max_players ?? 0);
        $minPlayers = $teamType === 'team' ? 2 : 1;
        $maxAllowed = $teamType === 'individual'
            ? max($sportMaxPlayers, 5)
            : max($sportMaxPlayers, 50);
        $maxPlayers = (int) $request->input('max_players', max($sportMaxPlayers, $minPlayers));
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_id' => 'required|exists:sports,id',
            'team_type' => 'required|in:individual,team',
            'event_id' => 'nullable|exists:events,id',
            'max_players' => "required|integer|min:{$minPlayers}|max:{$maxAllowed}",
            'notes' => 'nullable|string|max:1000',
            'invited_players' => 'nullable|array',
            'invited_players.*' => 'exists:students,id',
        ]);
        
        // Verify student has approved registration for this sport type
        $hasApprovedRegistration = $student->sportRegistrations()
            ->approved()
            ->whereHas('sport', function($q) use ($sport) {
                $q->where('id', $sport->id);
            })
            ->exists();
            
        if (!$hasApprovedRegistration) {
            return redirect()->route('student.teams.create', ['type' => $teamType])
                ->with('error', 'You must have an approved registration for this sport to create a team.')
                ->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            // Create the team (empty, no members added)
            $team = Team::create([
                'name' => $validated['name'],
                'sport_id' => $validated['sport_id'],
                'event_id' => $validated['event_id'] ?? null,
                'max_players' => $maxPlayers,
                'captain_id' => null,
                'status' => 'pending',
                'notes' => $validated['notes'],
                'team_type' => $teamType,
            ]);
            
            // Add invited players when the team can contain more than one member
            if ($maxPlayers > 1 && !empty($validated['invited_players'])) {
                $memberships = [];
                $currentCount = 1; // Creator already added
                
                foreach ($validated['invited_players'] as $playerId) {
                    // Skip if it's the creator
                    if ($playerId == $student->id) {
                        continue;
                    }
                    
                    // Stop adding when team is full
                    if ($currentCount >= $maxPlayers) {
                        break;
                    }
                    
                    // Verify the invited player has approved registration for this sport
                    $invitedStudent = Student::find($playerId);
                    if ($invitedStudent && $invitedStudent->sportRegistrations()
                        ->approved()
                        ->whereHas('sport', function($q) use ($sport) {
                            $q->where('id', $sport->id);
                        })
                        ->exists()) {
                        $memberships[] = [
                            'student_id' => $playerId,
                            'team_id' => $team->id,
                            'role' => 'member',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        $currentCount++;
                    }
                }
                
                // Insert all memberships at once
                if (!empty($memberships)) {
                    DB::table('student_team_memberships')->insert($memberships);
                }
            }
            
            DB::commit();
            
            return redirect()->route('student.teams.show', $team)
                ->with('success', 'Team created successfully! Your team is pending admin approval.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('student.teams.create', ['type' => $teamType])
                ->with('error', 'Failed to create team: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get eligible students for a specific sport (API endpoint).
     * Only returns students who have approved registration for the specified sport
     * and are NOT already in a team for that sport.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEligibleStudentsForSport(Request $request)
    {
        $sportId = $request->query('sport_id');
        $student = $this->student();

        if (!$sportId) {
            return response()->json(['eligible_students' => []], 200);
        }

        // Get student IDs already in teams for this sport
        $studentsInTeamsForSport = Student::whereHas('teams', function($query) use ($sportId) {
            $query->where('sport_id', $sportId);
        })->pluck('id')->toArray();

        // Get eligible students who have approved registration for this specific sport
        // but are NOT already in a team for this sport
        $eligibleStudents = Student::with('user', 'department')
            ->where('id', '!=', $student->id)
            ->whereNotIn('id', $studentsInTeamsForSport)
            ->whereHas('sportRegistrations', function($query) use ($sportId) {
                $query->where('sport_id', $sportId)
                    ->where('status', 'approved');
            })
            ->get()
            ->map(function($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->user->name,
                    'registration_number' => $s->registration_number,
                    'department' => $s->department?->name ?? 'N/A',
                    'performance_index' => $this->calculatePerformanceIndex($s),
                ];
            })
            ->values();

        $bestPlayer = $this->getBestPlayer($eligibleStudents);
        $sportName = Sport::where('id', $sportId)->value('name');

        return response()->json([
            'eligible_students' => $eligibleStudents,
            'best_player' => $bestPlayer,
            'sport_name' => $sportName,
        ], 200);
    }

    
    /**
     * Display the specified team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\View\View
     */
    public function show(Team $team)
    {
        $student = $this->student();
        
        // Load relationships - include user for members
        $team->load([
            'event', 
            'sport', 
            'captain', 
            'viceCaptain', 
            'members' => function($query) {
                $query->with('user', 'department');
            }
        ]);
        
        // Check if student can view this team
        $canView = $team->captain_id == $student->id || 
                   $team->members->contains($student->id);
        
        if (!$canView) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You are not authorized to view this team.');
        }
        
        // Check if current student is the captain (can manage team)
        $canManage = $team->captain_id == $student->id;
        
        // Get eligible students to add to team
        $eligibleStudents = $canManage ? $team->getEligibleStudents() : collect();
        
        return view('student.teams.show', compact('team', 'canManage', 'eligibleStudents'));
    }
    
    /**
     * Show the form for editing the specified team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\View\View
     */
    public function edit(Team $team)
    {
        $student = $this->student();
        
        // Only team captain can edit the team
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can edit the team.');
        }
        
        // Cannot edit approved teams
        if ($team->status === 'approved') {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Approved teams cannot be edited.');
        }
        
        $students = Student::with('user')
            ->where('id', '!=', $this->student()->student->id)
            ->get();
            
        $team->load('members');
        
        return view('student.teams.edit', compact('team', 'students'));
    }
    
    /**
     * Update the specified team in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Team $team)
    {
        $student = $this->student();
        
        // Only team captain can update the team
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can update the team.');
        }
        
        // Cannot update approved teams
        if ($team->status === 'approved') {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Approved teams cannot be updated.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'members' => 'nullable|array',
            'members.*' => 'exists:students,id',
            'add_members' => 'nullable|array',
            'add_members.*' => 'exists:students,id',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update the team
            $team->update([
                'name' => $validated['name'],
                'status' => 'pending', // Reset status on update
            ]);
            
            // Prepare team members - combine current and new members
            $currentMembers = $validated['members'] ?? [];
            $newMembers = $validated['add_members'] ?? [];
            $allMembers = array_unique(array_merge($currentMembers, $newMembers, [$student->id]));
            
            // Check if team would exceed max players
            if (count($allMembers) > $team->max_players) {
                DB::rollBack();
                return back()->withErrors([
                    'members' => "Cannot add more members than the maximum allowed (" . $team->max_players . ")"
                ])->withInput();
            }
            
            // Update team membership records with roles
            StudentTeamMembership::where('team_id', $team->id)->delete();
            
            foreach ($allMembers as $memberId) {
                $role = ($memberId == $student->id) ? 'captain' : 'member';
                
                StudentTeamMembership::create([
                    'student_id' => $memberId,
                    'team_id' => $team->id,
                    'role' => $role
                ]);
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'Failed to update team: ' . $e->getMessage()
            ])->withInput();
        }
        
        return redirect()->route('student.teams.show', $team)
            ->with('success', 'Team updated successfully and pending approval.');
    }
    
    /**
     * Remove the specified team from storage.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Team $team)
    {
        $student = $this->student();
        
        // Only team captain can delete the team
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can delete the team.');
        }
        
        // Cannot delete approved teams
        if ($team->approval_status === 'approved') {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Approved teams cannot be deleted.');
        }
        
        // Delete team membership records
        StudentTeamMembership::where('team_id', $team->id)->delete();
        
        // No need to detach members as we're using the StudentTeamMembership model now
        
        // Delete the team
        $team->delete();
        
        return redirect()->route('student.teams.index')
            ->with('success', 'Team deleted successfully.');
    }

    /**
     * Add a player to the team
     */
    public function addPlayer(Request $request, Team $team)
    {
        $student = $this->student();
        
        // Only team captain can add players
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can add players.');
        }
        
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);
        
        try {
            $team->addPlayer($validated['student_id']);
            
            return redirect()->route('student.teams.show', $team)
                ->with('success', 'Player added successfully.');
                
        } catch (\Exception $e) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove a player from the team
     */
    public function removePlayer(Team $team, Student $studentToRemove)
    {
        $student = $this->student();
        
        // Only team captain can remove players
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can remove players.');
        }
        
        // Cannot remove the captain
        if ($team->captain_id == $studentToRemove->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Cannot remove the team creator.');
        }
        
        try {
            $team->removePlayer($studentToRemove->id);
            
            return redirect()->route('student.teams.show', $team)
                ->with('success', 'Player removed successfully.');
                
        } catch (\Exception $e) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Assign captain to the team
     */
    public function assignCaptain(Request $request, Team $team)
    {
        $student = $this->student();
        
        // Only team creator can assign captain
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can assign a new captain.');
        }
        
        $validated = $request->validate([
            'captain_id' => 'required|exists:students,id',
        ]);
        
        try {
            $team->assignCaptain($validated['captain_id']);
            
            return redirect()->route('student.teams.show', $team)
                ->with('success', 'Captain assigned successfully.');
                
        } catch (\Exception $e) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Assign vice captain to the team
     */
    public function assignViceCaptain(Request $request, Team $team)
    {
        $student = $this->student();
        
        // Only team creator can assign vice captain
        if ($team->captain_id != $student->id) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', 'Only the team captain can assign vice captain.');
        }
        
        $validated = $request->validate([
            'vice_captain_id' => 'required|exists:students,id',
        ]);
        
        try {
            $team->assignViceCaptain($validated['vice_captain_id']);
            
            return redirect()->route('student.teams.show', $team)
                ->with('success', 'Vice Captain assigned successfully.');
                
        } catch (\Exception $e) {
            return redirect()->route('student.teams.show', $team)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Request to join a team
     */
    public function requestJoin(Request $request, Team $team)
    {
        $student = $this->student();
        
        // Check if student is verified
        if (!$student->isVerified()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Only verified students can request to join teams.');
        }

        // Check if team is full
        if ($team->isFull()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'This team is already full.');
        }

        // Check if student is already a member
        if ($team->members()->where('student_id', $student->id)->exists()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You are already a member of this team.');
        }

        // Check if student already has a pending request
        $existingRequest = TeamJoinRequest::where('team_id', $team->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingRequest) {
            if ($existingRequest->isPending()) {
                return redirect()->route('student.teams.index')
                    ->with('info', 'You already have a pending request for this team.');
            } elseif ($existingRequest->isRejected()) {
                return redirect()->route('student.teams.index')
                    ->with('error', 'Your previous request to join this team was rejected.');
            }
        }

        $validated = $request->validate([
            'message' => 'nullable|string|max:500',
        ]);

        try {
            TeamJoinRequest::create([
                'team_id' => $team->id,
                'student_id' => $student->id,
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);

            return redirect()->route('student.teams.index')
                ->with('success', 'Your request to join the team has been sent successfully!');

        } catch (\Exception $e) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Failed to send join request: ' . $e->getMessage());
        }
    }

    /**
     * Show join request form
     */
    public function showJoinForm(Team $team)
    {
        $student = $this->student();
        
        // Check if student is verified
        if (!$student->isVerified()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Only verified students can request to join teams.');
        }

        // Check if team is full
        if ($team->isFull()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'This team is already full.');
        }

        // Check if student is already a member
        if ($team->members()->where('student_id', $student->id)->exists()) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You are already a member of this team.');
        }

        // Check if student already has a pending request
        $existingRequest = TeamJoinRequest::where('team_id', $team->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingRequest && $existingRequest->isPending()) {
            return redirect()->route('student.teams.index')
                ->with('info', 'You already have a pending request for this team.');
        }

        $team->load(['sport', 'captain', 'viceCaptain', 'creator', 'members']);

        return view('student.teams.join', compact('team'));
    }

    /**
     * Get eligible students for team creation based on team type
     * 
     * @param string $teamType - 'individual' or 'team'
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getEligibleStudentsForTeamType($teamType)
    {
        $student = $this->student();
        
        // Get all students with approved sport registrations for the specified team type
        $eligibleStudents = Student::verified()
            ->where('id', '!=', $student->id)
            ->whereHas('sportRegistrations', function($query) use ($teamType) {
                $query->approved()
                    ->whereHas('sport', function($sportQuery) use ($teamType) {
                        $sportQuery->where('type', $teamType);
                    });
            })
            ->with(['user', 'department'])
            ->get();
        
        return $eligibleStudents;
    }

    /**
     * Calculate a lightweight performance index for suggestions.
     */
    private function calculatePerformanceIndex(Student $student): float
    {
        $teamsCount = $student->teams()->count();
        $captainTeams = Team::where('captain_id', $student->id)->count();
        $viceCaptainTeams = Team::where('vice_captain_id', $student->id)->count();
        $approvedRegistrations = $student->sportRegistrations()->approved()->count();

        return round(
            ($teamsCount * 10) +
            ($captainTeams * 15) +
            ($viceCaptainTeams * 8) +
            ($approvedRegistrations * 5),
            2
        );
    }

    /**
     * Pick highest-performance player from an eligible students collection.
     */
    private function getBestPlayer(Collection $eligibleStudents): ?array
    {
        if ($eligibleStudents->isEmpty()) {
            return null;
        }

        $best = $eligibleStudents
            ->sortByDesc('performance_index')
            ->first();

        if (!$best) {
            return null;
        }

        return [
            'id' => $best['id'],
            'name' => $best['name'],
            'performance_index' => $best['performance_index'],
        ];
    }
}