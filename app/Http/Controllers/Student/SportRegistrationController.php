<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use App\Models\SportRegistration;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SportRegistrationController extends Controller
{
    /**
     * Display a listing of the student's sport registrations.
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        $registrations = SportRegistration::where('student_id', $student->id)
            ->with(['sport', 'captain', 'reviewer'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // For approved registrations, get the team name if the student is assigned to a team
        foreach ($registrations as $registration) {
            if ($registration->status === 'approved') {
                $teamMembership = \App\Models\StudentTeamMembership::where('student_id', $student->id)
                    ->whereHas('team', function($query) use ($registration) {
                        $query->where('sport_id', $registration->sport_id);
                    })
                    ->with('team')
                    ->first();
                
                if ($teamMembership) {
                    $registration->assigned_team_name = $teamMembership->team->name;
                }
            }
        }

        return view('student.sport-registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new sport registration.
     */
    public function create()
    {
        $student = Auth::user()->student;

        // Get all sports and remove duplicates by name
        $allSports = Sport::orderBy('name')->get();
        $sports = $allSports->unique('name')->values();
        
        // Get already registered sport IDs
        $registeredSportIds = SportRegistration::where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('sport_id')
            ->unique()
            ->toArray();

        return view('student.sport-registrations.create', compact('sports', 'registeredSportIds'));
    }

    /**
     * Store a newly created sport registration in storage.
     */
    public function store(Request $request)
    {
        $student = Auth::user()->student;

        // Validate required fields
        $request->validate([
            'sport_type' => 'required|in:individual,team',
            'sports' => 'required|array|min:1',
            'sports.*' => 'required|integer|exists:sports,id',
        ]);

        DB::beginTransaction();
        try {
            $registered = 0;
            $skipped = 0;
            
            // Register for each selected sport
            foreach ($request->sports as $sportId) {
                // Check if already registered
                $existingRegistration = SportRegistration::where('student_id', $student->id)
                    ->where('sport_id', $sportId)
                    ->whereIn('status', ['pending', 'approved'])
                    ->first();

                if ($existingRegistration) {
                    $skipped++;
                    continue; // Skip if already registered
                }

                $data = [
                    'student_id' => $student->id,
                    'sport_id' => $sportId,
                    'sport_type' => $request->sport_type,
                    'status' => 'pending',
                ];

                SportRegistration::create($data);
                $registered++;
            }

            DB::commit();

            if ($registered > 0) {
                return redirect()->route('student.sport-registrations.index')
                    ->with('success', 'Successfully registered for ' . $registered . ' sport(s)! Waiting for admin approval.');
            } else {
                return redirect()->back()
                    ->with('error', 'All selected sports are already registered.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Sport registration error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to submit registration. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified sport registration.
     */
    public function show(SportRegistration $sportRegistration)
    {
        $student = Auth::user()->student;
        
        // Ensure the registration belongs to the authenticated student
        if ($sportRegistration->student_id !== $student->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('student.sport-registrations.show', compact('sportRegistration'));
    }

    /**
     * Remove the specified sport registration from storage (only if pending).
     */
    public function destroy(SportRegistration $sportRegistration)
    {
        $student = Auth::user()->student;
        
        // Ensure the registration belongs to the authenticated student
        if ($sportRegistration->student_id !== $student->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow deletion of pending registrations
        if ($sportRegistration->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending registrations can be cancelled.');
        }

        $sportRegistration->delete();

        return redirect()->route('student.sport-registrations.index')
            ->with('success', 'Registration cancelled successfully.');
    }

    /**
     * Get sport details for AJAX request.
     */
    public function getSportDetails(Sport $sport)
    {
        return response()->json([
            'id' => $sport->id,
            'name' => $sport->name,
            'type' => $sport->type,
            'description' => $sport->description,
            'max_players' => $sport->max_players,
            'min_players' => $sport->min_players,
        ]);
    }
}
