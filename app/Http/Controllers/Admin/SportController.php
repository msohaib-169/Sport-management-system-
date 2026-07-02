<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use Illuminate\Http\Request;

class SportController extends Controller
{
    /**
     * Display a listing of sports
     */
    public function index(Request $request)
    {
        $sports = Sport::withCount('events')
            ->when($request->search, fn($query, $search) => 
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            )
            ->when($request->type, fn($query, $type) =>
                $query->where('type', $type)
            )
            ->orderBy('id', 'asc')
            ->paginate(15);

        return view('admin.sports.index', compact('sports'));
    }

    /**
     * Show the form for creating a new sport
     */
    public function create()
    {
        return view('admin.sports.create');
    }

    /**
     * Store a newly created sport
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:sports',
            'type' => 'required|in:team,individual',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'equipment_needed' => 'nullable|string',
            'max_players' => 'required|integer|min:1',
            'min_players' => 'required|integer|min:1|lte:max_players',
        ]);

        Sport::create($validated);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport created successfully');
    }

    /**
     * Display the specified sport
     */
    public function show(Sport $sport)
    {
        $sport->load(['events' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        
        return view('admin.sports.show', compact('sport'));
    }

    /**
     * Show the form for editing the sport
     */
    public function edit(Sport $sport)
    {
        return view('admin.sports.edit', compact('sport'));
    }

    /**
     * Update the specified sport
     */
    public function update(Request $request, Sport $sport)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:sports,name,'.$sport->id,
            'type' => 'required|in:team,individual',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'equipment_needed' => 'nullable|string',
            'max_players' => 'required|integer|min:1',
            'min_players' => 'required|integer|min:1|lte:max_players',
        ]);

        $sport->update($validated);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport updated successfully');
    }

    /**
     * Remove the specified sport
     */
    public function destroy(Sport $sport)
    {
        if ($sport->events()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete sport with associated events');
        }

        $sport->delete();
        
        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport deleted successfully');
    }
}
