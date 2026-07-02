<!-- resources/views/admin/teams/select-captain.blade.php -->
@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">Select Captain for Team: {{ $team->team_name }}</h2>
                        <p class="text-gray-600 mt-2">Event: {{ $team->event->title ?? 'N/A' }}</p>
                        <p class="text-gray-600">Current Captain: {{ $team->captain->name ?? 'None Selected' }}</p>
                    </div>
                    <a href="{{ route('admin.teams.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        ← Back to Teams
                    </a>
                </div>

                <!-- Search Form -->
                <div class="mb-6">
                    <form action="{{ route('admin.teams.select-captain', $team->id) }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search students by name, email, or student ID" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="w-full md:w-48">
                            <select name="filter" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">All Students</option>
                                <option value="team_members" {{ request('filter') == 'team_members' ? 'selected' : '' }}>Team Members Only</option>
                                <option value="registered" {{ request('filter') == 'registered' ? 'selected' : '' }}>Event Registered</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Captain Card (if exists) -->
                @if($team->captain)
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                {{ substr($team->captain->name, 0, 1) }}
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-green-800">Current Captain</h3>
                                <p class="text-green-700">{{ $team->captain->name }}</p>
                                <p class="text-green-600 text-sm">{{ $team->captain->email }}</p>
                                <p class="text-green-600 text-sm">Student ID: {{ $team->captain->student_id ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <form action="{{ route('admin.teams.remove-captain', $team->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm"
                                onclick="return confirm('Are you sure you want to remove this captain?')">
                                Remove Captain
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Students List -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold">Available Students ({{ $students->total() }})</h3>
                    </div>
                    
                    @if($students->count() > 0)
                        <div class="divide-y divide-gray-200">
                            @foreach($students as $student)
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                                {{ substr($student->name, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="text-lg font-semibold text-gray-900">{{ $student->name }}</h4>
                                                <p class="text-gray-600">{{ $student->email }}</p>
                                                <p class="text-gray-500 text-sm">Student ID: {{ $student->student_id ?? 'N/A' }}</p>
                                                
                                                <!-- Show if student is team member -->
                                                @if($team->members->contains($student->id))
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                                        Team Member
                                                    </span>
                                                @endif
                                                
                                                <!-- Show if student is registered for event -->
                                                @if($student->registrations->where('event_id', $team->event_id)->count() > 0)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1 ml-2">
                                                        Event Registered
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            @if($team->captain_id == $student->id)
                                                <span class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium bg-green-100 text-green-800">
                                                    Current Captain
                                                </span>
                                            @else
                                                <form action="{{ route('admin.teams.assign-captain', $team->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="captain_id" value="{{ $student->id }}">
                                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm"
                                                        onclick="return confirm('Are you sure you want to make {{ $student->name }} the captain of this team?')">
                                                        Make Captain
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $students->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="p-6 text-center text-gray-500">
                            <p>No students found matching your criteria.</p>
                            @if(request('search') || request('filter'))
                                <a href="{{ route('admin.teams.select-captain', $team->id) }}" class="text-blue-500 hover:text-blue-700 mt-2 inline-block">
                                    Clear filters to see all students
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
