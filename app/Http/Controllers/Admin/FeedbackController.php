<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the feedback.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Feedback::with(['student.user', 'student.department']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('feedback_text', 'like', "%{$search}%");
        }

        // Department filter
        if ($request->filled('department_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $feedbacks = $query->latest()->paginate(20);

        return view('admin.feedbacks.index', compact('feedbacks'));
    }

    /**
     * Display the specified feedback.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\View\View
     */
    public function show(Feedback $feedback)
    {
        $feedback->load('student.user');

        return view('admin.feedbacks.show', compact('feedback'));
    }
}