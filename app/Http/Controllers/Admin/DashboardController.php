<?php
namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Team;
use App\Models\Sport;
use App\Models\Department;
use App\Models\Student;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class DashboardController extends AdminController
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get total students count
        $totalStudents = Student::count();
        
        // Get active events count - check if your events table has 'status' or 'event_status' column
        // First, let's see what columns exist
        $activeEvents = 0;
        $completedEvents = 0;
        
        try {
            // Check if events table exists and has data
            if (Schema::hasTable('events')) {
                // Try different possible column names
                if (Schema::hasColumn('events', 'status')) {
                    // Completed events: past events with 'completed' or 'confirmed' status
                    // Active events: 'pending', 'ongoing'
                    $activeEvents = Event::whereIn('status', ['confirmed', 'ongoing'])->count();
                    $completedEvents = Event::whereIn('status', ['completed', ''])->where('created_at', '<', now()->subHours(1))->count();
                    // If no old confirmed events found, just count 'completed' status
                    if ($completedEvents === 0) {
                        $completedEvents = Event::where('status', 'completed')->count();
                    }
                } elseif (Schema::hasColumn('events', 'event_status')) {
                    $activeEvents = Event::whereIn('event_status', ['confirmed', 'ongoing'])->count();
                    $completedEvents = Event::whereIn('event_status', ['completed'])->where('created_at', '<', now()->subHours(1))->count();
                    if ($completedEvents === 0) {
                        $completedEvents = Event::where('event_status', 'completed')->count();
                    }
                } else {
                    // If no status column, count by date
                    $activeEvents = Event::where('start_date', '>=', now())->count();
                    $completedEvents = Event::where('start_date', '<', now())->count();
                }
            }
        } catch (\Exception $e) {
            // Fallback values
            $activeEvents = Event::count();
            $completedEvents = 0;
        }
        
        // Get pending approvals count (teams waiting for approval)
        $pendingApprovals = 0;
        try {
            if (Schema::hasTable('teams') && Schema::hasColumn('teams', 'status')) {
                $pendingApprovals = Team::where('status', 'pending')->count();
            }
        } catch (\Exception $e) {
            $pendingApprovals = 0;
        }
        
        // Get AI optimizations count (you can remove this if not needed)
        $aiOptimizations = 0;
        
        // Get system health percentage (placeholder)
        $systemHealth = 95;
        
        // Get AI-generated graph data
        $chartData = $this->getChartData();
        
        // Get upcoming events
        $upcomingEvents = [];
        try {
            $eventQuery = Event::with(['sport', 'venue']);

            // Include statuses that are commonly used during event lifecycle.
            if (Schema::hasColumn('events', 'status')) {
                $eventQuery->whereIn('status', ['pending', 'confirmed', 'ongoing']);
            } elseif (Schema::hasColumn('events', 'event_status')) {
                $eventQuery->whereIn('event_status', ['pending', 'confirmed', 'ongoing']);
            }

            // Prefer start_date ordering when available.
            if (Schema::hasColumn('events', 'start_date')) {
                $eventQuery->orderByRaw('CASE WHEN start_date IS NULL THEN 1 ELSE 0 END, start_date ASC');
            } else {
                $eventQuery->orderBy('created_at', 'desc');
            }

            $upcomingEvents = $eventQuery->take(3)->get();
        } catch (\Exception $e) {
            $upcomingEvents = collect([]);
        }
            
        // Get department participation data
        $departmentParticipation = $this->getDepartmentParticipation();
        
        // Get latest notifications
        $latestNotifications = [];
        try {
            if (Schema::hasTable('notifications')) {
                $latestNotifications = Notification::where('is_active', true)
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();
            }
        } catch (\Exception $e) {
            $latestNotifications = collect([]);
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'activeEvents',
            'completedEvents',
            'pendingApprovals',
            'aiOptimizations',
            'systemHealth',
            'chartData',
            'upcomingEvents',
            'departmentParticipation',
            'latestNotifications'
        ));
    }

    public function data(Request $request)
    {
        $totalStudents = Student::count();
        $chartData = $this->getChartData();

        return response()->json([
            'totalStudents' => $totalStudents,
            'chartData' => $chartData,
            'generatedAt' => now()->toIso8601String(),
        ]);
    }
    
    /**
     * Get AI-generated chart data for dashboard analytics.
     *
     * @return array
     */
    private function getChartData()
    {
        return [
            'studentEventParticipation' => $this->getStudentEventParticipationData(),
            'departmentComparison' => $this->getDepartmentComparisonData(),
            'eventTimeline' => $this->getEventTimelineData(),
            'sportsPopularity' => $this->getSportsPopularityData(),
            'registrationTrends' => $this->getRegistrationTrendsData(),
            'teamFormationStats' => $this->getTeamFormationData()
        ];
    }

    /**
     * Get student event participation data for pie chart.
     *
     * @return array
     */
    private function getStudentEventParticipationData()
    {
        try {
            $totalStudents = Student::count();
            
            // Check if event_registrations table exists
            if (Schema::hasTable('event_registrations')) {
                $participatingStudents = DB::table('event_registrations')
                    ->distinct('student_id')
                    ->count('student_id');
                // If no event registrations yet, fallback to approved sport registrations to reflect real participation
                if ($participatingStudents === 0 && Schema::hasTable('sport_registrations')) {
                    $participatingStudents = DB::table('sport_registrations')
                        ->whereIn('status', ['approved', 'active'])
                        ->distinct('student_id')
                        ->count('student_id');
                }
            } elseif (Schema::hasTable('event_participants')) {
                // Try alternative table name
                $participatingStudents = DB::table('event_participants')
                    ->distinct('student_id')
                    ->count('student_id');
            } elseif (Schema::hasTable('participants')) {
                // Try another alternative
                $participatingStudents = DB::table('participants')
                    ->distinct('student_id')
                    ->count('student_id');
            } else {
                // If no participation table exists, estimate or use 0
                $participatingStudents = min(200, $totalStudents); // Fallback: max 200 participating
            }
            
            $nonParticipating = max(0, $totalStudents - $participatingStudents);

            return [
                'labels' => ['Participating Students', 'Non-Participating Students'],
                'data' => [$participatingStudents, $nonParticipating],
                'colors' => ['#10B981', '#EF4444'],
                'total' => $totalStudents
            ];
        } catch (\Exception $e) {
            // Fallback data
            $totalStudents = Student::count();
            return [
                'labels' => ['Participating Students', 'Non-Participating Students'],
                'data' => [min(200, $totalStudents), max(0, $totalStudents - min(200, $totalStudents))],
                'colors' => ['#10B981', '#EF4444'],
                'total' => $totalStudents
            ];
        }
    }

    /**
     * Get department comparison data for bar chart.
     *
     * @return array
     */
    private function getDepartmentComparisonData()
    {
        try {
            // First, get all departments
            $departments = Department::all();
            
            $labels = [];
            $totalStudentsData = [];
            $participatingStudentsData = [];
            
            foreach ($departments as $dept) {
                $labels[] = $dept->name;
                $totalStudents = Student::where('department_id', $dept->id)->count();
                $totalStudentsData[] = $totalStudents;
                
                // Get participating students for this department
                $participating = 0;
                if (Schema::hasTable('event_registrations')) {
                    $participating = DB::table('event_registrations')
                        ->join('students', 'event_registrations.student_id', '=', 'students.id')
                        ->where('students.department_id', $dept->id)
                        ->distinct('students.id')
                        ->count('students.id');
                }
                
                $participatingStudentsData[] = $participating;
                
                // Limit to 10 departments to avoid overcrowding
                if (count($labels) >= 10) {
                    break;
                }
            }

            return [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Total Students',
                        'data' => $totalStudentsData,
                        'backgroundColor' => '#3B82F6',
                        'borderColor' => '#1D4ED8',
                        'borderWidth'  => 1
                    ],
                    [
                        'label' => 'Participating Students',
                        'data' => $participatingStudentsData,
                        'backgroundColor' => '#10B981',
                        'borderColor' => '#059669',
                        'borderWidth' => 1
                    ]
                ]
            ];
        } catch (\Exception $e) {
            // Return empty chart data if query fails
            return [
                'labels' => [],
                'datasets' => [
                    [
                        'label' => 'Total Students',
                        'data' => [],
                        'backgroundColor' => '#3B82F6',
                        'borderColor' => '#1D4ED8',
                        'borderWidth' => 1
                    ],
                    [
                        'label' => 'Participating Students',
                        'data' => [],
                        'backgroundColor' => '#10B981',
                        'borderColor' => '#059669',
                        'borderWidth' => 1
                    ]
                ]
            ];
        }
    }

    /**
     * Get event timeline data for line chart.
     *
     * @return array
     */
    private function getEventTimelineData()
    {
        try {
            if (!Schema::hasTable('events')) {
                throw new \Exception('Events table not found');
            }
            
            // Get events from database grouped by month using created_at
            $events = Event::select(
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                    DB::raw('COUNT(*) as event_count')
                )
                ->groupBy('month')
                ->orderBy('month')
                ->get();
            
            // Extract labels and data from database
            $labels = $events->pluck('month')->toArray();
            $data = $events->pluck('event_count')->toArray();

            return [
                'labels' => $labels,
                'data' => $data,
                'borderColor' => '#8B5CF6',
                'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                'tension' => 0.4
            ];
        } catch (\Exception $e) {
            // Return empty data if error
            return [
                'labels' => [],
                'data' => [],
                'borderColor' => '#8B5CF6',
                'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                'tension' => 0.4
            ];
        }
    }

    /**
     * Get sports popularity data for doughnut chart.
     *
     * @return array
     */
    private function getSportsPopularityData()
    {
        try {
            // Get the top 6 sports by event count, excluding sports with no events.
            $sports = Sport::withCount(['events' => function($query) {
                // Count events for each sport
            }])->having('events_count', '>', 0)
              ->orderBy('events_count', 'desc')
              ->take(6)
              ->get();

            $labels = [];
            $data = [];
            
            foreach ($sports as $sport) {
                $labels[] = $sport->name;
                $data[] = $sport->events_count;
            }

            // Define colors for up to 6 sports
            $colors = [
                '#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899'
            ];

            return [
                'labels' => $labels,
                'data' => $data,
                'colors' => array_slice($colors, 0, count($labels))
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => [],
                'colors' => []
            ];
        }
    }

    /**
     * Get registration trends data for area chart.
     *
     * @return array
     */
    private function getRegistrationTrendsData()
    {
        try {
            // Check which registration tables exist
            $hasSportRegistrations = Schema::hasTable('sport_registrations');
            $hasEventRegistrations = Schema::hasTable('event_registrations');
            $hasRegistrations = Schema::hasTable('registrations');
            
            if (!$hasSportRegistrations && !$hasEventRegistrations && !$hasRegistrations) {
                throw new \Exception('No registration table found');
            }
            
            // Get trends from all available registration tables
            $trends = collect();
            
            // Get sport registrations
            if ($hasSportRegistrations) {
                $sportTrends = DB::table('sport_registrations')
                    ->select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('COUNT(*) as registrations')
                    )
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                $trends = $trends->concat($sportTrends);
            }
            
            // Get event registrations
            if ($hasEventRegistrations) {
                $eventTrends = DB::table('event_registrations')
                    ->select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('COUNT(*) as registrations')
                    )
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                $trends = $trends->concat($eventTrends);
            }
            
            // Get regular registrations
            if ($hasRegistrations) {
                $regularTrends = DB::table('registrations')
                    ->select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('COUNT(*) as registrations')
                    )
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                $trends = $trends->concat($regularTrends);
            }
            
            // Aggregate by date
            if (!$trends->isEmpty()) {
                $aggregated = $trends->groupBy('date')->map(function($group) {
                    return (object)[
                        'date' => $group->first()->date,
                        'registrations' => $group->sum('registrations')
                    ];
                })->values();
                
                $labels = $aggregated->pluck('date')->toArray();
                $data = $aggregated->pluck('registrations')->toArray();
            } else {
                // Generate empty data for last 30 days
                $labels = [];
                $data = [];
                for ($i = 29; $i >= 0; $i--) {
                    $labels[] = now()->subDays($i)->format('Y-m-d');
                    $data[] = 0;
                }
            }

            return [
                'labels' => $labels,
                'data' => $data,
                'borderColor' => '#06B6D4',
                'backgroundColor' => 'rgba(6, 182, 212, 0.2)',
                'fill' => true
            ];
        } catch (\Exception $e) {
            // Generate sample data for last 30 days
            $labels = [];
            $data = [];
            for ($i = 29; $i >= 0; $i--) {
                $labels[] = now()->subDays($i)->format('Y-m-d');
                $data[] = 0;
            }
            return [
                'labels' => $labels,
                'data' => $data,
                'borderColor' => '#06B6D4',
                'backgroundColor' => 'rgba(6, 182, 212, 0.2)',
                'fill' => true
            ];
        } catch (\Exception $e) {
            // Generate sample data for last 30 days
            $labels = [];
            $data = [];
            for ($i = 29; $i >= 0; $i--) {
                $labels[] = now()->subDays($i)->format('Y-m-d');
                $data[] = rand(0, 10);
            }
            return [
                'labels' => $labels,
                'data' => $data,
                'borderColor' => '#06B6D4',
                'backgroundColor' => 'rgba(6, 182, 212, 0.2)',
                'fill' => true
            ];
        }
    }

    /**
     * Get team formation statistics.
     *
     * @return array
     */
    private function getTeamFormationData()
    {
        try {
            if (!Schema::hasTable('teams')) {
                throw new \Exception('Teams table not found');
            }
            
            // Check what status column exists
            $statusColumn = 'status';
            if (!Schema::hasColumn('teams', 'status') && Schema::hasColumn('teams', 'team_status')) {
                $statusColumn = 'team_status';
            }
            
            $approved = Team::where($statusColumn, 'approved')->orWhere($statusColumn, 'active')->count();
            $pending = Team::where($statusColumn, 'pending')->orWhere($statusColumn, 'pending_approval')->count();
            $rejected = Team::where($statusColumn, 'rejected')->orWhere($statusColumn, 'declined')->count();

            return [
                'labels' => ['Approved Teams', 'Pending Teams', 'Rejected Teams'],
                'data' => [$approved, $pending, $rejected],
                'colors' => ['#10B981', '#F59E0B', '#EF4444']
            ];
        } catch (\Exception $e) {
            // Sample data
            $totalTeams = Team::count();
            return [
                'labels' => ['Approved Teams', 'Pending Teams', 'Rejected Teams'],
                'data' => [
                    round($totalTeams * 0.7),
                    round($totalTeams * 0.2),
                    round($totalTeams * 0.1)
                ],
                'colors' => ['#10B981', '#F59E0B', '#EF4444']
            ];
        }
    }
    
    /**
     * Get department participation data.
     *
     * @return array
     */
    private function getDepartmentParticipation()
    {
        try {
            $departments = Department::all();
            $departmentParticipation = [];
            
            foreach ($departments as $dept) {
                $totalStudents = Student::where('department_id', $dept->id)->count();
                
                // Get participating students from event registrations
                $participatingStudents = 0;
                if (Schema::hasTable('event_registrations')) {
                    $participatingStudents = DB::table('event_registrations')
                        ->join('students', 'event_registrations.student_id', '=', 'students.id')
                        ->where('students.department_id', $dept->id)
                        ->distinct('students.id')
                        ->count('students.id');
                }
                
                // If no event registrations, fallback to sport registrations
                if ($participatingStudents === 0 && Schema::hasTable('sport_registrations')) {
                    $participatingStudents = DB::table('sport_registrations')
                        ->join('students', 'sport_registrations.student_id', '=', 'students.id')
                        ->where('students.department_id', $dept->id)
                        ->whereIn('sport_registrations.status', ['approved', 'active'])
                        ->distinct('students.id')
                        ->count('students.id');
                }
                
                // If still no students, fallback to team members
                if ($participatingStudents === 0 && Schema::hasTable('team_members')) {
                    $participatingStudents = DB::table('team_members')
                        ->join('students', 'team_members.student_id', '=', 'students.id')
                        ->where('students.department_id', $dept->id)
                        ->distinct('students.id')
                        ->count('students.id');
                }
                
                $participationRate = $totalStudents > 0 ? 
                    round(($participatingStudents / $totalStudents) * 100, 1) : 0;
                
                $departmentParticipation[] = [
                    'name' => $dept->name,
                    'total_students' => $totalStudents,
                    'participating_students' => $participatingStudents,
                    'participation_rate' => $participationRate,
                    'teams_count' => $this->getDepartmentTeamsCount($dept->id),
                    'active_events' => $this->getDepartmentActiveEvents($dept->id)
                ];
                
                // Limit to 10 departments
                if (count($departmentParticipation) >= 10) {
                    break;
                }
            }

            // Sort by participation rate descending
            usort($departmentParticipation, function($a, $b) {
                return $b['participation_rate'] <=> $a['participation_rate'];
            });

            return $departmentParticipation;
            
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get teams count for a specific department.
     *
     * @param int $departmentId
     * @return int
     */
    private function getDepartmentTeamsCount($departmentId)
    {
        try {
            return DB::table('teams')
                ->join('team_members', 'teams.id', '=', 'team_members.team_id')
                ->join('students', 'team_members.student_id', '=', 'students.id')
                ->where('students.department_id', $departmentId)
                ->distinct('teams.id')
                ->count('teams.id');
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get active events count for a specific department.
     *
     * @param int $departmentId
     * @return int
     */
    private function getDepartmentActiveEvents($departmentId)
    {
        try {
            // First check what events students from this department are registered for
            $eventIds = DB::table('event_registrations')
                ->join('students', 'event_registrations.student_id', '=', 'students.id')
                ->where('students.department_id', $departmentId)
                ->pluck('event_registrations.event_id')
                ->toArray();
            
            if (empty($eventIds)) {
                return 0;
            }
            
            // Count active/pending events (not completed/cancelled) from those event IDs
            return Event::whereIn('id', $eventIds)
                ->where(function($query) {
                    if (Schema::hasColumn('events', 'status')) {
                        // Exclude completed and cancelled statuses
                        $query->whereNotIn('status', ['completed', 'cancelled']);
                    } elseif (Schema::hasColumn('events', 'event_status')) {
                        $query->whereNotIn('event_status', ['completed', 'cancelled']);
                    } else {
                        $query->where('start_date', '>=', now());
                    }
                })
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }
}