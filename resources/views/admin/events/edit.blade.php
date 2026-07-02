@extends('layouts.app')

@section('content')
@php
    $eventSchedules = \App\Models\Schedule::query()
        ->with(['venue', 'matchResult'])
        ->where('event_id', $event->id)
        ->latest()
        ->get();
@endphp
<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Header with Back Button -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.events.show', $event) }}" class="text-blue-600 hover:text-blue-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Event</h1>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <h3 class="text-red-900 font-semibold mb-2">Validation Errors</h3>
                <ul class="text-red-700 text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.events.update', $event) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Title -->
                <div class="form-group">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Event Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g., Team A vs Team B">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Team 1 Selection -->
                <div class="form-group">
                    <label for="team1_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Team 1 <span class="text-red-500">*</span>
                    </label>
                    <select id="team1_id" name="team1_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Select Team 1 --</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team1_id', $event->team1_id) == $team->id ? 'selected' : '' }}>
                                {{ $team->name }} ({{ $team->members()->count() }} members)
                            </option>
                        @endforeach
                    </select>
                    @error('team1_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Team 2 Selection -->
                <div class="form-group">
                    <label for="team2_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Team 2 <span class="text-red-500">*</span>
                    </label>
                    <select id="team2_id" name="team2_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Select Team 2 --</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team2_id', $event->team2_id) == $team->id ? 'selected' : '' }}>
                                {{ $team->name }} ({{ $team->members()->count() }} members)
                            </option>
                        @endforeach
                    </select>
                    @error('team2_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Selection -->
                <div class="form-group">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="pending" {{ old('status', $event->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status', $event->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="ongoing" {{ old('status', $event->status) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter event description...">{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Event Info Display -->
                <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm text-gray-600">
                    <p><strong>Sport:</strong> {{ $event->sport->name ?? 'N/A' }}</p>
                    <p><strong>Created:</strong> {{ $event->created_at->format('M d, Y g:i A') }}</p>
                    <p><strong>Updated:</strong> {{ $event->updated_at->format('M d, Y g:i A') }}</p>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Save Changes
                    </button>
                    <a href="{{ route('admin.events.show', $event) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-medium transition-colors">
                        Cancel
                    </a>
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline ml-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium transition-colors" onclick="return confirm('Delete this event?')">
                            Delete
                        </button>
                    </form>
                </div>
            </form>
        </div>

        <!-- Schedules for this Event -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="text-lg font-bold text-gray-900">Schedules for this event</h2>
                <a href="{{ route('admin.schedules.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-900">View all</a>
            </div>

            @if ($eventSchedules->isEmpty())
                <p class="text-gray-600">No schedules created for this event yet.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Create Schedule
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date &amp; Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Result</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($eventSchedules as $schedule)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $schedule->venue?->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $schedule->scheduled_date ? \Carbon\Carbon::parse($schedule->scheduled_date)->format('M d, Y') : 'TBD' }}
                                        <div class="text-xs text-gray-500">
                                            {{ $schedule->scheduled_time ? \Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->format('h:i A') : 'TBD' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $schedule->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($schedule->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : ($schedule->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) }}">
                                            {{ ucfirst($schedule->status ?? 'unknown') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if ($schedule->matchResult)
                                            {{ $schedule->matchResult->team1_score }} - {{ $schedule->matchResult->team2_score }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium space-x-3">
                                        <a href="{{ route('admin.schedules.show', $schedule) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
