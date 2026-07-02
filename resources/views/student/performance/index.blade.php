@extends('layouts.app')

@section('title', 'My Performance')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Performance</h1>
                        <p class="text-gray-600 mt-1">Track your sports achievements, statistics, and engagement level</p>
                        <p class="text-gray-400 text-sm mt-2">Reg #: {{ $identity['registration_number'] ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="bg-indigo-50 px-6 py-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium mb-1">Performance Index</div>
                        <div class="text-4xl font-bold text-indigo-600">{{ round($performanceIndex, 1) }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($performance['error']) && $performance['error'])
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded">
                <p class="font-bold">⚠️ Performance Data Processing</p>
                <p class="text-sm mt-1">{{ $performance['message'] ?? 'Backend is calculating performance metrics...' }}</p>
            </div>
        @endif

        @if(!empty($performance['warning']))
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <p class="font-bold">💡 Local Calculation Mode</p>
                <p class="text-sm mt-1">{{ $performance['warning'] }}</p>
            </div>
        @endif

        <!-- Key Performance Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Overall Score -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-blue-700 font-semibold uppercase tracking-wide">Overall Score</div>
                        <div class="text-4xl font-bold text-blue-600 mt-2">
                            {{ isset($performance['total_score']) ? round($performance['total_score'], 1) : 'N/A' }}%
                        </div>
                        <div class="text-xs text-blue-600 mt-1">Out of 100</div>
                    </div>
                    <div class="text-5xl opacity-20">📈</div>
                </div>
            </div>

            <!-- Performance Rating -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-green-700 font-semibold uppercase tracking-wide">Rating</div>
                        <div class="text-3xl font-bold text-green-600 mt-2">{{ $performance['performance_rating'] ?? 'N/A' }}</div>
                        <div class="text-xs text-green-600 mt-1">Performance Level</div>
                    </div>
                    <div class="text-5xl opacity-20">⭐</div>
                </div>
            </div>

            <!-- Engagement Level -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-purple-700 font-semibold uppercase tracking-wide">Engagement</div>
                        <div class="text-3xl font-bold text-purple-600 mt-2">{{ $performance['engagement_level'] ?? 'Low' }}</div>
                        <div class="text-xs text-purple-600 mt-1">Activity Level</div>
                    </div>
                    <div class="text-5xl opacity-20">🎯</div>
                </div>
            </div>

            <!-- Consistency -->
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-orange-700 font-semibold uppercase tracking-wide">Consistency</div>
                        <div class="text-4xl font-bold text-orange-600 mt-2">
                            {{ isset($performance['consistency_score']) ? round($performance['consistency_score'], 1) : 0 }}%
                        </div>
                        <div class="text-xs text-orange-600 mt-1">Stability</div>
                    </div>
                    <div class="text-5xl opacity-20">🔄</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Teams Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">🏆 My Teams</h3>
                        <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $performance['teams']['total_teams'] ?? 0 }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Teams</span>
                            <span class="font-bold text-gray-900">{{ $performance['teams']['total_teams'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Avg Team Rating</span>
                            <span class="font-bold text-gray-900">
                                {{ isset($performance['teams']['avg_team_rating']) ? round($performance['teams']['avg_team_rating'], 1) : 0 }}/100
                            </span>
                        </div>
                        @if(!empty($performance['teams']['captain_status']))
                            <div class="flex justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                <span class="text-gray-600">👑 Captain Of</span>
                                <span class="font-bold text-yellow-700">{{ count($performance['teams']['captain_status']) }} team(s)</span>
                            </div>
                        @endif
                    </div>

                    @if(!empty($performance['teams']['teams_list']))
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Team Breakdown</p>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($performance['teams']['teams_list'] as $team)
                                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200 hover:shadow-sm transition-shadow">
                                        <div class="font-semibold text-gray-900">{{ $team['team_name'] ?? 'Unknown' }}</div>
                                        <div class="text-sm text-gray-600 mt-1">
                                            {{ $team['sport'] ?? 'N/A' }} • {{ $team['members_count'] ?? 0 }} members
                                        </div>
                                        @if($team['is_captain'])
                                            <span class="inline-block bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-1 rounded mt-2">👑 CAPTAIN</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Match Statistics Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">⚽ Match Stats</h3>
                        <span class="bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $performance['matches']['total_matches'] ?? 0 }} Matches
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $performance['matches']['total_matches'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 mt-1">Total Matches</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-purple-600">
                                {{ isset($performance['matches']['win_rate']) ? round($performance['matches']['win_rate'], 0) : 0 }}%
                            </div>
                            <div class="text-xs text-gray-600 mt-1">Win Rate</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center border-2 border-green-300">
                            <div class="text-3xl font-bold text-green-600">{{ $performance['matches']['matches_won'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 mt-1">Wins 🎉</div>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-red-600">{{ $performance['matches']['matches_lost'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 mt-1">Losses</div>
                        </div>
                    </div>

                    @if(!empty($performance['matches']['recent_matches']))
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Recent Matches</p>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($performance['matches']['recent_matches'] as $match)
                                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                        <div class="flex-1">
                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $match['team'] ?? 'Team' }} vs {{ $match['opponent'] ?? 'Opponent' }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $match['date'] ?? 'N/A' }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold">{{ $match['score'] ?? '0-0' }}</div>
                                            <div class="text-xs font-semibold">
                                                @if(strtolower($match['result']) === 'win')
                                                    <span class="text-green-600">✓ Win</span>
                                                @elseif(strtolower($match['result']) === 'loss')
                                                    <span class="text-red-600">✗ Loss</span>
                                                @else
                                                    <span class="text-gray-600">• Draw</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bottom Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Sports Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">🎽 Sports</h3>
                        <span class="bg-purple-100 text-purple-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $performance['sports']['total_sports'] ?? 0 }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Sports</span>
                            <span class="font-bold text-gray-900">{{ $performance['sports']['total_sports'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Primary Sport</span>
                            <span class="font-bold text-gray-900">{{ $performance['sports']['primary_sport'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Sport Diversity</span>
                            <span class="font-bold text-gray-900">{{ $performance['sports']['sport_diversity'] ?? 0 }} different</span>
                        </div>
                    </div>

                    @if(!empty($performance['sports']['sports_list']))
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Sports You're In</p>
                            <div class="space-y-2">
                                @foreach($performance['sports']['sports_list'] as $sport)
                                    <div class="flex items-center gap-2 p-2 bg-purple-50 rounded-lg border border-purple-200">
                                        <span class="font-medium text-gray-900">{{ $sport['sport_name'] ?? 'Unknown' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Events Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">📅 Events</h3>
                        <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $performance['events']['total_events'] ?? 0 }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Events</span>
                            <span class="font-bold text-gray-900">{{ $performance['events']['total_events'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Attended</span>
                            <span class="font-bold text-gray-900">{{ $performance['events']['events_attended'] ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-orange-50 rounded-lg border border-orange-200">
                            <span class="text-gray-600">Participation Rate</span>
                            <span class="font-bold text-orange-700">
                                {{ isset($performance['events']['event_participation_rate']) ? round($performance['events']['event_participation_rate'], 0) : 0 }}%
                            </span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Quick Links</p>
                        <div class="space-y-2">
                            <a href="{{ route('student.events.index') }}" class="block p-3 bg-orange-50 rounded-lg border border-orange-200 text-orange-700 hover:bg-orange-100 transition-colors font-medium text-center">
                                View All Events →
                            </a>
                            <a href="{{ route('student.teams.index') }}" class="block p-3 bg-blue-50 rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-100 transition-colors font-medium text-center">
                                View My Teams →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
