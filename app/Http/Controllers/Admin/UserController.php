<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Department;
use App\Models\Student;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends AdminController
{
    /**
     * Display a listing of the users.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $students = collect();
        $admins = collect();
        $users = collect(); // Initialize the users collection
        
        // Get students if not filtering for admins only
        if (!$request->filled('role') || $request->role === 'student') {
            $studentsQuery = Student::with(['user', 'department']);
            
            // Filter by department
            if ($request->filled('department_id')) {
                $studentsQuery->where('department_id', $request->department_id);
            }
            
            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $studentsQuery->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('registration_number', 'like', "%{$search}%");
            }
            
            $students = $studentsQuery->get()->map(function($student) {
                $user = $student->user;
                return (object) [
                    'id' => $student->id,
                    'name' => $user ? $user->name : 'N/A',
                    'email' => $user ? $user->email : 'N/A',
                    'role' => 'student',
                    'department' => $student->department,
                    'registration_number' => $student->registration_number,
                    'profile_photo' => $student->profile_photo,
                    'gender' => $student->gender,
                    'user_id' => $student->user_id,
                    'created_at' => $student->created_at,
                ];
            });
            
            $users = $users->merge($students);
        }
        
        // Get admins if not filtering for students only
        if (!$request->filled('role') || $request->role === 'admin') {
            $adminsQuery = Admin::with('user');
            
            // Search functionality for admins
            if ($request->filled('search')) {
                $search = $request->search;
                $adminsQuery->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
                });
            }
            
            $admins = $adminsQuery->get()->map(function($admin) {
                $user = $admin->user;
                return (object) [
                    'id' => $admin->id,
                    'name' => ($user && $user->name) ? $user->name : ($admin->name ?? 'Unknown Admin'),
                    'email' => $user ? $user->email : 'N/A',
                    'role' => 'admin',
                    'department' => null,
                    'registration_number' => null,
                    'profile_photo' => null,
                    'gender' => null,
                    'user_id' => $admin->user_id,
                    'created_at' => $admin->created_at,
                ];
            });
            
            $users = $users->merge($admins);
        }
        
        // Sort by created_at asc
        $users = $users->sortBy('created_at');
        
        // Manual pagination
        $perPage = 15;
        $currentPage = $request->get('page', 1);
        $total = $users->count();
        $users = $users->forPage($currentPage, $perPage);
        
        // Create paginator
        $users = new \Illuminate\Pagination\LengthAwarePaginator(
            $users,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
                'query' => $request->query(),
            ]
        );
        
        $departments = Department::orderBy('name')->get();
        
        return view('admin.users.index', compact('users', 'departments', 'request'));
    }
    
    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.users.create', compact('departments'));
    }
    
    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,student',
            'gender' => 'required_if:role,student|in:male,female,other',
            'profile_photo' => 'nullable|image|max:2048',
            'registration_number' => 'required_if:role,student|string|max:255|unique:students,registration_number',
            'department_id' => 'required_if:role,student|exists:departments,id',
        ]);

        // Handle profile photo upload
        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Create the user for authentication
        $user = User::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Create corresponding student or admin record
        if ($validated['role'] === 'student') {
            Student::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'registration_number' => $validated['registration_number'],
                'gender' => $validated['gender'],
                'profile_photo' => $profilePhotoPath,
                'department_id' => $validated['department_id'],
            ]);
        } elseif ($validated['role'] === 'admin') {
            Admin::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'username' => strtolower(str_replace(' ', '.', $validated['name'])),
                'role' => 'admin',
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }
    
    /**
     * Display the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Try to find student first, then admin
        $student = Student::with(['user', 'department', 'teams', 'captainedTeams'])->find($id);
        if ($student) {
            $user = $student->user;
            $user = (object) [
                'id' => $student->id,
                'name' => $user ? $user->name : 'N/A',
                'email' => $user ? $user->email : 'N/A',
                'role' => 'student',
                'department' => $student->department,
                'registration_number' => $student->registration_number,
                'profile_photo' => $student->profile_photo,
                'gender' => $student->gender,
                'user_id' => $student->user_id,
                'created_at' => $student->created_at,
                'teams' => $student->teams,
                'captainedTeams' => $student->captainedTeams,
                'events' => collect(), // Empty collection for students
            ];
        } else {
            $admin = Admin::with(['user', 'events'])->find($id);
            if ($admin) {
                $userModel = $admin->user;
                $user = (object) [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->user->email ?? 'N/A',
                    'role' => 'admin',
                    'department' => null,
                    'registration_number' => null,
                    'profile_photo' => null,
                    'gender' => null,
                    'user_id' => $admin->user_id,
                    'created_at' => $admin->created_at,
                    'teams' => collect(), // Empty collection for admins
                    'captainedTeams' => collect(), // Empty collection for admins
                    'events' => $admin->events,
                ];
            } else {
                abort(404, 'User not found');
            }
        }
        
        return view('admin.users.show', compact('user'));
    }
    
    /**
     * Show the form for editing the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Try to find student first, then admin
        $student = Student::with(['user', 'department'])->find($id);
        if ($student) {
            $userModel = $student->user;
            $user = (object) [
                'id' => $student->id,
                'name' => $userModel ? $userModel->name : 'N/A',
                'email' => $userModel ? $userModel->email : 'N/A',
                'role' => 'student',
                'department' => $student->department,
                'registration_number' => $student->registration_number,
                'profile_photo' => $student->profile_photo,
                'gender' => $student->gender,
                'user_id' => $student->user_id,
                'created_at' => $student->created_at,
                'department_id' => $student->department_id,
            ];
        } else {
            $admin = Admin::with('user')->find($id);
            if ($admin) {
                $user = (object) [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->user->email ?? 'N/A',
                    'role' => 'admin',
                    'department' => null,
                    'registration_number' => null,
                    'profile_photo' => null,
                    'gender' => null,
                    'user_id' => $admin->user_id,
                    'created_at' => $admin->created_at,
                    'department_id' => null,
                ];
            } else {
                abort(404, 'User not found');
            }
        }
        
        $departments = Department::all();
        return view('admin.users.edit', compact('user', 'departments'));
    }
    
    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Try to find student first, then admin
        $student = Student::find($id);
        $admin = null;
        
        if (!$student) {
            $admin = Admin::find($id);
            if (!$admin) {
                abort(404, 'User not found');
            }
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,student',
            'gender' => 'required_if:role,student|in:male,female,other',
            'profile_photo' => 'nullable|image|max:2048',
            'registration_number' => 'required_if:role,student|string|max:255',
            'department_id' => 'required_if:role,student|exists:departments,id',
        ]);
        
        // Handle profile photo upload
        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
        }
        
        if ($student) {
            // Update student
            $updateData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];
            
            if (isset($validated['password'])) {
                $updateData['password'] = Hash::make($validated['password']);
            }
            
            if ($profilePhotoPath) {
                $updateData['profile_photo'] = $profilePhotoPath;
            }
            
            if (isset($validated['gender'])) {
                $updateData['gender'] = $validated['gender'];
            }
            
            if (isset($validated['registration_number'])) {
                $updateData['registration_number'] = $validated['registration_number'];
            }
            
            if (isset($validated['department_id'])) {
                $updateData['department_id'] = $validated['department_id'];
            }
            
            $student->update($updateData);
            
            // Also update the user record
            if ($student->user) {
                $userUpdateData = ['email' => $validated['email']];
                if (isset($validated['password'])) {
                    $userUpdateData['password'] = Hash::make($validated['password']);
                }
                $student->user->update($userUpdateData);
            }
        } else {
            // Update admin
            $updateData = [
                'name' => $validated['name'],
            ];
            
            if (isset($validated['password'])) {
                $updateData['password'] = Hash::make($validated['password']);
            }
            
            $admin->update($updateData);
            
            // Also update the user record
            if ($admin->user) {
                $userUpdateData = ['email' => $validated['email']];
                if (isset($validated['password'])) {
                    $userUpdateData['password'] = Hash::make($validated['password']);
                }
                $admin->user->update($userUpdateData);
            }
        }
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }
    
    /**
     * Remove the specified user from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Try to find student first, then admin
        $student = Student::find($id);
        if ($student) {
            // Delete profile photo if exists
            if ($student->profile_photo) {
                Storage::disk('public')->delete($student->profile_photo);
            }
            
            // Delete the user record as well
            if ($student->user) {
                $student->user->delete();
            }
            
            $student->delete();
        } else {
            $admin = Admin::find($id);
            if ($admin) {
                // Delete the user record as well
                if ($admin->user) {
                    $admin->user->delete();
                }
                
                $admin->delete();
            } else {
                abort(404, 'User not found');
            }
        }
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Show students pending verification
     */
    public function pendingVerification()
    {
        $students = Student::with(['department', 'verifiedBy'])
            ->unverified()
            ->oldest()
            ->paginate(15);
            
        return view('admin.users.pending-verification', compact('students'));
    }

    /**
     * Verify a student
     */
    public function verifyStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'verification_notes' => 'nullable|string|max:1000',
        ]);

        $admin = $this->admin();
        
        $student->verify($admin->id, $validated['verification_notes']);

        return redirect()->back()
            ->with('success', 'Student verified successfully.');
    }

    /**
     * Unverify a student
     */
    public function unverifyStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'verification_notes' => 'nullable|string|max:1000',
        ]);

        $student->unverify($validated['verification_notes']);

        return redirect()->back()
            ->with('success', 'Student verification removed.');
    }

    /**
     * Show verified students
     */
    public function verifiedStudents()
    {
        $students = Student::with(['department', 'verifiedBy'])
            ->verified()
            ->orderBy('verified_at', 'asc')
            ->paginate(15);
            
        return view('admin.users.verified-students', compact('students'));
    }
}