@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 transition-all duration-300 hover:shadow-md">
            <div class="p-6 text-gray-900">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Welcome back, {{ Auth::user()->name ?? 'Student' }}! 👋</h2>
                        <p class="text-gray-600 mt-1">Manage your sports activities, view upcoming events, and track your participation.</p>
                    </div>
                    <div class="bg-indigo-50 px-4 py-2 rounded-lg">
                        <span class="text-sm text-indigo-700">🎯 Ready for action?</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <!-- Stats Card 1 - Registered Sports -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Registered Sports</h3>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $registeredSports ?? 0 }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Card 2 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Upcoming Events</h3>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ isset($upcomingEvents) ? $upcomingEvents->count() : 0 }}</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Card 3 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Team Memberships</h3>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $teamMemberships ?? 0 }}</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Upcoming Events -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-semibold text-gray-800">📅 Your Upcoming Events</h3>
                            @if(isset($upcomingEvents) && count($upcomingEvents) > 0)
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            @endif
                        </div>
                        <a href="{{ route('student.events.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 transition-colors">View All →</a>
                    </div>
                    @if(isset($upcomingEvents) && count($upcomingEvents) > 0)
                        <div class="space-y-3">
                            @foreach($upcomingEvents as $event)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg transition-all duration-200 hover:bg-gray-100">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $event['name'] ?? 'Event' }}</p>
                                            <p class="text-xs text-gray-500">{{ $event['date'] ?? 'Upcoming' }} • {{ $event['sport'] ?? 'TBD' }}</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        {{ $event['status'] ?? 'Scheduled' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No upcoming events found.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-semibold text-gray-800">🔔 Recent Notifications</h3>
                            @if($hasUnreadNotifications)
                                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                            @endif
                        </div>
                        <a href="{{ route('student.notifications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 transition-colors">View All →</a>
                    </div>
                    @if(isset($recentNotifications) && count($recentNotifications) > 0)
                        <div class="space-y-3">
                            @foreach($recentNotifications as $notification)
                                <div class="p-3 rounded-lg transition-all duration-200 {{ $notification->is_read ? 'bg-gray-50 hover:bg-gray-100' : 'bg-blue-50 border-l-4 border-blue-500' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <h4 class="text-sm font-medium {{ $notification->is_read ? 'text-gray-700' : 'text-gray-900' }}">
                                                    {{ $notification->title }}
                                                </h4>
                                                @if(!$notification->is_read)
                                                    <span class="inline-block w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($notification->message, 80) }}</p>
                                            <div class="flex items-center gap-2 mt-2">
                                                <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                    {{ $notification->priority === 'high' ? 'bg-red-100 text-red-700' : 
                                                       ($notification->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                                    {{ ucfirst($notification->priority) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-5 5-5-5h5v-12h0z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">All caught up! No new notifications.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        
        <!-- AI Sport Recommendations Section -->
        @if(isset($sportRecommendations) && $sportRecommendations->count() > 0)
        <div class="mt-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg transition-all duration-300 hover:shadow-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full p-2">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">AI Sport Recommendations</h3>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Powered by AI</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Based on your profile and activity, here are sports we think you'll love:</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($sportRecommendations->take(3) as $recommendation)
                        <div class="border border-gray-200 rounded-lg p-4 transition-all duration-300 hover:shadow-md hover:border-indigo-200">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-gray-800">{{ $recommendation['sport']->name }}</h4>
                                <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full font-medium">
                                    {{ number_format($recommendation['score'] * 100) }}% match
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mb-3">
                                🎯 {{ $recommendation['upcoming_events'] }} upcoming event(s)
                            </p>
                            <div class="mb-3 flex flex-wrap gap-1">
                                @foreach($recommendation['reasons'] as $reason)
                                    <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">{{ $reason }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('student.events.index') }}?sport={{ $recommendation['sport']->id }}" 
                               class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800 transition-colors">
                                View Events →
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @if($sportRecommendations->count() > 3)
                    <div class="text-center mt-4 pt-2">
                        <a href="{{ route('student.profile.edit') }}" class="text-sm text-indigo-600 hover:text-indigo-800 transition-colors">
                            Update preferences for more recommendations →
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection