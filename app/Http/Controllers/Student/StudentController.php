<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('student');
    }

    /**
     * Show the student profile.
     */
    public function profile()
    {
        return redirect()->route('student.profile.show');
    }

    /**
     * Get the authenticated student.
     */
    public function student()
    {
        return Auth::user()->student;
    }
}