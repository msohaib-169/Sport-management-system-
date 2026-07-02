<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Index - List all notifications
    public function index()
    {
        $notifications = Notification::withCount(['students as total_students', 'studentsWhoRead as read_count'])
            ->oldest()
            ->paginate(10);
        
        // For each notification, get the list of students who have read it
        foreach ($notifications as $notification) {
            $notification->read_percentage = $notification->total_students > 0 
                ? round(($notification->read_count / $notification->total_students) * 100) 
                : 0;
        }
        
        return view('admin.notifications.index', compact('notifications'));
    }

    // Create form
    public function create()
    {
        return view('admin.notifications.create', [
            'types' => Notification::TYPES,
            'priorities' => Notification::PRIORITIES
        ]);
    }

    // Store new notification
    public function store(Request $request)
    {
        // Debug: Log the request data
        \Log::info('Notification creation request:', $request->all());
        \Log::info('Current server time:', ['now' => now()->toDateTimeString()]);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', array_keys(Notification::TYPES)),
            'priority' => 'required|in:' . implode(',', array_keys(Notification::PRIORITIES)),
            'target_audience' => 'required|in:all_students,specific_student',
            'student_id' => 'nullable|required_if:target_audience,specific_student|exists:students,id',
            'message' => 'required|string',
            'start_date' => [
                'required',
                'date',
                'after_or_equal:' . now()->subMinute()->toDateTimeString() // Allow 1 minute buffer for timezone/processing delays
            ],
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
        ], [
            'start_date.after_or_equal' => 'The start date must be in the future. Current server time is ' . now()->format('M d, Y H:i:s'),
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
        ]);

        try {
            // Prepare notification data
            $notificationData = [
                'title' => $validated['title'],
                'message' => $validated['message'],
                'type' => $validated['type'],
                'priority' => $validated['priority'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
                'is_for_all_students' => $validated['target_audience'] === 'all_students',
                'student_id' => $validated['target_audience'] === 'specific_student' ? $validated['student_id'] : null,
            ];

            // Debug: Log the notification data
            \Log::info('Creating notification with data:', $notificationData);

            // Create the notification
            $notification = Notification::create($notificationData);

            // If it's a student-specific notification, attach to the student
            if ($validated['target_audience'] === 'specific_student' && !empty($validated['student_id'])) {
                $notification->students()->attach($validated['student_id'], [
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                \Log::info('Attached notification to student:', ['student_id' => $validated['student_id']]);
            }

            return redirect()
                ->route('admin.notifications.index')
                ->with('success', 'Notification created successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Error creating notification: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return back()
                ->withInput()
                ->with('error', 'Failed to create notification. Please check the logs for more details.');
        }
    }

    // Show single notification
    public function show(Notification $notification)
    {
        return view('admin.notifications.show', compact('notification'));
    }

    // Edit form
    public function edit(Notification $notification)
    {
        return view('admin.notifications.edit', [
            'notification' => $notification,
            'types' => Notification::TYPES,
            'priorities' => Notification::PRIORITIES
        ]);
    }

    // Update notification
    public function update(Request $request, Notification $notification)
    {
        // Custom validation rules for updates - allow updating existing notifications
        // even if their start date has passed
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:' . implode(',', array_keys(Notification::TYPES)),
            'priority' => 'required|in:' . implode(',', array_keys(Notification::PRIORITIES)),
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ], [
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
        ]);

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        $notification->update($validated);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification updated successfully!');
    }

    // Delete notification
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return back()->with('success', 'Notification deleted successfully!');
    }

    /**
     * Broadcast the notification to all targeted users.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function broadcast($id)
    {
        try {
            $notification = Notification::findOrFail($id);
            
            // If it's already broadcasted, just return with a message
            if ($notification->is_broadcasted) {
                return back()->with('info', 'This notification has already been broadcast.');
            }
            
            // Mark as broadcasted
            $notification->update(['is_broadcasted' => true]);
            
            // If it's for all students, we don't need to attach to each student
            // as the query in the student panel will check is_for_all_students flag
            if ($notification->student_id) {
                // For specific student, ensure it's attached in the pivot table
                $notification->students()->syncWithoutDetaching([
                    $notification->student_id => [
                        'is_read' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ]);
            }
            
            // Here you could add real-time broadcasting logic if needed
            // For example, using Laravel Echo and WebSockets
            
            return back()->with('success', 'Notification has been broadcast successfully!');
            
        } catch (\Exception $e) {
            \Log::error('Error broadcasting notification: ' . $e->getMessage());
            return back()->with('error', 'Failed to broadcast notification. Please try again.');
        }
    }
    
    /**
     * Show students who have read a notification
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function readByStudents($id)
    {
        $notification = Notification::with('studentsWhoRead')->findOrFail($id);
        $studentsWhoRead = $notification->studentsWhoRead()->paginate(10);
        
        return view('admin.notifications.read-by-students', [
            'notification' => $notification,
            'studentsWhoRead' => $studentsWhoRead
        ]);
    }
}
