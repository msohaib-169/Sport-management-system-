<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\League;
use Illuminate\Http\Request;

class LeagueController extends Controller
{
    /**
     * Display a listing of leagues for students
     */
    public function index(Request $request)
    {
        $leagues = League::with('sport')
            ->withCount('teams')
            ->where('status', 'active')
            ->when($request->search, fn($query, $search) => 
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            )
            ->when($request->sport_id, fn($query, $sportId) =>
                $query->where('sport_id', $sportId)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $sports = \App\Models\Sport::all();

        return view('student.leagues.index', compact('leagues', 'sports'));
    }

    /**
     * Display the specified league with teams
     */
    public function show(League $league)
    {
        // Only show active leagues to students
        if ($league->status !== 'active') {
            abort(403, 'This league is not available.');
        }

        $league->load(['sport', 'teams' => function($query) {
            $query->with('sport', 'captain')
                ->where('status', 'approved')
                ->orderBy('name');
        }]);
        
        return view('student.leagues.show', compact('league'));
    }
}
