<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    /**
     * Get the authenticated admin user.
     *
     * @return \App\Models\Admin|\App\Models\User|null
     */
    protected function getAdminUser()
    {
        // First check the admin guard
        if (Auth::guard('admin')->check()) {
            return Auth::guard('admin')->user();
        }
        
        // Then check the web guard for users with admin role
        if (Auth::check() && Auth::user()->isAdmin()) {
            return Auth::user();
        }
        
        return null;
    }

    /**
     * Show the admin profile.
     */
    public function showProfile()
    {
        $admin = $this->getAdminUser();
        
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please login to access your profile.');
        }

        // Get admin statistics
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_events' => \App\Models\Event::count(),
            'total_teams' => \App\Models\Team::count(),
            'total_departments' => \App\Models\Department::count(),
        ];

        return view('admin.profile.show', compact('admin', 'stats'));
    }

    /**
     * Show the form for editing the admin profile.
     */
    public function editProfile()
    {
        $admin = $this->getAdminUser();
        
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please login to access your profile.');
        }

        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update the admin profile.
     */
    public function updateProfile(Request $request)
    {
        $admin = $this->getAdminUser();
        
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please login to access your profile.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($admin->profile_photo) {
                Storage::disk('public')->delete($admin->profile_photo);
            }
            
            $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
            $admin->profile_photo = $photoPath;
        }

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->save();

        return redirect()->route('admin.profile.show')->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the form for editing the admin password.
     */
    public function editPassword()
    {
        $admin = $this->getAdminUser();
        
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please login to access your profile.');
        }

        return view('admin.profile.edit-password', compact('admin'));
    }

    /**
     * Update the admin password.
     */
    public function updatePassword(Request $request)
    {
        $admin = $this->getAdminUser();
        
        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please login to access your profile.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.profile.show')->with('success', 'Password updated successfully!');
    }
}