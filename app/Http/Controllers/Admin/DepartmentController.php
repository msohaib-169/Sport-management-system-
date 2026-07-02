<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments
     */
    public function index(Request $request)
{
    $departments = Department::withCount('users')
        ->when($request->search, fn($query, $search) => 
            $query->where('name', 'like', "%{$search}%")
        )
        ->when($request->status, fn($query, $status) =>
            $query->where('status', $status)
        )
        ->orderBy('id', 'asc')
        ->paginate(15);

    return view('admin.departments.index', compact('departments'));
}
    /**
     * Show the form for creating a new department
     */
    public function create()
    {
        return view('admin.departments.create');
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments',
            'status' => 'required|in:active,inactive',
        ]);

        Department::create($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Department created successfully');
    }

    /**
     * Display the specified department
     */
    public function show(Department $department)
    {
        $department->load(['users' => function($query) {
            $query->orderBy('name');
        }]);
        
        return view('admin.departments.show', compact('department'));
    }

    /**
     * Show the form for editing the department
     */
    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,'.$department->id,
            'status' => 'required|in:active,inactive',
        ]);

        $department->update($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Department updated successfully');
    }

    /**
     * Remove the specified department
     */
    public function destroy(Department $department)
    {
        if ($department->users()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete department with assigned users');
        }

        $department->delete();
        
        return redirect()->route('admin.departments.index')
            ->with('success', 'Department deleted successfully');
    }
}