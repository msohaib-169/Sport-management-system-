<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of schedules for the student's teams
     */
    public function index(Request $request)
    {
        $student = auth()->user()->student;

        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Student profile not found');
        }

        // Get team IDs for the student
        $teamIds = $student->teams->pluck('id');

        // Get schedules for events involving student's teams
        $query = Schedule::whereHas('event', function ($q) use ($teamIds) {
            $q->whereIn('team1_id', $teamIds)
              ->orWhereIn('team2_id', $teamIds);
        })->with(['event.sport', 'event.team1', 'event.team2', 'venue']);

        // Filter by date if provided
        if ($request->has('date') && $request->date) {
            $query->whereDate('scheduled_date', $request->date);
        }

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $schedules = $query->paginate(12);

        return view('student.schedules.index', compact('schedules'));
    }

    /**
     * Display the specified schedule
     */
    public function show(Schedule $schedule)
    {
        $student = auth()->user()->student;

        // Verify student is part of one of the teams in the event
        $teamIds = $student->teams->pluck('id');
        
        if (!$schedule->event->team1_id || !$schedule->event->team2_id) {
            return redirect()->route('student.schedules.index')
                ->with('error', 'This event schedule is not yet finalized');
        }

        if (!$teamIds->contains($schedule->event->team1_id) && 
            !$teamIds->contains($schedule->event->team2_id)) {
            abort(403, 'Unauthorized to view this schedule');
        }

        $schedule->load(['event.sport', 'event.team1.members', 'event.team2.members', 'venue']);

        return view('student.schedules.show', compact('schedule'));
    }
}
