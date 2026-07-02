<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Index - List all
    /**
     * Display a listing of notifications for the authenticated student.
     */
    public function index()
    {
        $student = auth()->user()->student;
        
        if (!$student) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');
        }
        
        $notifications = Notification::query()
            ->visibleToStudent($student->id)
            ->active()
            ->with(['students' => function($q) use ($student) {
                $q->where('students.id', $student->id);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Add is_read property to each notification
        $notifications->getCollection()->transform(function ($notification) use ($student) {
            $pivotRecord = $notification->students->where('id', $student->id)->first();
            $notification->is_read = $pivotRecord ? $pivotRecord->pivot->is_read : false;
            return $notification;
        });
        
        return view('student.notifications.index', [
            'recentNotifications' => $notifications,
            'unreadCount' => $this->getUnreadCount($student)
        ]);
    }
    
    /**
     * Get unread notifications count for a student
     */
    private function getUnreadCount($student)
    {
        return Notification::query()
            ->visibleToStudent($student->id)
            ->active()
            ->where(function ($query) use ($student) {
                $query->whereDoesntHave('students', function ($studentQuery) use ($student) {
                    $studentQuery->where('students.id', $student->id);
                })->orWhereHas('students', function ($studentQuery) use ($student) {
                    $studentQuery->where('students.id', $student->id)
                        ->where('notification_student.is_read', false);
                });
            })
            ->count();
    }

    // Create Form
    public function create()
    {
        return view('student.notifications.create');
    }

    // Store New
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'message' => 'required',
            'type' => 'required|in:info,warning,urgent',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date'
        ]);

        Notification::create($validated);

        return redirect()->route('student.notifications.index')
               ->with('success', 'Notification created!');
    }

    // Show Single
    public function show(Notification $notification)
    {
        $student = auth()->user()->student;
        
        if (!$student) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');
        }
        
        // Check if the notification is for this student
        $canView = Notification::query()
            ->whereKey($notification->id)
            ->visibleToStudent($student->id)
            ->exists();

        if (!$canView) {
            abort(403, 'You do not have permission to view this notification.');
        }

        // Mark as read if it's not already
        $existingPivot = $notification->students()->where('students.id', $student->id)->first();

        if ($existingPivot) {
            if (!$existingPivot->pivot->is_read) {
                $notification->students()->updateExistingPivot($student->id, [
                    'is_read' => true,
                    'updated_at' => now(),
                ]);
            }
        } else {
            $notification->students()->attach($student->id, [
                'is_read' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return view('student.notifications.show', compact('notification'));
    }

    // Edit Form
    public function edit(Notification $notification)
    {
        return view('student.notifications.edit', compact('notification'));
    }

    // Update
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'message' => 'required',
            'type' => 'required|in:info,warning,urgent',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'sometimes|boolean'
        ]);

        $notification->update($validated);

        return redirect()->route('student.notifications.index')
               ->with('success', 'Notification updated!');
    }

    // Delete
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return back()->with('success', 'Notification deleted!');
    }

    // Custom: Broadcast
    public function broadcast(Notification $notification)
    {
        $users = User::where('is_active', true)->get();
        
        $notification->recipients()->syncWithoutDetaching(
            $users->pluck('id')->toArray()
        );

        return back()->with('success', 'Broadcasted to '.$users->count().' users!');
    }

    // Custom: Update Status
    public function updateStatus(Request $request, Notification $notification)
    {
        $notification->update(['is_active' => $request->status]);
        
        return response()->json([
            'success' => true,
            'new_status' => $notification->is_active ? 'Active' : 'Inactive'
        ]);
    }

    // Custom: Recipients List
    public function recipients(Notification $notification)
    {
        $recipients = $notification->recipients()->paginate(10);
        return view('student.notifications.recipients', compact('notification', 'recipients'));
    }

    // Mark notification as read
    public function markAsRead(Notification $notification)
    {
        $student = auth()->user()->student;
        
        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }
        
        // Only allow marking as read if the notification is visible to this student
        $canAccess = Notification::query()
            ->whereKey($notification->id)
            ->visibleToStudent($student->id)
            ->exists();

        if ($canAccess) {
            
            // Check if already in pivot table
            $existingPivot = $notification->students()->where('students.id', $student->id)->first();
            
            if ($existingPivot) {
                // Update existing record
                $notification->students()->updateExistingPivot($student->id, [
                    'is_read' => !$existingPivot->pivot->is_read,
                    'updated_at' => now()
                ]);
            } else {
                // Create new pivot record
                $notification->students()->attach($student->id, [
                    'is_read' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            return back()->with('success', 'Notification updated successfully.');
        }
        
        return back()->with('error', 'Unauthorized action.');
    }
}