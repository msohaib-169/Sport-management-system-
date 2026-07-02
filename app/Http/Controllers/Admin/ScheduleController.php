<?php

namespace App\Http\Controllers\Admin;

use App\Models\Schedule;
use App\Models\Event;
use App\Models\Venue;
use App\Models\Team;
use App\Models\MatchResult;
use App\Models\EventPrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ScheduleController extends AdminController
{
    /**
     * Display a listing of the schedules.
     */
    public function index(Request $request)
    {
        $query = Schedule::with(['event.sport', 'event.team1', 'event.team2', 'venue', 'matchResult']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by venue
        if ($request->has('venue_id') && $request->venue_id) {
            $query->where('venue_id', $request->venue_id);
        }
        
        // Filter by date range
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('scheduled_date', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('scheduled_date', '<=', $request->to_date);
        }
        
        $schedules = $query->latest('scheduled_date')->paginate(15);
        
        // Get available events and venues for quick-schedule modal and filters
        // Show all events (pending and confirmed) that don't have a schedule yet
        $events = Event::with('sport', 'team1', 'team2')
            ->whereIn('status', ['pending', 'confirmed'])
            ->doesntHave('schedule')
            ->get();
        $venues = Venue::all();
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];

        $completedScheduleCandidates = $schedules->getCollection()
            ->filter(function ($schedule) {
                return in_array($schedule->status, ['pending', 'confirmed'], true)
                    && !$schedule->matchResult
                    && !empty($schedule->scheduled_time);
            })
            ->map(function ($schedule) {
                $endAt = Carbon::parse($schedule->scheduled_date->format('Y-m-d') . ' ' . $schedule->scheduled_time)
                    ->addMinutes((int) $schedule->duration_minutes);

                return [
                    'id' => $schedule->id,
                    'end_at_iso' => $endAt->format('Y-m-d\TH:i:s'),
                    'end_at_display' => $endAt->format('M d, Y h:i A'),
                    'match_name' => ($schedule->event?->team1?->name ?? 'Team 1') . ' vs ' . ($schedule->event?->team2?->name ?? 'Team 2'),
                ];
            })
            ->values();

        return view('admin.schedules.index', compact('schedules', 'events', 'venues', 'statuses', 'completedScheduleCandidates'));
    }

    /**
     * Collect team and match context data once schedule time is completed.
     */
    public function collectCompletedMatchData(Schedule $schedule)
    {
        $schedule->load([
            'event.team1.members.user',
            'event.team2.members.user',
            'matchResult',
        ]);

        $scheduledStart = Carbon::parse($schedule->scheduled_date->format('Y-m-d') . ' ' . $schedule->scheduled_time);
        $scheduledEnd = (clone $scheduledStart)->addMinutes((int) $schedule->duration_minutes);

        if (now()->lt($scheduledEnd)) {
            return back()->withErrors(['error' => 'This match schedule has not completed yet.']);
        }

        if (!$schedule->event || !$schedule->event->team1 || !$schedule->event->team2) {
            return back()->withErrors(['error' => 'Both teams are required before collecting completed match data.']);
        }

        $teamSnapshot = [
            'team1' => [
                'id' => $schedule->event->team1->id,
                'name' => $schedule->event->team1->name,
                'members' => $schedule->event->team1->members->map(function ($member) {
                    return [
                        'student_id' => $member->id,
                        'name' => $member->user?->name,
                        'email' => $member->user?->email,
                        'role' => $member->pivot->role ?? 'member',
                    ];
                })->values()->all(),
            ],
            'team2' => [
                'id' => $schedule->event->team2->id,
                'name' => $schedule->event->team2->name,
                'members' => $schedule->event->team2->members->map(function ($member) {
                    return [
                        'student_id' => $member->id,
                        'name' => $member->user?->name,
                        'email' => $member->user?->email,
                        'role' => $member->pivot->role ?? 'member',
                    ];
                })->values()->all(),
            ],
            'collected_at' => now()->toDateTimeString(),
            'collected_by' => Auth::id(),
        ];

        MatchResult::updateOrCreate(
            ['schedule_id' => $schedule->id],
            [
                'event_id' => $schedule->event_id,
                'venue_id' => $schedule->venue_id,
                'result_status' => 'won',
                'recorded_by' => Auth::id(),
                'recorded_at' => now(),
                'ml_feedback' => json_encode([
                    'source' => 'auto_completed_schedule_popup',
                    'team_snapshot' => $teamSnapshot,
                ]),
            ]
        );

        if ($schedule->status !== 'completed') {
            $schedule->update(['status' => 'completed']);
        }

        return redirect()
            ->route('admin.schedules.showResultForm', $schedule)
            ->with('success', 'Schedule completed. Team members data collected successfully. Now enter match result.');
    }

    /**
     * Show the form for creating a new schedule.
     */
    public function create()
    {
        // Show all events (pending and confirmed) that don't have a schedule yet
        $events = Event::with('sport', 'team1', 'team2')
            ->whereIn('status', ['pending', 'confirmed'])
            ->doesntHave('schedule')
            ->orderBy('created_at', 'desc')
            ->get();
        $venues = Venue::all();
        
        return view('admin.schedules.create', compact('events', 'venues'));
    }
    
    /**
     * Store a newly created schedule in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id|unique:schedules',
            'venue_id' => 'required|exists:venues,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:30|max:300',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        // Check for existing schedule with duplicate date/time at same venue
        $existingSchedule = Schedule::where('venue_id', $validated['venue_id'])
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('scheduled_time', $validated['scheduled_time'])
            ->first();
        
        if ($existingSchedule) {
            return back()->withInput()
                ->withErrors(['scheduled_time' => 'A schedule already exists for this venue on this date and time. Please choose a different time slot.']);
        }
        
        // Check venue availability
        $scheduledDateTime = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'];
        $endDateTime = new \DateTime($scheduledDateTime);
        $endDateTime->modify('+' . $validated['duration_minutes'] . ' minutes');
        
        $isAvailable = $this->checkVenueAvailability(
            $validated['venue_id'],
            new \DateTime($scheduledDateTime),
            $endDateTime
        );
        
        if (!$isAvailable) {
            return back()->withInput()
                ->withErrors(['venue_id' => 'This venue is not available at the selected time.']);
        }
        
        $validated['status'] = 'pending';
        $validated['confidence_score'] = 0.8;
        
        $schedule = Schedule::create($validated);
        
        // Load event with teams for display
        $schedule->load(['event.sport', 'event.team1', 'event.team2', 'venue']);
        
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    /**
     * Create an event (by selecting teams) AND schedule it in one submit.
     */
    public function storeWithEvent(Request $request)
    {
        $validated = $request->validate([
            // Event
            'title' => 'required|string|max:255',
            'team1_id' => 'required|exists:teams,id',
            'team2_id' => 'required|exists:teams,id|different:team1_id',
            'status' => 'required|in:pending,confirmed,ongoing,cancelled',

            // Schedule
            'venue_id' => 'required|exists:venues,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:30|max:300',
            'notes' => 'nullable|string|max:1000',
        ]);

        $team1 = Team::findOrFail($validated['team1_id']);
        $team2 = Team::findOrFail($validated['team2_id']);

        if ($team1->status !== 'approved') {
            return back()->withInput()->withErrors(['team1_id' => 'Team 1 must be approved to create an event.']);
        }
        if ($team2->status !== 'approved') {
            return back()->withInput()->withErrors(['team2_id' => 'Team 2 must be approved to create an event.']);
        }

        // Check for duplicate events (same pair in any order)
        $existingEvent = Event::where(function ($query) use ($validated) {
            $query->where('team1_id', $validated['team1_id'])
                ->where('team2_id', $validated['team2_id']);
        })->orWhere(function ($query) use ($validated) {
            $query->where('team1_id', $validated['team2_id'])
                ->where('team2_id', $validated['team1_id']);
        })->first();

        if ($existingEvent) {
            return back()->withInput()->withErrors(['team2_id' => 'An event between these teams already exists.']);
        }

        // Check for existing schedule with duplicate date/time at same venue
        $existingSchedule = Schedule::where('venue_id', $validated['venue_id'])
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('scheduled_time', $validated['scheduled_time'])
            ->first();

        if ($existingSchedule) {
            return back()->withInput()
                ->withErrors(['scheduled_time' => 'A schedule already exists for this venue on this date and time. Please choose a different time slot.']);
        }

        // Check venue availability (same logic as store())
        $scheduledDateTime = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'];
        $endDateTime = new \DateTime($scheduledDateTime);
        $endDateTime->modify('+' . $validated['duration_minutes'] . ' minutes');

        $isAvailable = $this->checkVenueAvailability(
            $validated['venue_id'],
            new \DateTime($scheduledDateTime),
            $endDateTime
        );

        if (!$isAvailable) {
            return back()->withInput()
                ->withErrors(['venue_id' => 'This venue is not available at the selected time.']);
        }

        DB::beginTransaction();

        try {
            $event = Event::create([
                'sport_id' => $team1->sport_id,
                'team1_id' => $validated['team1_id'],
                'team2_id' => $validated['team2_id'],
                'admin_id' => auth()->id(),
                'created_by' => auth()->id(),
                'title' => $validated['title'],
                'description' => 'Generated by ML matching system',
                'status' => $validated['status'],
            ]);

            $schedule = Schedule::create([
                'event_id' => $event->id,
                'venue_id' => $validated['venue_id'],
                'scheduled_date' => $validated['scheduled_date'],
                'scheduled_time' => $validated['scheduled_time'],
                'duration_minutes' => $validated['duration_minutes'],
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'],
                'confidence_score' => 0.8,
            ]);

            // Best-effort prediction (don’t fail the whole flow if ML is down)
            $this->generatePredictionForEvent($event);

            DB::commit();

            return redirect()
                ->route('admin.events.index')
                ->with('success', 'Event and schedule created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Failed to create event + schedule: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Display the specified schedule.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load(['event.sport', 'event.team1', 'event.team2', 'venue', 'matchResult']);
        return view('admin.schedules.show', compact('schedule'));
    }
    
    /**
     * Show the form for editing the specified schedule.
     */
    public function edit(Schedule $schedule)
    {
        $schedule->load(['event', 'venue']);
        $events = Event::all();
        $venues = Venue::all();
        $teams = Team::with('sport')->get();
        return view('admin.schedules.edit', compact('schedule', 'events', 'venues', 'teams'));
    }
    
    /**
     * Update the specified schedule in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:30|max:300',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string|max:1000',
            'team1_id' => 'nullable|exists:teams,id',
            'team2_id' => 'nullable|exists:teams,id',
        ]);

        // Check for conflicting schedules at same venue/date/time (excluding current schedule)
        $conflictingSchedule = Schedule::where('venue_id', $validated['venue_id'])
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('scheduled_time', $validated['scheduled_time'])
            ->where('id', '!=', $schedule->id)
            ->first();
        
        if ($conflictingSchedule) {
            return back()->withInput()
                ->withErrors(['scheduled_time' => 'Another schedule already exists for this venue on this date and time. Please choose a different time slot.']);
        }
        
        // Update schedule details
        $schedule->update([
            'venue_id' => $validated['venue_id'],
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'],
            'duration_minutes' => $validated['duration_minutes'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);
        
        // Update event teams if provided
        if ($schedule->event && (isset($validated['team1_id']) || isset($validated['team2_id']))) {
            $schedule->event->update([
                'team1_id' => $validated['team1_id'] ?? $schedule->event->team1_id,
                'team2_id' => $validated['team2_id'] ?? $schedule->event->team2_id,
            ]);
        }
        
        return redirect()->route('admin.schedules.show', $schedule)
            ->with('success', 'Schedule updated successfully.');
    }
    
    /**
     * Delete the specified schedule.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
    
    /**
     * Show the match result form for a completed schedule.
     */
    public function showResultForm(Schedule $schedule)
    {
        if ($schedule->status !== 'completed' && $schedule->status !== 'pending') {
            return back()->withErrors(['error' => 'You can only submit results for pending matches or update completed ones.']);
        }
        
        $schedule->load(['event.sport', 'event.team1', 'event.team2', 'venue', 'matchResult']);
        
        return view('admin.schedules.result-form', compact('schedule'));
    }
    
    /**
     * Store the match result.
     */
    public function storeResult(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'team1_score' => 'required|integer|min:0',
            'team2_score' => 'required|integer|min:0',
            'team1_win_rate' => 'nullable|numeric|min:0|max:1',
            'team1_recent_performance' => 'nullable|numeric|min:0|max:1',
            'team1_avg_player_strength' => 'nullable|numeric|min:0|max:1',
            'team1_consistency_score' => 'nullable|numeric|min:0|max:1',
            'team2_win_rate' => 'nullable|numeric|min:0|max:1',
            'team2_recent_performance' => 'nullable|numeric|min:0|max:1',
            'team2_avg_player_strength' => 'nullable|numeric|min:0|max:1',
            'team2_consistency_score' => 'nullable|numeric|min:0|max:1',
            'send_to_ml' => 'nullable|boolean',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Determine winning team
            $team1Score = $validated['team1_score'];
            $team2Score = $validated['team2_score'];
            
            if ($team1Score > $team2Score) {
                $winningTeam = 1;
                $resultStatus = 'won';
            } elseif ($team2Score > $team1Score) {
                $winningTeam = 2;
                $resultStatus = 'won';
            } else {
                $winningTeam = null;
                $resultStatus = 'draw';
            }
            
            $modelInputs = [
                'team1' => [
                    'win_rate' => isset($validated['team1_win_rate']) ? (float) $validated['team1_win_rate'] : 0.5,
                    'recent_performance' => isset($validated['team1_recent_performance']) ? (float) $validated['team1_recent_performance'] : 0.5,
                    'avg_player_strength' => isset($validated['team1_avg_player_strength']) ? (float) $validated['team1_avg_player_strength'] : 0.5,
                    'consistency_score' => isset($validated['team1_consistency_score']) ? (float) $validated['team1_consistency_score'] : 0.5,
                ],
                'team2' => [
                    'win_rate' => isset($validated['team2_win_rate']) ? (float) $validated['team2_win_rate'] : 0.5,
                    'recent_performance' => isset($validated['team2_recent_performance']) ? (float) $validated['team2_recent_performance'] : 0.5,
                    'avg_player_strength' => isset($validated['team2_avg_player_strength']) ? (float) $validated['team2_avg_player_strength'] : 0.5,
                    'consistency_score' => isset($validated['team2_consistency_score']) ? (float) $validated['team2_consistency_score'] : 0.5,
                ],
            ];

            $resultFields = collect($validated)->except([
                'team1_win_rate',
                'team1_recent_performance',
                'team1_avg_player_strength',
                'team1_consistency_score',
                'team2_win_rate',
                'team2_recent_performance',
                'team2_avg_player_strength',
                'team2_consistency_score',
            ])->all();

            $existingFeedback = [];
            if ($schedule->matchResult && $schedule->matchResult->ml_feedback) {
                $decodedFeedback = json_decode($schedule->matchResult->ml_feedback, true);
                if (is_array($decodedFeedback)) {
                    $existingFeedback = $decodedFeedback;
                }
            }

            $resultData = array_merge($resultFields, [
                'schedule_id' => $schedule->id,
                'event_id' => $schedule->event_id,
                'venue_id' => $schedule->venue_id,
                'winning_team' => $winningTeam,
                'result_status' => $resultStatus,
                'recorded_by' => Auth::id(),
                'recorded_at' => now(),
                'sent_to_ml_model' => $request->has('send_to_ml') && $request->send_to_ml,
                'ml_feedback' => json_encode(array_merge($existingFeedback, [
                    'model_inputs' => $modelInputs,
                ])),
            ]);
            
            $matchResult = MatchResult::updateOrCreate(
                ['schedule_id' => $schedule->id],
                $resultData
            );
            
            // Update schedule status to completed
            $schedule->update(['status' => 'completed']);
            
            // If marked to send to ML, queue for processing
            if ($request->has('send_to_ml') && $request->send_to_ml) {
                $this->sendToMLBackend($matchResult);
            }
            
            DB::commit();
            
            return redirect()->route('admin.schedules.show', $schedule)
                ->with('success', 'Match result recorded successfully.' . 
                       ($request->send_to_ml ? ' Data queued for ML model training.' : ''));
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->withErrors(['error' => 'Failed to record match result: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Mark schedule as confirmed.
     */
    public function confirm(Schedule $schedule)
    {
        $schedule->update(['status' => 'confirmed']);
        
        return back()->with('success', 'Schedule confirmed successfully.');
    }
    
    /**
     * Mark schedule as cancelled.
     */
    public function cancel(Schedule $schedule)
    {
        $schedule->update(['status' => 'cancelled']);
        
        return back()->with('success', 'Schedule cancelled.');
    }
    
    /**
     * Get available time slots for a venue on a specific date.
     */
    public function getAvailableSlots(Request $request)
    {
        try {
            $validated = $request->validate([
                'venue_id' => 'required|exists:venues,id',
                'date' => 'required|date_format:Y-m-d',
                'duration_minutes' => 'nullable|integer|min:30|max:300',
            ]);
            
            $date = $validated['date'];
            $venueId = $validated['venue_id'];
            $durationMinutes = (int) ($validated['duration_minutes'] ?? 60);
            
            $slots = $this->generateTimeSlots($venueId, $date, $durationMinutes);
            
            return response()->json(['slots' => $slots, 'success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Validation error in getAvailableSlots: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error fetching available slots: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error loading slots: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Generate time slots from 12 PM to 4:30 PM with 1-hour intervals.
     */
    private function generateTimeSlots($venueId, $date, int $durationMinutes = 60): array
    {
        $slots = [];
        
        // Time range: 12 PM (12:00) to 4:30 PM (16:30)
        $startHour = 12;
        $endHour = 16;
        $endMinute = 30;
        
        $current = new \DateTime("$date 12:00");
        $end = new \DateTime("$date 16:30");
        $slotStepMinutes = max(15, $durationMinutes);
        
        while ($current <= $end) {
            $nextSlot = clone $current;
            $nextSlot->modify('+' . $durationMinutes . ' minutes');
            
            // Check if venue is available for this slot
            if ($nextSlot <= $end) {
                $isAvailable = $this->checkVenueAvailability(
                    $venueId,
                    $current,
                    $nextSlot
                );
                
                if ($isAvailable) {
                    $slots[] = [
                        'time' => $current->format('H:i'),
                        'display' => $current->format('g:i A'),
                        'available' => true,
                    ];
                }
            }
            
            $current->modify('+' . $slotStepMinutes . ' minutes');
        }
        
        return $slots;
    }
    
    /**
     * Check if a venue is available for the given time range.
     */
    private function checkVenueAvailability($venueId, \DateTime $startTime, \DateTime $endTime): bool
    {
        try {
            // Get all existing schedules for this venue
            $schedules = Schedule::where('venue_id', $venueId)
                ->whereIn('status', ['pending', 'confirmed', 'completed'])
                ->select('scheduled_date', 'scheduled_time', 'duration_minutes')
                ->get();
            
            // Check for conflicts using PHP logic instead of complex SQL
            foreach ($schedules as $schedule) {
                $existingStart = new \DateTime($schedule->scheduled_date . ' ' . $schedule->scheduled_time);
                $existingEnd = (clone $existingStart)->modify("+{$schedule->duration_minutes} minutes");
                
                // Check if requested time overlaps with existing schedule
                // Overlap occurs if: startTime < existingEnd AND endTime > existingStart
                if ($startTime < $existingEnd && $endTime > $existingStart) {
                    return false; // Conflict found
                }
            }
            
            return true; // No conflicts
        } catch (\Exception $e) {
            \Log::error('Error checking venue availability: ' . $e->getMessage());
            return true; // Default to available on error (safer approach)
        }
    }
    
    /**
     * Send match result to ML backend for training.
     */
    private function sendToMLBackend(MatchResult $matchResult)
    {
        try {
            $mlUrl = config('services.ml_backend_url', 'http://localhost:5000/api');
            
            $trainingData = $matchResult->toMLTrainingFormat();
            
            // Send to ML backend
            $response = Http::timeout(30)
                ->post("{$mlUrl}/training/add-data", [
                    'match_data' => $trainingData,
                    'dataset_name' => 'match_results_' . now()->format('Y_m'),
                ]);
            
            if ($response->successful()) {
                $existingFeedback = [];
                if ($matchResult->ml_feedback) {
                    $decoded = json_decode($matchResult->ml_feedback, true);
                    if (is_array($decoded)) {
                        $existingFeedback = $decoded;
                    }
                }

                $matchResult->update([
                    'sent_to_ml_model' => true,
                    'ml_processed_at' => now(),
                    'ml_feedback' => json_encode(array_merge($existingFeedback, [
                        'ml_response' => $response->json(),
                    ])),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send match result to ML backend: ' . $e->getMessage());
        }
    }

    private function generatePredictionForEvent(Event $event): void
    {
        try {
            $event->loadMissing(['team1', 'team2']);

            if (!$event->team1 || !$event->team2) {
                return;
            }

            $mlBackendUrl = env('ML_BACKEND_URL', 'http://localhost:5000');
            $response = Http::timeout(10)->post($mlBackendUrl . '/predict-match', [
                'team1_name' => $event->team1->name,
                'team2_name' => $event->team2->name,
            ]);

            if (!$response->successful()) {
                return;
            }

            $prediction = $response->json();
            $team1Probability = (float) ($prediction['team1_win_probability'] ?? 0.5);
            $team2Probability = (float) ($prediction['team2_win_probability'] ?? 0.5);
            $confidenceScore = isset($prediction['confidence_score'])
                ? (float) $prediction['confidence_score']
                : (isset($prediction['confidence']) ? (float) $prediction['confidence'] : max($team1Probability, $team2Probability));

            EventPrediction::updateOrCreate(
                ['event_id' => $event->id],
                [
                    'team1_win_probability' => $team1Probability,
                    'team2_win_probability' => $team2Probability,
                    'predicted_winner' => $prediction['predicted_winner'] ?? 1,
                    'confidence_score' => $confidenceScore,
                    'model_version' => '1.0',
                ]
            );
        } catch (\Exception $e) {
            // Ignore ML errors for this combined flow
        }
    }
}
