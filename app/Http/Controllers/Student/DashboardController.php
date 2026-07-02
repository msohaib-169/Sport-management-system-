<?php

namespace App\Http\Controllers\Student;

use App\Models\Event;
use App\Models\Team;
use App\Models\Schedule;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends StudentController
{
    /**
     * Display the student dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $student = $this->student();
        
        // Check if tables exist before querying
        $registeredEvents = 0;
        $registeredSports = 0;
        $teamMemberships = 0;
        $hasUnreadNotifications = false;
        
        if (Schema::hasTable('registrations')) {
            $registeredEvents = DB::table('registrations')
                ->where('student_id', $student->id)
                ->count();
        }

        if (Schema::hasTable('sport_registrations')) {
            $registeredSports = DB::table('sport_registrations')
                ->where('student_id', $student->id)
                ->count();
        }
        
        // Get upcoming matches count for this week
        try {
            if (Schema::hasTable('schedules')) {
                $upcomingMatches = Schedule::whereDate('scheduled_date', '>=', now()->toDateString())
                    ->whereDate('scheduled_date', '<=', now()->addDays(7)->toDateString())
                    ->count();
            } else {
                $upcomingMatches = 0;
            }
        } catch (\Exception $e) {
            $upcomingMatches = 0;
        }
        
        // Get completed events count
        try {
            if (Schema::hasTable('schedules')) {
                $completedEvents = Schedule::where('status', 'completed')
                    ->count();
            } else {
                $completedEvents = 0;
            }
        } catch (\Exception $e) {
            $completedEvents = 0;
        }
        
        // Check for team memberships table
        if (Schema::hasTable('student_team_memberships')) {
            $teamMemberships = DB::table('student_team_memberships')
                ->where('student_id', $student->id)
                ->count();
        }
        
        // Get upcoming events (from Schedule table with proper relations)
        try {
            if (Schema::hasTable('schedules')) {
                $upcomingEvents = Schedule::with(['event.sport', 'venue'])
                    ->whereDate('scheduled_date', '>=', now()->toDateString())
                    ->orderBy('scheduled_date', 'asc')
                    ->take(3)
                    ->get()
                    ->map(function ($schedule) {
                        return [
                            'name' => $schedule->event->title ?? 'Event',
                            'date' => $schedule->scheduled_date->format('M d, Y'),
                            'location' => $schedule->venue->name ?? 'TBD',
                            'status' => 'Scheduled',
                            'sport' => $schedule->event->sport->name ?? 'N/A'
                        ];
                    });
            } else {
                $upcomingEvents = collect([]);
            }
        } catch (\Exception $e) {
            $upcomingEvents = collect([]);
        }

        // Get all upcoming events from admin panel
        try {
            if (Schema::hasTable('schedules')) {
                $allUpcomingEvents = Schedule::with(['event.sport', 'venue'])
                    ->whereDate('scheduled_date', '>=', now()->toDateString())
                    ->orderBy('scheduled_date', 'asc')
                    ->get();
            } else {
                $allUpcomingEvents = collect([]);
            }
        } catch (\Exception $e) {
            $allUpcomingEvents = collect([]);
        }
            
        // Get recent notifications
        try {
            if (Schema::hasTable('notifications')) {
                $recentNotifications = Notification::query()
                    ->visibleToStudent($student->id)
                    ->active()
                    ->with(['students' => function ($query) use ($student) {
                        $query->where('students.id', $student->id);
                    }])
                    ->orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();
                
                // Add is_read property to each notification and check for unread
                $recentNotifications->transform(function ($notification) use ($student) {
                    $pivotRecord = $notification->students->where('id', $student->id)->first();
                    $notification->is_read = $pivotRecord ? $pivotRecord->pivot->is_read : false;
                    return $notification;
                });

                // Check if there are any unread notifications
                $hasUnreadNotifications = $recentNotifications->where('is_read', false)->count() > 0;
            } else {
                $recentNotifications = collect([]);
            }
        } catch (\Exception $e) {
            $recentNotifications = collect([]);
        }
        
        return view('student.dashboard', compact(
            'student',
            'registeredEvents',
            'registeredSports',
            'upcomingMatches',
            'completedEvents',
            'teamMemberships',
            'upcomingEvents',
            'allUpcomingEvents',
            'recentNotifications',
            'hasUnreadNotifications'
        ));
    }
}