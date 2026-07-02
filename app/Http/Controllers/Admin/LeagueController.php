<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\League;
use App\Models\Sport;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeagueController extends Controller
{
    /**
     * Display a listing of leagues
     */
    public function index(Request $request)
    {
        $leagues = League::with('sport')
            ->withCount('teams')
            ->when($request->search, fn($query, $search) => 
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            )
            ->when($request->status, fn($query, $status) =>
                $query->where('status', $status)
            )
            ->when($request->sport_id, fn($query, $sportId) =>
                $query->where('sport_id', $sportId)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $sports = Sport::all();

        return view('admin.leagues.index', compact('leagues', 'sports'));
    }

    /**
     * Show the form for creating a new league
     */
    public function create()
    {
        $sports = Sport::all();
        // Get teams that are approved and not yet assigned to a league
        $availableTeams = Team::where('status', 'approved')
            ->whereNull('league_id')
            ->with('sport', 'captain')
            ->orderBy('name')
            ->get();
        
        return view('admin.leagues.create', compact('sports', 'availableTeams'));
    }

    /**
     * Get teams by sport (AJAX endpoint)
     */
    public function getTeamsBySport($sport)
    {
        $teams = Team::where('status', 'approved')
            ->where('sport_id', $sport)
            ->whereNull('league_id')
            ->with('sport', 'captain')
            ->orderBy('name')
            ->get();

        return response()->json($teams);
    }

    /**
     * Store a newly created league
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_id' => 'required|exists:sports,id',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'max_teams' => 'nullable|integer|min:1',
            'season' => 'nullable|string|max:255',
            'rules' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'teams' => 'nullable|array',
            'teams.*' => 'integer|exists:teams,id',
        ]);

        $teams = $validated['teams'] ?? [];
        unset($validated['teams']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('leagues', 'public');
        }

        $league = League::create($validated);

        // Attach teams to the league
        if (!empty($teams)) {
            Team::whereIn('id', $teams)->update(['league_id' => $league->id]);
        }

        return redirect()->route('admin.leagues.index')
            ->with('success', 'League created successfully');
    }

    /**
     * Display the specified league
     */
    public function show(League $league)
    {
        $league->load(['sport', 'teams' => function($query) {
            $query->with('sport', 'members')->orderBy('name');
        }]);
        
        return view('admin.leagues.show', compact('league'));
    }

    /**
     * Show the form for editing the league
     */
    public function edit(League $league)
    {
        $sports = Sport::all();
        // Get current teams in the league
        $currentTeams = $league->teams()->pluck('id')->toArray();
        // Get teams that are approved and either in this league or not in any league
        $availableTeams = Team::where('status', 'approved')
            ->where(function($query) use ($currentTeams) {
                $query->whereNull('league_id')
                    ->orWhereIn('id', $currentTeams);
            })
            ->with('sport', 'captain')
            ->orderBy('name')
            ->get();
        
        return view('admin.leagues.edit', compact('league', 'sports', 'availableTeams', 'currentTeams'));
    }

    /**
     * Update the specified league
     */
    public function update(Request $request, League $league)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_id' => 'required|exists:sports,id',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'max_teams' => 'nullable|integer|min:1',
            'season' => 'nullable|string|max:255',
            'rules' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'teams' => 'nullable|array',
            'teams.*' => 'integer|exists:teams,id',
        ]);

        $teams = $validated['teams'] ?? [];
        unset($validated['teams']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($league->image) {
                \Storage::disk('public')->delete($league->image);
            }
            $validated['image'] = $request->file('image')->store('leagues', 'public');
        }

        $league->update($validated);

        // Update teams association
        if (isset($request->teams)) {
            // Remove all teams from this league
            Team::where('league_id', $league->id)->update(['league_id' => null]);
            // Add selected teams to this league
            if (!empty($teams)) {
                Team::whereIn('id', $teams)->update(['league_id' => $league->id]);
            }
        }

        return redirect()->route('admin.leagues.index')
            ->with('success', 'League updated successfully');
    }

    /**
     * Remove the specified league
     */
    public function destroy(League $league)
    {
        if ($league->teams()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete league with associated teams');
        }

        // Delete image if exists
        if ($league->image) {
            Storage::disk('public')->delete($league->image);
        }

        $league->delete();
        
        return redirect()->route('admin.leagues.index')
            ->with('success', 'League deleted successfully');
    }
}
