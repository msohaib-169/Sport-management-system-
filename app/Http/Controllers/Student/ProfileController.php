<?php

namespace App\Http\Controllers\Student;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends StudentController
{
    /**
     * Display the student's profile.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $student = $this->student();
        $student->load('department');
        
        return view('student.profile.show', compact('student'));
    }
    
    /**
     * Show the form for editing the student's profile.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $student = $this->student();
        $departments = Department::all();
        
        return view('student.profile.edit', compact('student', 'departments'));
    }
    
    /**
     * Update the student's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $student = $this->student();
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                Rule::unique('students')->ignore($student->id)
            ],
            'gender' => ['required', 'string', 'in:male,female,other'],
            'department_id' => ['required', 'exists:departments,id'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'preferred_sports' => ['nullable', 'array'],
            'preferred_sports.*' => ['exists:sports,id'],
        ]);
        
        // Handle profile photo upload if provided
        if ($request->hasFile('profile_photo')) {
            // Delete old profile photo if exists
            if ($student->profile_photo) {
                Storage::disk('public')->delete($student->profile_photo);
            }
            
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $validated['profile_photo'] = $path;
        }
        
        // Update student profile
        $student->update($validated);
        
        // Update sports preferences
        if ($request->has('preferred_sports')) {
            $student->preferredSports()->sync($request->preferred_sports);
        } else {
            $student->preferredSports()->detach();
        }
        
        return redirect()->route('student.profile.show')
            ->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Show the form for changing the student's password.
     *
     * @return \Illuminate\View\View
     */
    public function editPassword()
    {
        return view('student.profile.edit-password');
    }
    
    /**
     * Update the student's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
        
        $this->student()->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        return redirect()->route('student.profile.show')
            ->with('success', 'Password updated successfully.');
    }
}