@extends('layouts.app')
@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">{{ $team->name }}</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.teams.edit', $team) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Team
                        </a>
                        <a href="{{ route('admin.teams.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Teams
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Team Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Sport</h3>
                        <p class="text-gray-700">{{ $team->sport->name ?? 'Not assigned' }}</p>
                        @if($team->sport)
                            <p class="text-sm text-gray-500">Default Max: {{ $team->sport->max_players }} players</p>
                        @endif
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Event</h3>
                        <p class="text-gray-700">{{ $team->event->title ?? 'No event assigned' }}</p>
                        @if($team->event)
                            <p class="text-sm text-gray-500">{{ $team->event->start_date ? $team->event->start_date->format('M d, Y') : '' }}</p>
                        @endif
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Status</h3>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if($team->status == 'approved') bg-green-100 text-green-800
                            @elseif($team->status == 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ ucfirst($team->status) }}
                        </span>
                    </div>
                </div>

                <!-- Team Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $team->members->count() }}</div>
                        <div class="text-sm text-gray-600">Current Players</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $team->max_players }}</div>
                        <div class="text-sm text-gray-600">Max Players</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $team->max_players - $team->members->count() }}</div>
                        <div class="text-sm text-gray-600">Available Spots</div>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-orange-600">{{ $team->members->count() > 0 ? round(($team->members->count() / $team->max_players) * 100) : 0 }}%</div>
                        <div class="text-sm text-gray-600">Team Filled</div>
                    </div>
                </div>

                <!-- Team Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-lg font-semibold">Team Capacity</h3>
                        <span class="text-sm font-medium
                            @if($team->members->count() >= $team->max_players) text-red-600
                            @elseif($team->members->count() >= $team->max_players * 0.8) text-yellow-600
                            @else text-blue-600 @endif">
                            @if($team->members->count() >= $team->max_players)
                                Team Full!
                            @elseif($team->members->count() >= $team->max_players * 0.8)
                                Almost Full
                            @else
                                {{ $team->max_players - $team->members->count() }} spots remaining
                            @endif
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="h-4 rounded-full transition-all duration-300
                            @if($team->members->count() >= $team->max_players) bg-red-600
                            @elseif($team->members->count() >= $team->max_players * 0.8) bg-yellow-600
                            @else bg-blue-600 @endif" 
                             style="width: {{ $team->max_players > 0 ? ($team->members->count() / $team->max_players) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <!-- Team Captain -->
                @if($team->captain)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Team Captain</h3>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                                    {{ substr($team->captain->full_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-lg">{{ $team->captain->full_name }}</div>
                                    <div class="text-gray-600">{{ $team->captain->user->email }}</div>
                                    @if($team->captain->department)
                                        <div class="text-sm text-gray-500">{{ $team->captain->department->name }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Team Members -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Team Members ({{ $team->members->count() }})</h3>
                    
                    @if($team->members->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($team->members as $member)
                                <div class="border border-gray-300 rounded-lg p-4 hover:shadow-md transition-shadow
                                    @if($member->id == $team->captain_id) border-yellow-400 bg-yellow-50 @else bg-white @endif">
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                            {{ substr($member->full_name, 0, 1) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">{{ $member->full_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $member->user->email }}</div>
                                            @if($member->department)
                                                <div class="text-xs text-gray-400">{{ $member->department->name }}</div>
                                            @endif
                                            <div class="mt-1 flex items-center justify-between">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if($member->id == $team->captain_id) bg-yellow-100 text-yellow-800
                                                    @else bg-blue-100 text-blue-800 @endif">
                                                    @if($member->id == $team->captain_id)
                                                        👑 Captain
                                                    @else
                                                        {{ $member->pivot->role ?? 'Player' }}
                                                    @endif
                                                </span>
                                                @if($member->id != $team->captain_id)
                                                    <form action="{{ route('admin.teams.make-captain', [$team, $member]) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-yellow-600 hover:text-yellow-800 text-xs font-medium px-2 py-1 rounded border border-yellow-300 hover:bg-yellow-100 transition-colors" 
                                                                title="Make Captain" onclick="return confirm('Make {{ $member->full_name }} the team captain?')">
                                                            👑 Make Captain
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-6xl mb-4">👥</div>
                            <p class="text-gray-500 text-lg">No team members added yet</p>
                            <p class="text-gray-400">Add players to build your team</p>
                        </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.teams.edit', $team) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Team
                        </a>
                        
                        @if($team->status == 'pending')
                            <form action="{{ route('admin.teams.approve', $team) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Approve Team
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.teams.reject', $team) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center" 
                                        onclick="return confirm('Are you sure you want to reject this team?')">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Reject Team
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-4 rounded inline-flex items-center" 
                                    onclick="return confirm('Are you sure you want to delete this team? This action cannot be undone.')">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete Team
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection