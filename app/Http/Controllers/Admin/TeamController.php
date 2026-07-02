<?php

namespace App\Http\Controllers\Admin;

use App\Models\Team;
use App\Models\Event;
use App\Models\Student;
use App\Models\Sport;
use App\Models\Admin;
use App\Models\SportRegistration;
use App\Models\TeamJoinRequest;
use App\Models\StudentTeamMembership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Exception;

class TeamController extends AdminController
{
    /**
     * Display a listing of the teams.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Team::with(['event', 'captain', 'viceCaptain', 'sport', 'members']);
        
        // Filter by sport if provided
        if ($request->has('sport_id') && $request->sport_id) {
            $query->where('sport_id', $request->sport_id);
        }
        
        // Filter by event if provided
        if ($request->has('event_id') && $request->event_id) {
            $query->where('event_id', $request->event_id);
        }
        
        // Filter by status if provided
        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }
        
        // Search by team name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        $teams = $query->oldest()->paginate(15);
        $sports = Sport::all();
        $events = Event::all();
        
        // Get teams grouped by sport for the sport view
        $teamsBySport = Team::getTeamsBySport();
        
        return view('admin.teams.index', compact('teams', 'sports', 'events', 'teamsBySport'));
    }
    
    /**
     * Show the form for creating a new team.
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        // Get current admin name
        $currentAdmin = Auth::user()->name ?? 'Admin';
        
        // Check if category column exists in sports table
        $hasCategoryColumn = Schema::hasColumn('sports', 'category');
        
        // Get sports grouped by type
        if ($hasCategoryColumn) {
            $individualSports = Sport::where('type', 'individual')
                ->orderBy('category')
                ->orderBy('name')
                ->get();
        } else {
            $individualSports = Sport::where('type', 'individual')
                ->orderBy('name')
                ->get();
        }
        
        $teamSports = Sport::where('type', 'team')
            ->orderBy('name')
            ->get();

        $sportsByType = [
            'individual' => $individualSports->map(function($sport) use ($hasCategoryColumn) {
                $data = [
                    'id' => $sport->id,
                    'name' => $sport->name,
                ];
                
                if ($hasCategoryColumn) {
                    $data['category'] = $sport->category;
                }
                
                return $data;
            })->toArray(),
            'team' => $teamSports->map(function($sport) use ($hasCategoryColumn) {
                $data = [
                    'id' => $sport->id,
                    'name' => $sport->name,
                ];
                
                if ($hasCategoryColumn) {
                    $data['category'] = $sport->category;
                }
                
                return $data;
            })->toArray()
        ];

        // Get all approved students grouped by sport (excluding those already in teams for that sport)
        $allSports = Sport::all();
        $approvedStudentsData = [];

        foreach ($allSports as $sport) {
            // Get student IDs already in teams for this sport
            $studentsInTeamsForSport = Student::whereHas('teams', function($query) use ($sport) {
                $query->where('sport_id', $sport->id);
            })->pluck('id')->toArray();

            $students = SportRegistration::with(['student.user', 'student.department', 'sport'])
                ->where('status', 'approved')
                ->where('sport_id', $sport->id)
                ->whereHas('student')
                ->whereHas('sport')
                ->get();

            $approvedStudentsData[$sport->id] = $students
                ->filter(function($registration) use ($studentsInTeamsForSport) {
                    // Exclude registrations with missing student relation or students already in a team for this sport
                    return $registration->student && !in_array($registration->student->id, $studentsInTeamsForSport);
                })
                ->map(function($registration) {
                    if (!$registration->student) {
                        return null;
                    }

                    $performanceIndex = $this->calculatePerformanceIndex($registration->student);

                    return [
                        'id' => $registration->student->id,
                        'name' => optional($registration->student->user)->name ?? 'Unknown Student',
                        'registration_number' => $registration->student->registration_number,
                        'department' => optional($registration->student->department)->name ?? 'N/A',
                        'sport' => optional($registration->sport)->name ?? 'N/A',
                        'performance_index' => $performanceIndex,
                    ];
                })->values()->toArray();
        }

        $bestPlayersBySport = collect($approvedStudentsData)->map(function ($students) {
            if (empty($students)) {
                return null;
            }

            $best = collect($students)->sortByDesc('performance_index')->first();

            return [
                'id' => $best['id'],
                'name' => $best['name'],
                'performance_index' => $best['performance_index'],
            ];
        })->toArray();

        return view('admin.teams.create', compact(
            'sportsByType',
            'approvedStudentsData',
            'bestPlayersBySport',
            'currentAdmin'
        ));
    }

    /**
     * Get eligible students for a specific sport (API endpoint).
     * Returns students with approved registration for the specified sport
     * who are NOT already in a team for that sport.
     *
     * @param  $sportId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEligibleStudents($sportId)
    {
        // Get students already in teams for this sport
        $studentsInTeamsForSport = Student::whereHas('teams', function($query) use ($sportId) {
            $query->where('sport_id', $sportId);
        })->pluck('id')->toArray();

        // Get students registered and approved for this sport (excluding those already in teams)
        $availableStudents = Student::with('user', 'department')
            ->whereNotIn('id', $studentsInTeamsForSport)
            ->whereHas('sportRegistrations', function ($query) use ($sportId) {
                $query->where('sport_id', $sportId)
                    ->where('status', 'approved');
            })
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'registration_number' => $student->registration_number,
                    'department' => $student->department?->name ?? 'N/A',
                    'email' => $student->user->email ?? '',
                ];
            })
            ->values();

        return response()->json(['students' => $availableStudents]);
    }
    
    /**
     * Store a newly created team in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Check if this is an Athletics team (multiple sports selection)
        $isAthleticsTeam = $request->has('athletics_members') && !empty($request->input('athletics_members'));
        
        if ($isAthleticsTeam) {
            // Validate for Athletics team
            $validated = $request->validate([
                'team_type' => 'required|in:individual,team',
                'name' => 'required|string|max:255',
                'event_id' => 'nullable|exists:events,id',
                'captain_id' => 'nullable|exists:students,id',
                'second_captain_id' => 'nullable|exists:students,id',
                'status' => 'required|in:pending,approved,rejected',
                'athletics_members' => 'required|array',
            ]);

            try {
                DB::beginTransaction();

                // Get first athletics sport as the main sport
                $athleticsMembers = $request->input('athletics_members');
                $firstSportId = key($athleticsMembers);
                
                if (!$firstSportId) {
                    return back()->withErrors(['error' => 'No athletics sports selected'])->withInput();
                }

                // Validate team name uniqueness
                $existingTeam = Team::where('sport_id', $firstSportId)
                    ->where('name', $validated['name'])
                    ->first();
                
                if ($existingTeam) {
                    return back()->withErrors([
                        'name' => 'A team with this name already exists for this sport'
                    ])->withInput();
                }

                // Collect all members and build athletics config
                $allMembers = [];
                $athleticsConfig = ['type' => 'athletics', 'sports' => []];

                foreach ($athleticsMembers as $sportId => $memberIds) {
                    $sportMembers = is_array($memberIds) ? $memberIds : [];
                    
                    // Add to athletics config
                    $athleticsConfig['sports'][] = [
                        'sport_id' => (int)$sportId,
                        'member_count' => count($sportMembers)
                    ];

                    // Collect unique members
                    foreach ($sportMembers as $memberId) {
                        if (!in_array($memberId, $allMembers)) {
                            $allMembers[] = $memberId;
                        }
                    }
                }

                // Create the team
                $team = Team::create([
                    'sport_id' => (int)$firstSportId,
                    'event_id' => $validated['event_id'] ?? null,
                    'name' => $validated['name'],
                    'team_type' => $validated['team_type'],
                    'captain_id' => $validated['captain_id'] ?: null,
                    'vice_captain_id' => $validated['second_captain_id'] ?: null,
                    'max_players' => count($allMembers),
                    'current_players' => count($allMembers),
                    'status' => $validated['status'],
                    'notes' => json_encode($athleticsConfig),
                ]);

                // Add all members to team
                $memberData = [];
                foreach ($allMembers as $memberId) {
                    $role = 'member';
                    if ($memberId == $validated['captain_id']) {
                        $role = 'captain';
                    } elseif ($memberId == $validated['second_captain_id']) {
                        $role = 'vice_captain';
                    }
                    $memberData[$memberId] = ['role' => $role];
                }
                
                // Attach members with roles
                $team->members()->attach($memberData);

                DB::commit();
                
                return redirect()->route('admin.teams.index')
                    ->with('success', 'Athletics team created successfully with ' . count($allMembers) . ' players!');
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors([
                    'error' => 'Error creating athletics team: ' . $e->getMessage()
                ])->withInput();
            }
        } else {
            // Regular team creation
            $validated = $request->validate([
                'team_type' => 'required|in:individual,team',
                'sport_id' => 'required|exists:sports,id',
                'name' => 'required|string|max:255',
                'event_id' => 'nullable|exists:events,id',
                'captain_id' => 'nullable|exists:students,id',
                'second_captain_id' => 'nullable|exists:students,id',
                'max_players' => 'required|integer|min:1|max:50',
                'members' => 'nullable|array',
                'members.*' => 'exists:students,id',
                'status' => 'required|in:pending,approved,rejected',
                'notes' => 'nullable|string',
            ]);

            try {
                DB::beginTransaction();

                // Get sport for reference
                $sport = Sport::findOrFail($validated['sport_id']);

                // Validate team name uniqueness within the sport
                $existingTeam = Team::where('sport_id', $validated['sport_id'])
                    ->where('name', $validated['name'])
                    ->first();
                
                if ($existingTeam) {
                    return back()->withErrors([
                        'name' => 'A team with this name already exists for this sport'
                    ])->withInput();
                }

                // Validate max_players based on team_type
                if ($validated['team_type'] === 'team' && $validated['max_players'] < 2) {
                    return back()->withErrors([
                        'max_players' => 'Team sports require at least 2 players'
                    ])->withInput();
                }

                // Get members array
                $members = $request->input('members', []);
                if (!is_array($members)) {
                    $members = [];
                }
                $members = array_unique($members);
                
                // Validate member count
                if (count($members) > $validated['max_players']) {
                    return back()->withErrors([
                        'members' => "Cannot add more than {$validated['max_players']} players to this team"
                    ])->withInput();
                }

                // Create the team
                $team = Team::create([
                    'sport_id' => $validated['sport_id'],
                    'event_id' => $validated['event_id'] ?? null,
                    'name' => $validated['name'],
                    'team_type' => $validated['team_type'],
                    'captain_id' => $validated['captain_id'] ?: null,
                    'vice_captain_id' => $validated['second_captain_id'] ?: null,
                    'max_players' => $validated['max_players'],
                    'current_players' => count($members),
                    'status' => $validated['status'],
                    'notes' => $validated['notes'],
                ]);

                // Add team members if provided
                if (!empty($members)) {
                    $memberData = [];
                    foreach ($members as $memberId) {
                        $role = 'member';
                        if ($memberId == $validated['captain_id']) {
                            $role = 'captain';
                        } elseif ($memberId == $validated['second_captain_id']) {
                            $role = 'vice_captain';
                        }
                        $memberData[$memberId] = ['role' => $role];
                    }
                    
                    // Attach members with roles
                    $team->members()->attach($memberData);
                }

                DB::commit();
                
                $message = 'Team created successfully with ' . count($members) . ' players!';
                return redirect()->route('admin.teams.index')
                    ->with('success', $message);
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors([
                    'error' => 'Error creating team: ' . $e->getMessage()
                ])->withInput();
            }
        }
    }
    
    /**
     * Display the specified team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\View\View
     */
    public function show(Team $team)
    {
        $team->load(['event', 'captain', 'members']);
        return view('admin.teams.show', compact('team'));
    }
    
    /**
 * Show the form for editing the specified team.
 *
 * @param  \App\Models\Team  $team
 * @return \Illuminate\View\View
 */
public function edit(Team $team)
{
    // Refresh from database with all relationships
    $team = Team::where('id', $team->id)
        ->with([
            'members' => function ($query) {
                $query->with(['user', 'department'])->orderBy('id');
            },
            'sport',
            'captain' => function ($query) {
                $query->with('user');
            },
            'viceCaptain' => function ($query) {
                $query->with('user');
            }
        ])
        ->first();

    if (!$team) {
        abort(404);
    }

    $sports = Sport::all();
    $events = Event::with('sport')->get();
    
    // FIXED: Get students registered for the selected sport with APPROVED status only
    $sportPlayers = Student::with(['user', 'department', 'sportRegistrations'])
        ->whereHas('sportRegistrations', function ($query) use ($team) {
            $query->where('sport_id', $team->sport_id)
                ->where('status', 'approved'); // Changed from ['approved', 'pending'] to only 'approved'
        })
        ->orderBy('user_id')
        ->get()
        ->map(function ($student) use ($team) {
            $registration = $student->sportRegistrations
                ->where('sport_id', $team->sport_id)
                ->first();
            
            $student->registration_status = $registration ? $registration->status : 'none';
            
            // Add full_name attribute for display
            $student->full_name = $student->user->name ?? 'Unknown';
            
            return $student;
        });
    
    // Get current member IDs
    $currentMemberIds = $team->members->pluck('id')->toArray();
    
    // FIXED: Get eligible students for this sport who are approved and not already in ANY team for this sport
    // First, get all students already in ANY team for this sport (including current team and other teams)
    $studentsInAnyTeamForSport = Student::whereHas('teams', function($query) use ($team) {
        $query->where('sport_id', $team->sport_id);
    })->pluck('id')->toArray();
    
    // Eligible students are those who:
    // 1. Have approved registration for this sport
    // 2. Are NOT already in ANY team for this sport (including current team)
    $eligibleStudents = $sportPlayers->filter(function ($student) use ($studentsInAnyTeamForSport) {
        return !in_array($student->id, $studentsInAnyTeamForSport);
    })->values();
    
    // Get current admin name
    $currentAdmin = Auth::user()->name ?? 'Admin';
    
    // Debug information (remove in production)
    \Log::info('Edit Team Debug', [
        'team_id' => $team->id,
        'sport_id' => $team->sport_id,
        'total_sport_players' => $sportPlayers->count(),
        'students_in_any_team' => $studentsInAnyTeamForSport,
        'eligible_count' => $eligibleStudents->count(),
        'eligible_students' => $eligibleStudents->pluck('id')->toArray()
    ]);
    
    return view('admin.teams.edit', compact('team', 'sports', 'events', 'sportPlayers', 'eligibleStudents', 'currentAdmin'));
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
        $validated = $request->validate([
            'sport_id' => 'required|exists:sports,id',
            'name' => 'required|string|max:255',
            'event_id' => 'nullable|exists:events,id',
            'captain_id' => 'nullable|exists:students,id',
            'vice_captain_id' => 'nullable|exists:students,id',
            'max_players' => 'required|integer|min:1|max:100',
            'new_members' => 'nullable|array',
            'new_members.*' => 'exists:students,id',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        try {
            DB::beginTransaction();

            // Validate team name uniqueness within the sport (excluding current team)
            $existingTeam = Team::where('sport_id', $validated['sport_id'])
                ->where('name', $validated['name'])
                ->where('id', '!=', $team->id)
                ->first();
            
            if ($existingTeam) {
                DB::rollBack();
                return back()->withErrors([
                    'name' => 'A team with this name already exists for this sport'
                ])->withInput();
            }

            // Update the team
            $team->update([
                'sport_id' => $validated['sport_id'],
                'event_id' => $validated['event_id'] ?? null,
                'name' => $validated['name'],
                'captain_id' => $validated['captain_id'] ?? null,
                'vice_captain_id' => $validated['vice_captain_id'] ?? null,
                'max_players' => $validated['max_players'],
                'status' => $validated['status'],
            ]);

            // Add new team members if provided
            if (!empty($validated['new_members'])) {
                $newMembers = array_unique($validated['new_members']);
                $currentMembersCount = $team->members()->count();
                $availableSpots = $team->max_players - $currentMembersCount;
                
                if (count($newMembers) > $availableSpots) {
                    DB::rollBack();
                    return back()->withErrors([
                        'new_members' => "Cannot add more than {$availableSpots} player(s). Available spots: {$availableSpots}"
                    ])->withInput();
                }

                // Add new members
                $memberData = [];
                foreach ($newMembers as $memberId) {
                    if (!$team->members()->where('student_id', $memberId)->exists()) {
                        $memberData[$memberId] = ['role' => 'member'];
                        
                        // Auto-approve pending registrations
                        $student = Student::find($memberId);
                        if ($student) {
                            $student->sportRegistrations()
                                ->where('sport_id', $team->sport_id)
                                ->where('status', 'pending')
                                ->update(['status' => 'approved']);
                        }
                    }
                }
                
                if (!empty($memberData)) {
                    $team->members()->attach($memberData);
                    $team->increment('current_players', count($memberData));
                }
            }

            DB::commit();
            
            return redirect()->route('admin.teams.edit', $team->id)
                ->with('success', 'Team updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'Failed to update team: ' . $e->getMessage()
            ])->withInput();
        }
    }
    
    /**
     * Remove the specified team from storage.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Team $team)
    {
        // Detach all members before deleting
        $team->members()->detach();
        $team->delete();
        
        return redirect()->route('admin.teams.index')
            ->with('success', 'Team deleted successfully.');
    }
    
    /**
     * Approve the specified team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(Team $team)
    {
        $team->update(['approval_status' => 'approved']);
        
        return redirect()->route('admin.teams.index')
            ->with('success', 'Team approved successfully.');
    }
    
    /**
     * Reject the specified team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(Team $team)
    {
        $team->update(['approval_status' => 'rejected']);
        
        return redirect()->route('admin.teams.index')
            ->with('success', 'Team rejected successfully.');
    }

    /**
     * Remove a player from the team.
     *
     * @param  \App\Models\Team  $team
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removePlayer(Team $team, Student $student)
    {
        try {
            if ($team->members()->where('student_id', $student->id)->exists()) {
                $team->members()->detach($student->id);
                $team->decrement('current_players');
                
                // If the removed player was the captain, clear the captain
                if ($team->captain_id == $student->id) {
                    $team->update(['captain_id' => null]);
                }
                
                // If the removed player was the vice captain, clear the vice captain
                if ($team->vice_captain_id == $student->id) {
                    $team->update(['vice_captain_id' => null]);
                }
                
                return redirect()->route('admin.teams.edit', $team)
                    ->with('success', $student->user->name . ' has been removed from the team.');
            } else {
                return redirect()->route('admin.teams.edit', $team)
                    ->with('error', 'Student is not a member of this team.');
            }
        } catch (Exception $e) {
            return redirect()->route('admin.teams.edit', $team)
                ->with('error', 'Failed to remove player: ' . $e->getMessage());
        }
    }

    /**
     * Make a player the team captain.
     *
     * @param  \App\Models\Team  $team
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function makeCaptain(Team $team, Student $student)
    {
        try {
            // Check if the student is a member of the team
            if (!$team->members()->where('student_id', $student->id)->exists()) {
                return redirect()->back()
                    ->with('error', 'Student is not a member of this team.');
            }

            // Update the previous captain's role to 'player' if there was one
            if ($team->captain_id) {
                $team->members()->updateExistingPivot($team->captain_id, ['role' => 'player']);
            }

            // Set the new captain
            $team->update(['captain_id' => $student->id]);
            
            // Update the new captain's role to 'captain'
            $team->members()->updateExistingPivot($student->id, ['role' => 'captain']);
            
            return redirect()->back()
                ->with('success', $student->user->name . ' has been made the team captain.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to make captain: ' . $e->getMessage());
        }
    }

    /**
     * Show the captain selection page for a specific team.
     *
     * @param  \App\Models\Team  $team
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function selectCaptain(Team $team, Request $request)
    {
        $query = Student::with('user');
        
        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        // Apply filter based on selection
        if ($request->has('filter') && $request->filter) {
            switch ($request->filter) {
                case 'team_members':
                    $query->whereHas('teams', function($q) use ($team) {
                        $q->where('team_id', $team->id);
                    });
                    break;
                case 'registered':
                    $query->whereHas('registrations', function($q) use ($team) {
                        $q->where('event_id', $team->event_id);
                    });
                    break;
            }
        }
        
        $students = $query->with(['registrations', 'teams'])->paginate(10);
        
        return view('admin.teams.select-captain', compact('team', 'students'));
    }

    /**
     * Assign a captain to a team.
     *
     * @param  \App\Models\Team  $team
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function assignCaptain(Team $team, Request $request)
    {
        $request->validate([
            'captain_id' => 'required|exists:students,id'
        ]);
        
        try {
            $newCaptain = Student::findOrFail($request->captain_id);
            
            // Update the previous captain's role to 'player' if there was one
            if ($team->captain_id) {
                $previousCaptain = $team->captain;
                if ($team->members()->where('student_id', $team->captain_id)->exists()) {
                    $team->members()->updateExistingPivot($team->captain_id, ['role' => 'player']);
                }
            }
            
            // Set the new captain
            $team->update(['captain_id' => $newCaptain->id]);
            
            // If the new captain is not a team member, add them
            if (!$team->members()->where('student_id', $newCaptain->id)->exists()) {
                $team->members()->attach($newCaptain->id, ['role' => 'captain']);
            } else {
                // Update their role to captain
                $team->members()->updateExistingPivot($newCaptain->id, ['role' => 'captain']);
            }
            
            return redirect()->route('admin.teams.select-captain', $team->id)
                ->with('success', $newCaptain->user->name . ' has been assigned as the team captain.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to assign captain: ' . $e->getMessage());
        }
    }

    /**
     * Remove the captain from a team.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeCaptain(Team $team)
    {
        try {
            if ($team->captain_id) {
                // Update the captain's role to 'player' if they're still a team member
                if ($team->members()->where('student_id', $team->captain_id)->exists()) {
                    $team->members()->updateExistingPivot($team->captain_id, ['role' => 'player']);
                }
                
                $captainName = $team->captain->user->name;
                $team->update(['captain_id' => null]);
                
                return redirect()->back()
                    ->with('success', $captainName . ' has been removed as team captain.');
            }
            
            return redirect()->back()
                ->with('info', 'This team does not have a captain.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to remove captain: ' . $e->getMessage());
        }
    }

    /**
     * Update team status (approve/reject/pending)
     */
    public function updateStatus(Request $request, Team $team)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,pending',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $team->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()->back()
            ->with('success', 'Team status updated successfully.');
    }

    /**
     * Assign vice captain to team
     */
    public function assignViceCaptain(Request $request, Team $team)
    {
        $validated = $request->validate([
            'vice_captain_id' => 'required|exists:students,id',
        ]);

        try {
            $team->assignViceCaptain($validated['vice_captain_id']);
            
            return redirect()->back()
                ->with('success', 'Vice Captain assigned successfully.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove vice captain from team
     */
    public function removeViceCaptain(Team $team)
    {
        $team->update(['vice_captain_id' => null]);
        
        return redirect()->back()
            ->with('success', 'Vice Captain removed successfully.');
    }

    /**
     * Display team join requests
     */
    public function joinRequests(Request $request)
    {
        $query = TeamJoinRequest::with(['team.sport', 'student.user', 'student.department']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        } else {
            // Default to pending requests
            $query->where('status', 'pending');
        }
        
        // Filter by team
        if ($request->has('team_id') && $request->team_id) {
            $query->where('team_id', $request->team_id);
        }
        
        // Filter by sport
        if ($request->has('sport_id') && $request->sport_id) {
            $query->whereHas('team', function($q) use ($request) {
                $q->where('sport_id', $request->sport_id);
            });
        }
        
        $joinRequests = $query->oldest()->paginate(15);
        $teams = Team::with('sport')->get();
        $sports = Sport::all();
        
        return view('admin.teams.join-requests', compact('joinRequests', 'teams', 'sports'));
    }

    /**
     * Approve a team join request
     */
    public function approveJoinRequest(Request $request, TeamJoinRequest $joinRequest)
    {
        $validated = $request->validate([
            'admin_response' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();
            
            // Check if team still has space
            if ($joinRequest->team->isFull()) {
                return redirect()->back()
                    ->with('error', 'Cannot approve request: Team is already full.');
            }
            
            // Approve the request (this will also add the student to the team)
            $joinRequest->approve(auth()->id(), $validated['admin_response']);
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Join request approved successfully. Student has been added to the team.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to approve request: ' . $e->getMessage());
        }
    }

    /**
     * Reject a team join request
     */
    public function rejectJoinRequest(Request $request, TeamJoinRequest $joinRequest)
    {
        $validated = $request->validate([
            'admin_response' => 'required|string|max:500',
        ]);

        try {
            $joinRequest->reject(auth()->id(), $validated['admin_response']);
            
            return redirect()->back()
                ->with('success', 'Join request rejected successfully.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reject request: ' . $e->getMessage());
        }
    }

    /**
     * Make a player the team vice captain.
     *
     * @param  \App\Models\Team  $team
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function makeViceCaptain(Team $team, Student $student)
    {
        try {
            // Check if the student is a member of the team
            if (!$team->members()->where('student_id', $student->id)->exists()) {
                return redirect()->back()
                    ->with('error', 'Student is not a member of this team.');
            }

            // Cannot be the same as captain
            if ($team->captain_id == $student->id) {
                return redirect()->back()
                    ->with('error', 'Captain and Vice Captain cannot be the same person.');
            }

            // Set the new vice captain
            $team->update(['vice_captain_id' => $student->id]);
            
            // Update role in pivot table
            $team->members()->updateExistingPivot($student->id, ['role' => 'vice_captain']);
            
            return redirect()->back()
                ->with('success', $student->user->name . ' has been made the vice captain.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to make vice captain: ' . $e->getMessage());
        }
    }

    /**
     * Remove a player from the team.
     *
     * @param  \App\Models\Team  $team
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeMember(Team $team, Student $student)
    {
        try {
            // Check if the student is a member of the team
            if (!$team->members()->where('student_id', $student->id)->exists()) {
                return redirect()->back()
                    ->with('error', 'Student is not a member of this team.');
            }

            // Remove the player
            $team->removePlayer($student->id);
            
            return redirect()->back()
                ->with('success', $student->user->name . ' has been removed from the team.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to remove member: ' . $e->getMessage());
        }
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
}