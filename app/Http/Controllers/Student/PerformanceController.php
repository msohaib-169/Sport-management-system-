<?php

namespace App\Http\Controllers\Student;

use App\Models\Student;
use App\Models\Team;
use App\Models\Sport;
use App\Models\Event;
use App\Models\MatchResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PerformanceController extends StudentController
{
    protected $backendUrl;
    protected $backendCandidates = [];

    public function __construct()
    {
        parent::__construct();
        $this->backendUrl = rtrim(env('ML_BACKEND_URL', 'http://localhost:5000'), '/');
        $this->backendCandidates = array_values(array_unique([
            $this->backendUrl,
            'http://localhost:5001',
            'http://127.0.0.1:5001',
            'http://localhost:5000',
            'http://127.0.0.1:5000',
        ]));
    }

    /**
     * Display the student's own performance index.
     * Students can only view their own performance data.
     */
    public function index()
    {
        $student = $this->student();
        
        // Load student relationships
        $student->load([
            'user',
            'department',
            'teams.sport',
            'teams.members.user',
            'captainedTeams',
            'viceCaptainedTeams',
            'sportPreferences',
            'eventRegistrations.team',
            'eventRegistrations.event.sport',
            'eventRegistrations.event.schedule',
            'sportRegistrations.sport',
            'teamMemberships'
        ]);

        // Ensure fresh data by re-querying the database
        $student = Student::with([
            'user',
            'department',
            'teams.sport',
            'teams.members.user',
            'captainedTeams',
            'viceCaptainedTeams',
            'sportPreferences',
            'eventRegistrations.team',
            'eventRegistrations.event.sport',
            'eventRegistrations.event.schedule',
            'sportRegistrations.sport',
            'teamMemberships'
        ])->findOrFail($student->id);

        // Add cache-busting headers
        header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Student-ID: ' . $student->id);

        $studentData = $this->formatStudentData($student);
        
        // Ensure student ID validation
        if (!isset($studentData['id']) || $studentData['id'] !== $student->id) {
            $studentData['id'] = $student->id;
        }

        Log::info('Student performance page accessed', [
            'student_id' => $studentData['id'],
            'student_name' => $studentData['name'] ?? 'Unknown',
            'timestamp' => now()->toDateTimeString()
        ]);

        $performance = $this->getPerformanceFromAPI($studentData);
        if (!empty($performance['error'])) {
            $performance = $this->buildLocalPerformanceFromStudentData($studentData);
        }
        
        $datasetFeatures = $this->buildDatasetFeaturesFromPerformance($performance);

        // Get team details
        $teamDetails = $this->getTeamDetails($student);

        // Get event participation details
        $eventDetails = $this->getEventDetails($student);

        // Get match statistics
        $matchStats = $this->getMatchStatistics($student);
        $identity = $this->resolveStudentIdentity($student);

        // Calculate performance index
        $performanceIndex = $this->calculateStudentPerformanceIndex($student);

        // Prepare data
        $data = compact(
            'student',
            'identity',
            'performance',
            'datasetFeatures',
            'teamDetails',
            'eventDetails',
            'matchStats',
            'performanceIndex'
        );

        // Add validation header with student ID
        $data['_student_id_validation'] = $student->id;

        return view('student.performance.index', $data);
    }

    /**
     * Format student data for ML API.
     */
    protected function formatStudentData($student)
    {
        // Validation
        if (!$student instanceof Student) {
            throw new \InvalidArgumentException('formatStudentData expects Student model instance');
        }

        $studentId = $student->id;
        
        if (empty($studentId)) {
            throw new \InvalidArgumentException('Student ID cannot be empty');
        }

        $matchResults = $this->getStudentMatchResults($student);

        $formattedData = [
            'id' => (int) $studentId,
            'name' => $student->user->name ?? 'N/A',
            'email' => $student->user->email ?? 'N/A',
            'department' => $student->department?->name ?? 'Unknown',
            'teams' => collect($student->teams)->map(function ($team) use ($student, $studentId) {
                if (is_array($team)) {
                    return [
                        'id' => $team['id'] ?? null,
                        'name' => $team['name'] ?? 'Unknown',
                        'sport' => $team['sport']['name'] ?? 'Unknown',
                        'member_count' => isset($team['members']) ? count($team['members']) : 0,
                        'is_captain' => ($team['captain_id'] ?? null) === $studentId,
                        'created_at' => $team['created_at'] ?? null,
                        'performance_rating' => min(100, (isset($team['members']) ? count($team['members']) : 0) * 8)
                    ];
                }

                $memberCount = $team->relationLoaded('members') ? $team->members->count() : $team->members()->count();
                return [
                    'id' => $team->id,
                    'name' => $team->name,
                    'sport' => $team->sport?->name ?? 'Unknown',
                    'member_count' => $memberCount,
                    'is_captain' => $team->captain_id === $studentId,
                    'created_at' => $team->created_at,
                    'performance_rating' => min(100, $memberCount * 8)
                ];
            })->toArray(),
            'match_results' => $matchResults,
            'sports' => collect($student->sportRegistrations)->map(function ($registration) {
                $sport = $registration->sport;
                return [
                    'id' => $sport->id ?? null,
                    'name' => $sport->name ?? 'Unknown',
                    'level' => $registration->sport_type ? ucfirst($registration->sport_type) : 'Registered',
                    'registered_date' => $registration->created_at,
                    'achievements' => [
                        'status' => $registration->status ?? 'pending',
                    ]
                ];
            })->toArray(),
            'events' => collect($student->eventRegistrations)->map(function ($registration) {
                $event = $registration->event;
                return [
                    'id' => $event->id ?? null,
                    'name' => $event->title ?? 'Unknown',
                    'type' => $event?->sport?->name ?? ($event->status ?? 'General'),
                    'status' => strtolower((string) ($registration->status ?? 'pending')),
                    'date' => optional($event?->schedule?->scheduled_date)->toDateString()
                        ?? optional($event?->created_at)->toDateString(),
                    'registered_date' => $registration->created_at,
                    'performance' => ucfirst((string) ($registration->status ?? 'pending'))
                ];
            })->toArray(),
            'registrations' => collect($student->sportRegistrations)->map(function ($reg) {
                return [
                    'sport_name' => $reg->sport?->name ?? 'Unknown',
                    'status' => strtolower((string) ($reg->status ?? 'pending')),
                    'created_at' => $reg->created_at
                ];
            })->toArray()
        ];

        Log::debug('Student data formatted successfully', [
            'student_id' => $studentId,
            'teams_count' => count($formattedData['teams']),
            'matches_count' => count($formattedData['match_results']),
            'events_count' => count($formattedData['events']),
            'sports_count' => count($formattedData['sports']),
        ]);

        return $formattedData;
    }

    /**
     * Call Backend API to get student performance.
     */
    protected function getPerformanceFromAPI($studentData)
    {
        $studentId = $studentData['id'] ?? null;
        
        if (empty($studentId)) {
            Log::error('Student ID missing when calling getPerformanceFromAPI');
            return [
                'error' => true,
                'message' => 'Student ID is required for performance calculation'
            ];
        }

        $normalizedPayload = $this->normalizeStudentPayload($studentData);

        Log::info('Sending performance data to API', [
            'student_id' => $studentId,
            'student_name' => $normalizedPayload['name'] ?? 'Unknown',
        ]);

        foreach ($this->backendCandidates as $baseUrl) {
            try {
                $response = Http::acceptJson()
                    ->asJson()
                    ->timeout(10)
                    ->withHeaders([
                        'X-Student-ID' => (string) $studentId,
                        'X-Request-Timestamp' => now()->toDateTimeString(),
                    ])
                    ->post(rtrim($baseUrl, '/') . "/student-performance", $normalizedPayload);

                if ($response->successful()) {
                    $responseData = $response->json();
                    
                    if (isset($responseData['student_id']) && $responseData['student_id'] != $studentId) {
                        Log::warning('API returned data for different student', [
                            'requested_student_id' => $studentId,
                            'returned_student_id' => $responseData['student_id'] ?? null
                        ]);
                    }
                    
                    Log::info('Performance data received from API', [
                        'student_id' => $studentId,
                        'total_score' => $responseData['total_score'] ?? 'N/A'
                    ]);
                    
                    return $responseData;
                }
            } catch (\Exception $e) {
                Log::warning('Student performance API request failed', [
                    'base_url' => $baseUrl,
                    'error' => $e->getMessage(),
                    'student_id' => $studentId
                ]);
            }
        }

        Log::error('All backend API calls failed for student performance', [
            'student_id' => $studentId
        ]);

        return [
            'error' => true,
            'message' => 'Failed to fetch performance data from ML backend'
        ];
    }

    /**
     * Get team details for a student.
     */
    private function getTeamDetails($student)
    {
        $teams = [];
        foreach (collect($student->teams) as $team) {
            $membersCount = is_array($team) ? (isset($team['members']) ? count($team['members']) : 0) : $team->members->count();
            $sport = is_array($team) ? ($team['sport'] ?? null) : $team->sport;

            $teams[] = [
                'team' => $team,
                'sport' => $sport,
                'members_count' => $membersCount,
                'is_captain' => collect($student->captainedTeams)->contains(function ($captainedTeam) use ($team) {
                    return is_array($team) ? ($captainedTeam['id'] ?? null) === ($team['id'] ?? null) : $captainedTeam->id === $team->id;
                }),
                'is_vice_captain' => collect($student->viceCaptainedTeams)->contains(function ($viceTeam) use ($team) {
                    return is_array($team) ? ($viceTeam['id'] ?? null) === ($team['id'] ?? null) : $viceTeam->id === $team->id;
                }),
            ];
        }
        return $teams;
    }

    /**
     * Get event participation details for a student.
     */
    private function getEventDetails($student)
    {
        return collect($student->eventRegistrations)
            ->map(function ($registration) {
                $event = $registration->event;
                $scheduledDate = optional($event?->schedule?->scheduled_date);

                return [
                    'event' => $event,
                    'team' => $registration->team,
                    'sport' => $event?->sport,
                    'registration_status' => $registration->status,
                    'registration_date' => $registration->created_at,
                    'scheduled_date' => $scheduledDate,
                ];
            })
            ->toArray();
    }

    /**
     * Get match statistics for a student's teams.
     */
    private function getMatchStatistics($student)
    {
        $matches = $this->getStudentMatchResults($student);
        $wins = collect($matches)->where('result', 'win')->count();
        $losses = collect($matches)->where('result', 'loss')->count();
        $draws = collect($matches)->where('result', 'draw')->count();

        return [
            'total_matches' => count($matches),
            'wins' => $wins,
            'losses' => $losses,
            'draws' => $draws,
            'matches' => $matches,
        ];
    }

    private function getStudentMatchResults($student): array
    {
        $teamIds = collect($student->teams)->pluck('id')->filter()->values()->all();

        if (empty($teamIds)) {
            return [];
        }

        $results = MatchResult::with(['event.team1', 'event.team2', 'schedule'])
            ->whereHas('event', function ($query) use ($teamIds) {
                $query->whereIn('team1_id', $teamIds)
                    ->orWhereIn('team2_id', $teamIds);
            })
            ->orderByDesc('recorded_at')
            ->get();

        return $results->map(function ($result) use ($teamIds) {
            $event = $result->event;
            $team1Id = $event?->team1_id;
            $team2Id = $event?->team2_id;
            $studentSide = in_array($team1Id, $teamIds, true) ? 1 : (in_array($team2Id, $teamIds, true) ? 2 : null);

            $outcome = 'draw';
            if ((int) $result->winning_team === 1 || (int) $result->winning_team === 2) {
                $outcome = ((int) $result->winning_team === $studentSide) ? 'win' : 'loss';
            }

            $ownScore = $studentSide === 1 ? (int) ($result->team1_score ?? 0) : (int) ($result->team2_score ?? 0);
            $oppScore = $studentSide === 1 ? (int) ($result->team2_score ?? 0) : (int) ($result->team1_score ?? 0);
            $scoreDelta = $ownScore - $oppScore;
            $performanceScore = max(0, min(100, 50 + ($scoreDelta * 10)));

            return [
                'id' => $result->id,
                'opponent' => $studentSide === 1
                    ? ($event?->team2?->name ?? 'Opponent')
                    : ($event?->team1?->name ?? 'Opponent'),
                'team' => $studentSide === 1
                    ? ($event?->team1?->name ?? 'Team')
                    : ($event?->team2?->name ?? 'Team'),
                'sport' => $event?->sport?->name ?? 'N/A',
                'result' => $outcome,
                'score' => $ownScore . '-' . $oppScore,
                'date' => optional($result->schedule?->scheduled_date)->toDateString()
                    ?? optional($result->recorded_at)->toDateString()
                    ?? now()->toDateString(),
                'performance_score' => $performanceScore,
            ];
        })->values()->all();
    }

    private function normalizeStudentPayload(array $studentData): array
    {
        $studentId = $studentData['id'] ?? null;
        
        if (empty($studentId)) {
            Log::error('Student ID is missing in normalizeStudentPayload');
            throw new \InvalidArgumentException('Student ID is required and cannot be empty');
        }

        $normalized = [
            'id' => (string) $studentId,
            'name' => (string) ($studentData['name'] ?? 'N/A'),
            'email' => (string) ($studentData['email'] ?? 'N/A'),
            'department' => (string) ($studentData['department'] ?? 'Unknown'),
            'teams' => is_array($studentData['teams'] ?? null) ? $studentData['teams'] : [],
            'match_results' => is_array($studentData['match_results'] ?? null) ? $studentData['match_results'] : [],
            'sports' => is_array($studentData['sports'] ?? null) ? $studentData['sports'] : [],
            'events' => is_array($studentData['events'] ?? null) ? $studentData['events'] : [],
            'registrations' => is_array($studentData['registrations'] ?? null) ? $studentData['registrations'] : [],
        ];

        $encoded = json_encode($normalized);
        if ($encoded === false) {
            Log::warning('JSON encoding failed in normalizeStudentPayload', [
                'student_id' => $studentId,
                'error' => json_last_error_msg()
            ]);
            return $normalized;
        }

        $decoded = json_decode($encoded, true);
        if (!is_array($decoded)) {
            Log::warning('JSON decoding failed in normalizeStudentPayload', [
                'student_id' => $studentId
            ]);
            return $normalized;
        }
        
        if (($decoded['id'] ?? null) !== (string) $studentId) {
            Log::error('Student ID was not preserved during JSON normalization', [
                'original_id' => $studentId,
                'decoded_id' => $decoded['id'] ?? null
            ]);
            $decoded['id'] = (string) $studentId;
        }

        return $decoded;
    }

    private function resolveStudentIdentity(Student $student): array
    {
        $row = DB::table('students')
            ->leftJoin('users', 'users.id', '=', 'students.user_id')
            ->where('students.id', $student->id)
            ->select('students.id', 'students.registration_number', 'students.user_id', 'users.name', 'users.email')
            ->first();

        $dbName = trim((string) ($row->name ?? ''));
        $name = ($dbName !== '' && strtoupper($dbName) !== 'N/A')
            ? $dbName
            : ('Student ' . $student->id);

        $dbReg = trim((string) ($row->registration_number ?? ''));
        $registrationNumber = $dbReg !== '' ? $dbReg : 'Not Assigned';

        $dbEmail = trim((string) ($row->email ?? ''));
        $email = $dbEmail !== '' ? $dbEmail : 'N/A';

        return [
            'name' => $name,
            'registration_number' => $registrationNumber,
            'email' => $email,
        ];
    }

    private function buildDatasetFeaturesFromPerformance(array $performance): array
    {
        $recentForm = (float) ($performance['matches']['avg_performance_score'] ?? 0);
        $careerRating = (float) ($performance['teams']['avg_team_rating'] ?? 0);
        $fitnessScore = (float) min(100, (($performance['sports']['total_sports'] ?? 0) * 20));
        $consistencyScore = (float) ($performance['consistency_score'] ?? 0);

        return [
            'recent_form_score' => round($recentForm, 2),
            'career_rating' => round($careerRating, 2),
            'fitness_score' => round($fitnessScore, 2),
            'consistency_score' => round($consistencyScore, 2),
        ];
    }

    private function buildLocalPerformanceFromStudentData(array $studentData): array
    {
        $teams = $studentData['teams'] ?? [];
        $events = $studentData['events'] ?? [];
        $sports = $studentData['sports'] ?? [];
        $registrations = $studentData['registrations'] ?? [];
        $matches = $studentData['match_results'] ?? [];

        $teamsCount = count($teams);
        $eventsCount = count($events);
        $sportsCount = count($sports);
        $matchesCount = count($matches);

        $wins = collect($matches)->where('result', 'win')->count();
        $losses = collect($matches)->where('result', 'loss')->count();
        $winRate = $matchesCount > 0 ? ($wins / $matchesCount) * 100 : 0;
        $avgPerformance = $matchesCount > 0 ? collect($matches)->avg('performance_score') : 0;
        $avgTeamRating = $teamsCount > 0 ? collect($teams)->avg('performance_rating') : 0;
        $eventsAttended = collect($events)->where('status', 'attended')->count();
        $eventRate = $eventsCount > 0 ? ($eventsAttended / $eventsCount) * 100 : 0;

        $totalScore = min(100, max(0,
            ($avgTeamRating * 0.2) +
            ($winRate * 0.3) +
            ($avgPerformance * 0.3) +
            ($eventRate * 0.2) +
            (min(100, ($teamsCount + $sportsCount) * 10) * 0.3)
        ));

        $engagementTotal = $teamsCount + $sportsCount + $eventsCount;
        $engagementLevel = $engagementTotal >= 10 ? 'Ultra High'
            : ($engagementTotal >= 7 ? 'Very High'
            : ($engagementTotal >= 4 ? 'High'
            : ($engagementTotal >= 2 ? 'Moderate'
            : ($engagementTotal >= 1 ? 'Low' : 'Minimal'))));

        return [
            'warning' => 'Live DB fallback is active because ML backend is unavailable.',
            'total_score' => round($totalScore, 2),
            'performance_rating' => $totalScore >= 90 ? 'Excellent'
                : ($totalScore >= 75 ? 'Very Good'
                : ($totalScore >= 60 ? 'Good'
                : ($totalScore >= 45 ? 'Average'
                : ($totalScore >= 30 ? 'Below Average' : 'Needs Improvement')))),
            'consistency_score' => 0,
            'engagement_level' => $engagementLevel,
            'teams' => [
                'total_teams' => $teamsCount,
                'teams_list' => array_map(function ($team) {
                    return [
                        'team_name' => $team['name'] ?? 'Unknown',
                        'sport' => $team['sport'] ?? 'Unknown',
                        'members_count' => $team['member_count'] ?? 0,
                        'is_captain' => $team['is_captain'] ?? false,
                    ];
                }, $teams),
                'avg_team_rating' => round($avgTeamRating, 2),
                'captain_status' => array_values(array_map(
                    fn($t) => $t['name'] ?? null,
                    array_filter($teams, fn($t) => !empty($t['is_captain']))
                )),
            ],
            'matches' => [
                'total_matches' => $matchesCount,
                'matches_won' => $wins,
                'matches_lost' => $losses,
                'win_rate' => round($winRate, 2),
                'avg_performance_score' => round((float) $avgPerformance, 2),
                'recent_matches' => array_slice($matches, -5),
            ],
            'sports' => [
                'total_sports' => $sportsCount,
                'sports_list' => array_map(function ($sport) {
                    return ['sport_name' => $sport['name'] ?? 'Unknown'];
                }, $sports),
                'primary_sport' => $sports[0]['name'] ?? 'N/A',
                'sport_diversity' => $sportsCount,
            ],
            'events' => [
                'total_events' => $eventsCount,
                'events_attended' => $eventsAttended,
                'events_list' => $events,
                'event_participation_rate' => round($eventRate, 2),
            ],
            'registrations' => [
                'total_registrations' => count($registrations),
                'active_registrations' => collect($registrations)->where('status', 'active')->count(),
                'registration_status' => $registrations,
            ],
            'achievements' => ['badges' => [], 'awards' => [], 'milestones' => []],
        ];
    }

    private function calculateStudentPerformanceIndex($student): float
    {
        $teamsCount = (int) ($student->teams_count ?? $student->teams()->count());
        $eventsCount = (int) ($student->event_registrations_count ?? $student->eventRegistrations()->count());
        $sportsCount = (int) ($student->sport_registrations_count ?? $student->sportRegistrations()->count());
        $captainCount = (int) ($student->captained_teams_count ?? $student->captainedTeams()->count());
        $viceCaptainCount = (int) ($student->vice_captained_teams_count ?? $student->viceCaptainedTeams()->count());

        return round(
            ($teamsCount * 10) +
            ($eventsCount * 8) +
            ($sportsCount * 5) +
            ($captainCount * 20) +
            ($viceCaptainCount * 12),
            2
        );
    }
}
