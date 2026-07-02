@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-black">{{ $league->name }}</h2>
                        <p class="text-gray-600 mt-1">{{ $league->sport->name }} • {{ $league->season ?? 'No Season' }}</p>
                    </div>
                    <a href="{{ route('student.leagues.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Leagues
                    </a>
                </div>

                <div class="border-t pt-6">
                    @if($league->imageUrl)
                        <div class="mb-6">
                            <img src="{{ $league->imageUrl }}" alt="{{ $league->name }}" class="h-24 w-48 object-cover rounded-lg">
                        </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Status -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Status</h3>
                            <p class="text-lg">
                                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-sm font-semibold">
                                    Active
                                </span>
                            </p>
                        </div>

                        <!-- Total Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Teams</h3>
                            <p class="text-lg text-gray-900">{{ $league->teams->count() }}</p>
                        </div>

                        <!-- Max Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Max Teams</h3>
                            <p class="text-lg text-gray-900">{{ $league->max_teams ?? 'Unlimited' }}</p>
                        </div>
                    </div>

                    @if($league->start_date && $league->end_date)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Duration</h3>
                            <p class="text-gray-900">{{ $league->start_date->format('M d, Y') }} to {{ $league->end_date->format('M d, Y') }}</p>
                        </div>
                    @endif

                    <!-- Description -->
                    @if($league->description)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Description</h3>
                            <p class="text-gray-900">{{ $league->description }}</p>
                        </div>
                    @endif

                    <!-- Rules -->
                    @if($league->rules)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Rules</h3>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $league->rules }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Teams Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-2xl font-bold mb-6 text-black">Teams in This League</h3>
                
                @if($league->teams->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($league->teams as $team)
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-200">
                                <div class="mb-4">
                                    <h4 class="text-lg font-bold text-gray-900">{{ $team->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $team->sport->name }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4 py-4 border-t border-b">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase">Members</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $team->members->count() }}/{{ $team->max_players }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase">Captain</p>
                                        <p class="text-sm text-gray-900">{{ $team->captain?->full_name ?? 'TBA' }}</p>
                                    </div>
                                </div>

                                @if($team->notes)
                                    <p class="text-sm text-gray-600 py-4">{{ Str::limit($team->notes, 80) }}</p>
                                @endif

                                <div class="mt-4">
                                    <a href="{{ route('student.teams.show', $team->id) }}" class="inline-block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                        View Team Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">No teams in this league yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
