<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MatchResult;
use App\Models\MatchDataCollection;
use App\Models\PlayerPerformanceData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class DataCollectionController extends Controller
{
    protected string $mlBackendUrl;

    public function __construct()
    {
        $this->mlBackendUrl = env('ML_BACKEND_URL', 'http://localhost:5000');
    }

    public function index()
    {
        $events = Event::with(['sport', 'team1', 'team2'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.data-collection.index', compact('events'));
    }

    public function getEventDetails($eventId)
    {
        $event = Event::with(['sport', 'team1' => function($q) {
            $q->with(['members' => function($q2) {
                $q2->with('user');
            }]);
        }, 'team2' => function($q) {
            $q->with(['members' => function($q2) {
                $q2->with('user');
            }]);
        }])->findOrFail($eventId);

        // Check if result/match data already exists
        $matchResult = MatchResult::where('event_id', $eventId)->first();
        $savedMatchData = MatchDataCollection::where('event_id', $eventId)->first();
        $savedPlayers = PlayerPerformanceData::where('event_id', $eventId)
            ->orderBy('team_number')
            ->orderBy('player_id')
            ->get();

        $savedPlayersByTeam = [
            'team1' => $savedPlayers->where('team_number', 1)->map(function ($player) {
                return [
                    'player_id' => (string) $player->player_id,
                    'name' => $player->name,
                    'recent_form_score' => (float) $player->recent_form_score,
                    'career_rating' => (float) $player->career_rating,
                    'fitness_score' => (float) $player->fitness_score,
                    'consistency_score' => (float) $player->consistency_score,
                ];
            })->values()->toArray(),
            'team2' => $savedPlayers->where('team_number', 2)->map(function ($player) {
                return [
                    'player_id' => (string) $player->player_id,
                    'name' => $player->name,
                    'recent_form_score' => (float) $player->recent_form_score,
                    'career_rating' => (float) $player->career_rating,
                    'fitness_score' => (float) $player->fitness_score,
                    'consistency_score' => (float) $player->consistency_score,
                ];
            })->values()->toArray(),
        ];

        $matchDataCollected = (bool) ($matchResult || $savedMatchData || $savedPlayers->isNotEmpty());

        return response()->json([
            'success' => true,
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'sport' => $event->sport->name ?? 'Unknown',
                'team1_name' => $event->team1->name ?? 'Team 1',
                'team2_name' => $event->team2->name ?? 'Team 2',
                'team1_members' => $event->team1 ? $event->team1->members->map(function($member) {
                    return [
                        'id' => $member->id,
                        'name' => $member->full_name
                    ];
                })->toArray() : [],
                'team2_members' => $event->team2 ? $event->team2->members->map(function($member) {
                    return [
                        'id' => $member->id,
                        'name' => $member->full_name
                    ];
                })->toArray() : [],
                'match_data_collected' => $matchDataCollected,
                'saved_match_data' => $savedMatchData ? [
                    'winner_id' => (int) $savedMatchData->winner_id,
                    'event_date' => optional($savedMatchData->event_date)->format('Y-m-d'),
                    'team1_params' => [
                        'win_rate' => (float) $savedMatchData->team1_win_rate,
                        'recent_performance' => (float) $savedMatchData->team1_recent_performance,
                        'avg_player_strength' => (float) $savedMatchData->team1_avg_player_strength,
                        'consistency_score' => (float) $savedMatchData->team1_consistency_score,
                    ],
                    'team2_params' => [
                        'win_rate' => (float) $savedMatchData->team2_win_rate,
                        'recent_performance' => (float) $savedMatchData->team2_recent_performance,
                        'avg_player_strength' => (float) $savedMatchData->team2_avg_player_strength,
                        'consistency_score' => (float) $savedMatchData->team2_consistency_score,
                    ],
                ] : null,
                'saved_players' => $savedPlayersByTeam,
                'match_result' => $matchResult ? [
                    'team1_score' => $matchResult->team1_score,
                    'team2_score' => $matchResult->team2_score,
                    'winning_team' => $matchResult->winning_team,
                    'recorded_at' => $matchResult->recorded_at
                ] : null,
                'dataset_schema' => [
                    'match_team_parameters' => [
                        [
                            'key' => 'win_rate',
                            'label' => 'Win Rate (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                            'default' => 0.5,
                        ],
                        [
                            'key' => 'recent_performance',
                            'label' => 'Recent Performance (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                            'default' => 0.5,
                        ],
                        [
                            'key' => 'avg_player_strength',
                            'label' => 'Avg Player Strength (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                            'default' => 0.5,
                        ],
                        [
                            'key' => 'consistency_score',
                            'label' => 'Consistency Score (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                            'default' => 0.5,
                        ],
                    ],
                    'player_parameters' => [
                        [
                            'key' => 'recent_form_score',
                            'label' => 'Recent Form (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                        ],
                        [
                            'key' => 'career_rating',
                            'label' => 'Career Rating (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                        ],
                        [
                            'key' => 'fitness_score',
                            'label' => 'Fitness (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                        ],
                        [
                            'key' => 'consistency_score',
                            'label' => 'Consistency (0-1)',
                            'type' => 'number',
                            'step' => '0.01',
                            'min' => 0,
                            'max' => 1,
                        ],
                    ],
                ],
            ]
        ]);
    }

    public function storeMatch(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'team1_name' => 'required|string',
            'team2_name' => 'required|string',
            'winner_id' => 'required|integer|in:1,2',
            'event_date' => 'required|date',
            'sport' => 'required|string',
            'team1_params' => 'required|array',
            'team1_params.win_rate' => 'required|numeric|min:0|max:1',
            'team1_params.recent_performance' => 'required|numeric|min:0|max:1',
            'team1_params.avg_player_strength' => 'required|numeric|min:0|max:1',
            'team1_params.consistency_score' => 'required|numeric|min:0|max:1',
            'team2_params' => 'required|array',
            'team2_params.win_rate' => 'required|numeric|min:0|max:1',
            'team2_params.recent_performance' => 'required|numeric|min:0|max:1',
            'team2_params.avg_player_strength' => 'required|numeric|min:0|max:1',
            'team2_params.consistency_score' => 'required|numeric|min:0|max:1',
        ]);

        // Save match directly to Backend/data/match_data.json (same shape as existing dataset)
        $matchDataFile = base_path('Backend/data/match_data.json');
        $dataDir = dirname($matchDataFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        $matches = file_exists($matchDataFile) ? json_decode(file_get_contents($matchDataFile), true) : [];
        if (!is_array($matches)) {
            $matches = [];
        }

        $matchEntry = [
            'team1_name' => $request->team1_name,
            'team1_data' => array_merge(
                ['team_name' => $request->team1_name],
                $request->input('team1_params', [])
            ),
            'team2_name' => $request->team2_name,
            'team2_data' => array_merge(
                ['team_name' => $request->team2_name],
                $request->input('team2_params', [])
            ),
            'winner_id' => (int) $request->winner_id,
            'event_date' => $request->event_date,
            'sport' => $request->sport,
        ];

        // Upsert by (team1_name, team2_name, event_date, sport)
        $updated = false;
        foreach ($matches as $idx => $existing) {
            if (
                ($existing['team1_name'] ?? null) === $matchEntry['team1_name']
                && ($existing['team2_name'] ?? null) === $matchEntry['team2_name']
                && ($existing['event_date'] ?? null) === $matchEntry['event_date']
                && ($existing['sport'] ?? null) === $matchEntry['sport']
            ) {
                $matches[$idx] = $matchEntry;
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            $matches[] = $matchEntry;
        }

        if (file_put_contents($matchDataFile, json_encode($matches, JSON_PRETTY_PRINT)) === false) {
            return response()->json(['success' => false, 'message' => 'Failed to save match data'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Match data saved successfully']);
    }

    public function storePlayers(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'team1_players' => 'required|array|min:1',
            'team1_players.*.player_id' => 'required|string',
            'team1_players.*.name' => 'required|string',
            'team1_players.*.recent_form_score' => 'required|numeric|min:0|max:1',
            'team1_players.*.career_rating' => 'required|numeric|min:0|max:1',
            'team1_players.*.fitness_score' => 'required|numeric|min:0|max:1',
            'team1_players.*.consistency_score' => 'required|numeric|min:0|max:1',
            'team2_players' => 'required|array|min:1',
            'team2_players.*.player_id' => 'required|string',
            'team2_players.*.name' => 'required|string',
            'team2_players.*.recent_form_score' => 'required|numeric|min:0|max:1',
            'team2_players.*.career_rating' => 'required|numeric|min:0|max:1',
            'team2_players.*.fitness_score' => 'required|numeric|min:0|max:1',
            'team2_players.*.consistency_score' => 'required|numeric|min:0|max:1',
        ]);

        $playerDataFile = base_path('Backend/data/players_data.json');

        // Ensure directory exists
        $dataDir = dirname($playerDataFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        $players = file_exists($playerDataFile) ? json_decode(file_get_contents($playerDataFile), true) : [];
        if (!is_array($players)) {
            $players = [];
        }

        // Save player data in the SAME shape as existing players_data.json (id, name, scores)
        $incoming = array_merge($request->team1_players, $request->team2_players);
        foreach ($incoming as $player) {
            $players[] = [
                'id' => (int) ($player['player_id'] ?? 0),
                'name' => (string) ($player['name'] ?? ''),
                'recent_form_score' => (float) ($player['recent_form_score'] ?? 0),
                'career_rating' => (float) ($player['career_rating'] ?? 0),
                'fitness_score' => (float) ($player['fitness_score'] ?? 0),
                'consistency_score' => (float) ($player['consistency_score'] ?? 0),
            ];
        }

        // Save to files
        if (file_put_contents($playerDataFile, json_encode($players, JSON_PRETTY_PRINT)) === false) {
            return response()->json(['success' => false, 'message' => 'Failed to save player data'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Data saved successfully']);
    }

    public function storeAll(Request $request)
    {
        // Validate match params (only dataset keys)
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'team1_name' => 'required|string',
            'team2_name' => 'required|string',
            'winner_id' => 'required|integer|in:1,2',
            'event_date' => 'required|date',
            'sport' => 'required|string',
            'team1_params' => 'required|array',
            'team1_params.win_rate' => 'required|numeric|min:0|max:1',
            'team1_params.recent_performance' => 'required|numeric|min:0|max:1',
            'team1_params.avg_player_strength' => 'required|numeric|min:0|max:1',
            'team1_params.consistency_score' => 'required|numeric|min:0|max:1',
            'team2_params' => 'required|array',
            'team2_params.win_rate' => 'required|numeric|min:0|max:1',
            'team2_params.recent_performance' => 'required|numeric|min:0|max:1',
            'team2_params.avg_player_strength' => 'required|numeric|min:0|max:1',
            'team2_params.consistency_score' => 'required|numeric|min:0|max:1',

            // Players
            'team1_players' => 'required|array|min:1',
            'team1_players.*.player_id' => 'required',
            'team1_players.*.name' => 'required|string',
            'team1_players.*.recent_form_score' => 'required|numeric|min:0|max:1',
            'team1_players.*.career_rating' => 'required|numeric|min:0|max:1',
            'team1_players.*.fitness_score' => 'required|numeric|min:0|max:1',
            'team1_players.*.consistency_score' => 'required|numeric|min:0|max:1',
            'team2_players' => 'required|array|min:1',
            'team2_players.*.player_id' => 'required',
            'team2_players.*.name' => 'required|string',
            'team2_players.*.recent_form_score' => 'required|numeric|min:0|max:1',
            'team2_players.*.career_rating' => 'required|numeric|min:0|max:1',
            'team2_players.*.fitness_score' => 'required|numeric|min:0|max:1',
            'team2_players.*.consistency_score' => 'required|numeric|min:0|max:1',
        ]);

        // Save match (same as storeMatch)
        $matchDataFile = base_path('Backend/data/match_data.json');
        $dataDir = dirname($matchDataFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        $matches = file_exists($matchDataFile) ? json_decode(file_get_contents($matchDataFile), true) : [];
        if (!is_array($matches)) {
            $matches = [];
        }

        $matchEntry = [
            'team1_name' => $request->team1_name,
            'team1_data' => array_merge(
                ['team_name' => $request->team1_name],
                $request->input('team1_params', [])
            ),
            'team2_name' => $request->team2_name,
            'team2_data' => array_merge(
                ['team_name' => $request->team2_name],
                $request->input('team2_params', [])
            ),
            'winner_id' => (int) $request->winner_id,
            'event_date' => $request->event_date,
            'sport' => $request->sport,
        ];

        $updated = false;
        foreach ($matches as $idx => $existing) {
            if (
                ($existing['team1_name'] ?? null) === $matchEntry['team1_name']
                && ($existing['team2_name'] ?? null) === $matchEntry['team2_name']
                && ($existing['event_date'] ?? null) === $matchEntry['event_date']
                && ($existing['sport'] ?? null) === $matchEntry['sport']
            ) {
                $matches[$idx] = $matchEntry;
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            $matches[] = $matchEntry;
        }

        if (file_put_contents($matchDataFile, json_encode($matches, JSON_PRETTY_PRINT)) === false) {
            return response()->json(['success' => false, 'message' => 'Failed to save match data'], 500);
        }

        // Save players (same shape as players_data.json)
        $playerDataFile = base_path('Backend/data/players_data.json');
        $players = file_exists($playerDataFile) ? json_decode(file_get_contents($playerDataFile), true) : [];
        if (!is_array($players)) {
            $players = [];
        }

        $incoming = array_merge($request->team1_players, $request->team2_players);
        foreach ($incoming as $player) {
            $players[] = [
                'id' => (int) ($player['player_id'] ?? 0),
                'name' => (string) ($player['name'] ?? ''),
                'recent_form_score' => (float) ($player['recent_form_score'] ?? 0),
                'career_rating' => (float) ($player['career_rating'] ?? 0),
                'fitness_score' => (float) ($player['fitness_score'] ?? 0),
                'consistency_score' => (float) ($player['consistency_score'] ?? 0),
            ];
        }

        if (file_put_contents($playerDataFile, json_encode($players, JSON_PRETTY_PRINT)) === false) {
            return response()->json(['success' => false, 'message' => 'Failed to save player data'], 500);
        }

        // Also save to database
        DB::beginTransaction();
        try {
            // Save match data collection
            MatchDataCollection::updateOrCreate(
                [
                    'event_id' => $request->event_id,
                    'team1_name' => $request->team1_name,
                    'team2_name' => $request->team2_name,
                    'event_date' => $request->event_date,
                ],
                [
                    'winner_id' => $request->winner_id,
                    'sport' => $request->sport,
                    'team1_win_rate' => $request->input('team1_params.win_rate'),
                    'team1_recent_performance' => $request->input('team1_params.recent_performance'),
                    'team1_avg_player_strength' => $request->input('team1_params.avg_player_strength'),
                    'team1_consistency_score' => $request->input('team1_params.consistency_score'),
                    'team2_win_rate' => $request->input('team2_params.win_rate'),
                    'team2_recent_performance' => $request->input('team2_params.recent_performance'),
                    'team2_avg_player_strength' => $request->input('team2_params.avg_player_strength'),
                    'team2_consistency_score' => $request->input('team2_params.consistency_score'),
                ]
            );

            // Delete existing player data for this event and re-insert
            PlayerPerformanceData::where('event_id', $request->event_id)->delete();

            // Save team 1 players
            $team1Players = $request->input('team1_players', []);
            foreach ($team1Players as $player) {
                PlayerPerformanceData::create([
                    'event_id' => $request->event_id,
                    'player_id' => $player['player_id'],
                    'name' => $player['name'],
                    'team_number' => 1,
                    'recent_form_score' => $player['recent_form_score'],
                    'career_rating' => $player['career_rating'],
                    'fitness_score' => $player['fitness_score'],
                    'consistency_score' => $player['consistency_score'],
                ]);
            }

            // Save team 2 players
            $team2Players = $request->input('team2_players', []);
            foreach ($team2Players as $player) {
                PlayerPerformanceData::create([
                    'event_id' => $request->event_id,
                    'player_id' => $player['player_id'],
                    'name' => $player['name'],
                    'team_number' => 2,
                    'recent_form_score' => $player['recent_form_score'],
                    'career_rating' => $player['career_rating'],
                    'fitness_score' => $player['fitness_score'],
                    'consistency_score' => $player['consistency_score'],
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to save to database: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'message' => 'Match + Players data saved successfully.']);
    }

    public function getBestPlayers($eventId)
    {
        $eventPlayers = PlayerPerformanceData::query()
            ->where('event_id', $eventId)
            ->orderBy('team_number')
            ->orderBy('player_id')
            ->get([
                'id',
                'event_id',
                'student_id',
                'player_id',
                'name',
                'team_number',
                'recent_form_score',
                'career_rating',
                'fitness_score',
                'consistency_score',
            ])
            ->map(function ($player) {
                return [
                    'id' => $player->id,
                    'event_id' => $player->event_id,
                    'student_id' => $player->student_id,
                    'player_id' => (string) $player->player_id,
                    'name' => (string) $player->name,
                    'team_number' => $player->team_number,
                    'recent_form_score' => (float) $player->recent_form_score,
                    'career_rating' => (float) $player->career_rating,
                    'fitness_score' => (float) $player->fitness_score,
                    'consistency_score' => (float) $player->consistency_score,
                ];
            })
            ->all();

        if (empty($eventPlayers)) {
            return response()->json(['success' => true, 'players' => []]);
        }

        // Normalize payload to the ML API schema.
        $apiPlayers = array_map(function ($player) {
            return [
                'player_id' => (string) ($player['player_id'] ?? $player['id'] ?? ''),
                'name' => (string) ($player['name'] ?? ''),
                'recent_form_score' => (float) ($player['recent_form_score'] ?? 0),
                'career_rating' => (float) ($player['career_rating'] ?? 0),
                'fitness_score' => (float) ($player['fitness_score'] ?? 0),
                'consistency_score' => (float) ($player['consistency_score'] ?? 0),
            ];
        }, $eventPlayers);

        try {
            // Ensure performance model is available before ranking.
            Http::timeout(30)->post($this->mlBackendUrl . '/train-performance-model');

            $rankResponse = Http::timeout(30)->post($this->mlBackendUrl . '/rank-players', $apiPlayers);
            if ($rankResponse->successful()) {
                $ranked = $rankResponse->json()['ranked_players'] ?? [];
                return response()->json([
                    'success' => true,
                    'players' => array_slice($ranked, 0, 5),
                ]);
            }
        } catch (\Exception $e) {
            // Fall back to local score only if ML backend is unavailable.
        }

        $playersWithRating = array_map(function ($player) {
            $overall = (
                ($player['recent_form_score'] ?? 0) * 0.35 +
                ($player['career_rating'] ?? 0) * 0.25 +
                ($player['fitness_score'] ?? 0) * 0.20 +
                ($player['consistency_score'] ?? 0) * 0.20
            );
            $player['overall_rating'] = round($overall, 2);
            $player['player_id'] = $player['id'] ?? ($player['player_id'] ?? null);
            return $player;
        }, $eventPlayers);

        usort($playersWithRating, function ($a, $b) {
            return $b['overall_rating'] <=> $a['overall_rating'];
        });

        return response()->json([
            'success' => true,
            'players' => array_slice($playersWithRating, 0, 5),
        ]);
    }

    public function download($type)
    {
        $filePath = '';
        $fileName = '';

        if ($type === 'match') {
            $filePath = base_path('Backend/data/match_data.json');
            $fileName = 'match_data.json';
        } elseif ($type === 'players') {
            $filePath = base_path('Backend/data/players_data.json');
            $fileName = 'players_data.json';
        } else {
            abort(404);
        }

        if (!file_exists($filePath)) {
            // Create empty file if it doesn't exist
            $dataDir = dirname($filePath);
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            file_put_contents($filePath, '[]');
        }

        return Response::download($filePath, $fileName, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Download match data from database as JSON
     */
    public function downloadFromDb($type)
    {
        if ($type === 'match') {
            $data = MatchDataCollection::with('event')->get()->map(function ($match) {
                return [
                    'id' => $match->id,
                    'event_id' => $match->event_id,
                    'event_title' => $match->event->title ?? 'N/A',
                    'team1_name' => $match->team1_name,
                    'team2_name' => $match->team2_name,
                    'winner_id' => $match->winner_id,
                    'event_date' => $match->event_date,
                    'sport' => $match->sport,
                    'team1_data' => [
                        'team_name' => $match->team1_name,
                        'win_rate' => $match->team1_win_rate,
                        'recent_performance' => $match->team1_recent_performance,
                        'avg_player_strength' => $match->team1_avg_player_strength,
                        'consistency_score' => $match->team1_consistency_score,
                    ],
                    'team2_data' => [
                        'team_name' => $match->team2_name,
                        'win_rate' => $match->team2_win_rate,
                        'recent_performance' => $match->team2_recent_performance,
                        'avg_player_strength' => $match->team2_avg_player_strength,
                        'consistency_score' => $match->team2_consistency_score,
                    ],
                    'created_at' => $match->created_at,
                ];
            })->toArray();

            $fileName = 'match_data_from_db_' . now()->format('Y-m-d_H-i-s') . '.json';
        } elseif ($type === 'players') {
            $data = PlayerPerformanceData::with(['event', 'student'])->get()->map(function ($player) {
                return [
                    'id' => $player->id,
                    'event_id' => $player->event_id,
                    'event_title' => $player->event->title ?? 'N/A',
                    'player_id' => $player->player_id,
                    'name' => $player->name,
                    'student_id' => $player->student_id,
                    'team_number' => $player->team_number,
                    'recent_form_score' => $player->recent_form_score,
                    'career_rating' => $player->career_rating,
                    'fitness_score' => $player->fitness_score,
                    'consistency_score' => $player->consistency_score,
                    'created_at' => $player->created_at,
                ];
            })->toArray();

            $fileName = 'players_data_from_db_' . now()->format('Y-m-d_H-i-s') . '.json';
        } else {
            abort(404);
        }

        return response()->json($data)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    /**
     * Export all collected data as a comprehensive JSON file
     */
    public function exportAllData()
    {
        $exportData = [
            'export_date' => now()->toIso8601String(),
            'match_data' => MatchDataCollection::with('event')->get()->map(function ($match) {
                return [
                    'id' => $match->id,
                    'event_id' => $match->event_id,
                    'event_title' => $match->event->title ?? 'N/A',
                    'team1_name' => $match->team1_name,
                    'team2_name' => $match->team2_name,
                    'winner_id' => $match->winner_id,
                    'event_date' => $match->event_date,
                    'sport' => $match->sport,
                    'team1_data' => [
                        'team_name' => $match->team1_name,
                        'win_rate' => $match->team1_win_rate,
                        'recent_performance' => $match->team1_recent_performance,
                        'avg_player_strength' => $match->team1_avg_player_strength,
                        'consistency_score' => $match->team1_consistency_score,
                    ],
                    'team2_data' => [
                        'team_name' => $match->team2_name,
                        'win_rate' => $match->team2_win_rate,
                        'recent_performance' => $match->team2_recent_performance,
                        'avg_player_strength' => $match->team2_avg_player_strength,
                        'consistency_score' => $match->team2_consistency_score,
                    ],
                ];
            })->toArray(),
            'player_data' => PlayerPerformanceData::with(['event', 'student'])->get()->map(function ($player) {
                return [
                    'id' => $player->id,
                    'event_id' => $player->event_id,
                    'event_title' => $player->event->title ?? 'N/A',
                    'player_id' => $player->player_id,
                    'name' => $player->name,
                    'student_id' => $player->student_id,
                    'team_number' => $player->team_number,
                    'recent_form_score' => $player->recent_form_score,
                    'career_rating' => $player->career_rating,
                    'fitness_score' => $player->fitness_score,
                    'consistency_score' => $player->consistency_score,
                ];
            })->toArray(),
            'summary' => [
                'total_matches' => MatchDataCollection::count(),
                'total_players' => PlayerPerformanceData::count(),
                'total_events' => MatchDataCollection::distinct('event_id')->count(),
            ],
        ];

        $fileName = 'all_data_export_' . now()->format('Y-m-d_H-i-s') . '.json';

        return response()->json($exportData)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}