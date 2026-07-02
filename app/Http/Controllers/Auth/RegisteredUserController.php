<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Department;
use App\Models\Sport;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $departments = Department::all();
        $sports = Sport::all();
        return view('auth.register', compact('departments', 'sports'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'gender' => ['required', 'string', 'in:male,female,other'],
            'registration_number' => ['required', 'string', 'max:255', 'unique:students,registration_number'],
            'department_id' => ['required', 'exists:departments,id'],
            'sport_preferences' => ['required', 'array', 'min:3'],
            'sport_preferences.*' => ['distinct', 'integer', 'exists:sports,id'],
        ]);

        // Use transaction to ensure data consistency
        DB::transaction(function () use ($request) {
            // Create the user
            $user = User::create([
                'name' => $request->name, // Add this if your users table has name field
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Assign student role if using roles
            // $user->assignRole('student');

            // Create student record
            $student = Student::create([
                'user_id' => $user->id,
                'registration_number' => $request->registration_number,
                'gender' => $request->gender,
                'department_id' => $request->department_id,
            ]);

            // Save sport preferences
            if ($request->has('sport_preferences')) {
                $sportPreferences = collect($request->input('sport_preferences', []))
                    ->map(fn ($sportId) => (int) $sportId)
                    ->unique()
                    ->values()
                    ->all();

                if (!empty($sportPreferences)) {
                    $student->sportPreferences()->syncWithoutDetaching($sportPreferences);
                }
            }

            event(new Registered($user));
            Auth::login($user);
        });

        return redirect(RouteServiceProvider::HOME);
    }
}