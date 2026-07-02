<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Team;
use App\Models\Sport;
use App\Models\Event;
use App\Models\MatchResult;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{
    protected $backendUrl;
    protected $backendCandidates = [];

    public function __construct()
    {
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
     * Display the performance build model (GPT-5) dashboard.
     */
    public function index(Request $request)
    {
        // Get all students with their related data
        $query = Student::query()
            ->with([
                'user',
                'department',
                'teams',
                'sportPreferences',
                'eventRegistrations.event',
                'sportRegistrations.sport'
            ])
            ->withCount([
                'teams',
                'eventRegistrations',
                'sportRegistrations',
                'captainedTeams',
                'viceCaptainedTeams',
            ]);

        // Filter by search query if provided
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            })->orWhere('registration_number', 'like', "%$search%");
        }

        // Filter by department if provided
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }

        $bestPlayers = (clone $query)
            ->get()
            ->map(function ($student) {
                $student->performance_index = $this->calculateStudentPerformanceIndex($student);
                return $student;
            })
            ->sortByDesc('performance_index')
            ->take(5)
            ->values();

        $students = $query->paginate(15);
        $students->getCollection()->transform(function ($student) {
            $student->performance_index = $this->calculateStudentPerformanceIndex($student);
            $student->resolved_events_count = $this->resolveStudentEventsCount($student);
            return $student;
        });
        
        // Get statistics
        $stats = [
            'total_students' => Student::count(),
            'total_teams' => Team::count(),
            'total_sports' => Sport::count(),
            'total_events' => Event::count(),
        ];

        // Get departments for filter
        $departments = \App\Models\Department::all();

        return view('admin.performance.index', compact('students', 'stats', 'departments', 'bestPlayers'));
    }

    /**
     * Calculate a lightweight performance index for listing and suggestions.
     */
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

    /**
     * Resolve event count for listing (direct registrations + team-linked events).
     */
    private function resolveStudentEventsCount(Student $student): int
    {
        $directEventIds = collect($student->eventRegistrations ?? [])
            ->pluck('event_id')
            ->filter()
            ->values();

        $teamIds = collect($student->teams ?? [])
            ->pluck('id')
            ->filter()
            ->values();

        $teamEventIds = collect();
        if ($teamIds->isNotEmpty()) {
            $teamEventIds = Event::query()
                ->whereIn('team1_id', $teamIds->all())
                ->orWhereIn('team2_id', $teamIds->all())
                ->pluck('id');
        }

        return $directEventIds
            ->merge($teamEventIds)
            ->unique()
            ->count();
    }

    /**
     * Display the performance details for a specific student.
     */
    public function show(Student $student)
    {
        // Add cache-busting headers to prevent browser/server caching of student-specific data
        header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Student-ID: ' . $student->id);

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

        // Ensure fresh data by re-querying the database to avoid stale relationships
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

        $studentData = $this->formatStudentData($student);
        
        // Add student ID validation to ensure data is unique per student
        if (!isset($studentData['id']) || $studentData['id'] !== $student->id) {
            $studentData['id'] = $student->id;
        }
        
        // Log the student ID being processed for debugging
        Log::info('Performance show page accessed for student: ' . $student->id, [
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

        // Ensure student-specific data is not being mixed
        $data = compact(
            'student',
            'identity',
            'performance',
            'datasetFeatures',
            'teamDetails',
            'eventDetails',
            'matchStats'
        );
        
        // Add validation header with student ID
        $data['_student_id_validation'] = $student->id;

        return view('admin.performance.show', $data);
    }

    /**
     * Display performance leaderboard.
     */
    public function leaderboard()
    {
        $students = Student::with([
            'user',
            'department',
            'teams.sport',
            'sportPreferences',
            'eventRegistrations.event',
            'sportRegistrations.sport'
        ])->get();

        $studentsData = $students->map(fn ($student) => $this->formatStudentData($student))->toArray();
        $leaderboard = $this->getLeaderboardFromAPI($studentsData);

        return view('admin.performance.leaderboard', [
            'leaderboard' => $leaderboard
        ]);
    }

    /**
     * Compare two students' performance.
     */
    public function compare(Request $request)
    {
        $studentsForCompare = Student::with('user')
            ->orderBy('id')
            ->get()
            ->map(function ($student) {
                $identity = $this->resolveStudentIdentity($student);
                return [
                    'id' => $student->id,
                    'name' => $identity['name'],
                    'registration_number' => $identity['registration_number'],
                ];
            });

        $student1 = null;
        $student2 = null;
        $comparison = [];
        $student1Identity = null;
        $student2Identity = null;

        if ($request->filled('student1_id') && $request->filled('student2_id')) {
            $request->validate([
                'student1_id' => 'required|exists:students,id',
                'student2_id' => 'required|exists:students,id',
            ]);

            $student1 = Student::findOrFail($request->student1_id);
            $student2 = Student::findOrFail($request->student2_id);

            $student1->load(['user', 'department', 'teams.sport', 'sportPreferences', 'eventRegistrations.event', 'sportRegistrations.sport']);
            $student2->load(['user', 'department', 'teams.sport', 'sportPreferences', 'eventRegistrations.event', 'sportRegistrations.sport']);

            $student1Data = $this->formatStudentData($student1);
            $student2Data = $this->formatStudentData($student2);
            $comparison = $this->compareStudentsAPI($student1Data, $student2Data);

            $student1Identity = $this->resolveStudentIdentity($student1);
            $student2Identity = $this->resolveStudentIdentity($student2);
        }

        return view('admin.performance.compare', compact(
            'studentsForCompare',
            'student1',
            'student2',
            'comparison',
            'student1Identity',
            'student2Identity'
        ));
    }

    /**
     * Format student data for ML API.
     */
    protected function formatStudentData($student)
    {
        // VALIDATION: Ensure student is a valid Student model instance
        if (!$student instanceof Student) {
            throw new \InvalidArgumentException('formatStudentData expects Student model instance');
        }

        $studentId = $student->id;
        
        if (empty($studentId)) {
            throw new \InvalidArgumentException('Student ID cannot be empty');
        }

        $matchResults = $this->getStudentMatchResults($student);

        // CRITICAL: Ensure each student's data is unique and not mixed with other students
        $formattedData = [
            'id' => (int) $studentId,  // Force integer type for consistency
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

        // Log the formatted data for debugging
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
            'endpoint' => '/student-performance'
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
                    
                    // Validate response contains data for the correct student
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

                Log::warning('Student performance API returned non-success response.', [
                    'base_url' => $baseUrl,
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'student_id' => $studentId
                ]);
            } catch (\Exception $e) {
                Log::warning('Student performance API request failed.', [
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
     * Call Backend API to get leaderboard.
     */
    protected function getLeaderboardFromAPI($studentsData)
    {
        try {
            foreach ($this->backendCandidates as $baseUrl) {
                $response = Http::timeout(30)->post(rtrim($baseUrl, '/') . "/student-leaderboard", $studentsData);
                if ($response->successful()) {
                    return $response->json();
                }
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Call Backend API to compare students.
     */
    protected function compareStudentsAPI($student1Data, $student2Data)
    {
        try {
            foreach ($this->backendCandidates as $baseUrl) {
                $response = Http::timeout(10)->post(rtrim($baseUrl, '/') . "/compare-students", [
                    'student1' => $student1Data,
                    'student2' => $student2Data
                ]);
                if ($response->successful()) {
                    return $response->json();
                }
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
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
        // CRITICAL: Ensure student ID is always present and unique
        $studentId = $studentData['id'] ?? null;
        
        // Validate that student ID exists and is not empty
        if (empty($studentId)) {
            Log::error('Student ID is missing or empty in normalizeStudentPayload', [
                'student_data_keys' => array_keys($studentData),
                'full_data' => $studentData
            ]);
            throw new \InvalidArgumentException('Student ID is required and cannot be empty');
        }

        $normalized = [
            'id' => (string) $studentId,  // Preserve as string but ensure it's set
            'name' => (string) ($studentData['name'] ?? 'N/A'),
            'email' => (string) ($studentData['email'] ?? 'N/A'),
            'department' => (string) ($studentData['department'] ?? 'Unknown'),
            'teams' => is_array($studentData['teams'] ?? null) ? $studentData['teams'] : [],
            'match_results' => is_array($studentData['match_results'] ?? null) ? $studentData['match_results'] : [],
            'sports' => is_array($studentData['sports'] ?? null) ? $studentData['sports'] : [],
            'events' => is_array($studentData['events'] ?? null) ? $studentData['events'] : [],
            'registrations' => is_array($studentData['registrations'] ?? null) ? $studentData['registrations'] : [],
        ];

        // Ensure nested Carbon/objects become JSON-safe primitives.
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
        
        // Verify student ID is preserved after JSON encoding/decoding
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
}
