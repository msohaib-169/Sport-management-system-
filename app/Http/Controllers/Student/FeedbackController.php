<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the student's feedback.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $feedbacks = Feedback::where('student_id', Auth::user()->student->id)
            ->latest()
            ->paginate(10);

        return view('student.feedbacks.index', compact('feedbacks'));
    }

    /**
     * Show the form for creating a new feedback entry.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('student.feedbacks.create');
    }

    /**
     * Store a newly created feedback in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'feedback_text' => 'required|string|max:5000',
        ]);

        Feedback::create([
            'student_id' => Auth::user()->student->id,
            'feedback_text' => $request->feedback_text,
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.feedbacks.index')->with('success', 'Thank you for your feedback!');
    }

    /**
     * Display the specified feedback.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\View\View
     */
    public function show(Feedback $feedback)
    {
        // Ensure the feedback belongs to the authenticated student
        if ($feedback->student_id !== Auth::user()->student->id) {
            abort(403);
        }

        return view('student.feedbacks.show', compact('feedback'));
    }
}
