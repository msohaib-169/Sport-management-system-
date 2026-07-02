<?php

namespace App\Http\Controllers\Student;

use App\Models\Event;
use App\Models\Team;
use App\Models\User;
use App\Models\Sport;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EventController extends StudentController
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Display upcoming sports events with AI recommendations
     */
    public function index(Request $request)
    {
        $student = $this->student();

        $recommendedEvents = collect([]);

        $query = Event::with(['sport', 'admin'])
            ->whereIn('status', ['confirmed', 'pending']);

        // Filter by sport if requested
        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->sport_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhereHas('sport', function ($sportQuery) use ($request) {
                      $sportQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        $events = $query->latest()->get();
        $sports = Sport::all();
        
        // Format events into items array for the view
        $items = $events->map(function ($event) {
            return [
                'type' => 'event',
                'data' => $event,
                'date' => $event->created_at
            ];
        })->sortByDesc('date')->values();
        
        return view('student.events.index', compact('items', 'sports'));
    }

    /**
     * Display all events and schedules combined
     */
    public function allEvents(Request $request)
    {
        $student = $this->student();
        $teamIds = $student->teams()->pluck('teams.id')->toArray();

        // Auto-update event status to 'completed' if scheduled time has passed
        Event::with(['schedule'])
            ->whereIn('status', ['confirmed', 'pending', 'ongoing'])
            ->get()
            ->each(function ($event) {
                if ($event->schedule) {
                    try {
                        $scheduledDate = \Carbon\Carbon::parse($event->schedule->scheduled_date);
                        $scheduledTime = $event->schedule->scheduled_time ?? '00:00:00';
                        $scheduledDateTime = $scheduledDate->format('Y-m-d') . ' ' . $scheduledTime;
                        
                        $endTime = \Carbon\Carbon::parse($scheduledDateTime)
                            ->addMinutes($event->schedule->duration_minutes ?? 60);
                        
                        if ($endTime < now()) {
                            $event->update(['status' => 'completed']);
                        }
                    } catch (\Exception $e) {
                        // Skip if date parsing fails
                    }
                }
            });

        // If the student has no teams yet, show all upcoming events and schedules.
        $events = Event::with(['sport', 'admin', 'schedule.venue'])
            ->whereIn('status', ['confirmed', 'pending', 'ongoing', 'completed'])
            ->when(!empty($teamIds), function ($query) use ($teamIds) {
                $query->where(function ($query) use ($teamIds) {
                    $query->whereIn('team1_id', $teamIds)
                          ->orWhereIn('team2_id', $teamIds);
                });
            })
            ->whereDoesntHave('schedule')
            ->get();

        // Get schedules for student's teams, or all schedules if the student has no teams.
        $schedules = Schedule::with(['event.sport', 'event.team1', 'event.team2', 'venue'])
            ->when(!empty($teamIds), function ($query) use ($teamIds) {
                $query->whereHas('event', function ($q) use ($teamIds) {
                    $q->whereIn('team1_id', $teamIds)
                      ->orWhereIn('team2_id', $teamIds);
                });
            })
            ->orderBy('scheduled_date', 'desc')
            ->get();

        // Combine events and schedules (events without schedule first, schedule entries for scheduled events)
        $allItems = collect();
        
        // Add only unscheduled events to collection
        foreach ($events as $event) {
            $allItems->push([
                'type' => 'event',
                'data' => $event,
                'date' => $event->created_at
            ]);
        }
        
        // Add schedules to collection
        foreach ($schedules as $schedule) {
            $allItems->push([
                'type' => 'schedule',
                'data' => $schedule,
                'date' => $schedule->scheduled_date
            ]);
        }

        // Sort by date (most recent/upcoming first)
        $items = $allItems->sortByDesc('date')->values();

        return view('student.events.index', compact('items', 'student'));
    }
    
    /**
     * Display the specified event.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\View\View
     */
    public function show(Event $event)
    {
        $student = $this->student();
        $event->load(['sport', 'venue', 'teams' => function($query) {
            $query->approved();
        }]);
        
        // Get student's teams for this event
        $studentTeams = Team::whereHas('members', function($query) use ($student) {
            $query->where('student_id', $student->id);
        })->where('event_id', $event->id)->get();
        
        return view('student.events.show', compact('event', 'studentTeams'));
    }
    
    
}