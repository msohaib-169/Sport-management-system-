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
    <div class="max-w-4xl mx-auto">
        <!-- Header with Back Button -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.events.index') }}" class="text-blue-600 hover:text-blue-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">{{ $event->title }}</h1>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Status Badge and Actions -->
        <div class="flex items-center justify-between mb-6">
            <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $event->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($event->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') }}">
                {{ ucfirst($event->status) }}
            </span>
            <div class="flex gap-3">
                <button onclick="openEditModal()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Edit Event
                </button>
                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors" onclick="return confirm('Delete this event?')">
                        Delete Event
                    </button>
                </form>
            </div>
        </div>

        <!-- Event Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Sport Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Sport</h3>
                <p class="text-xl font-bold text-gray-900">{{ $event->sport->name ?? 'N/A' }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $event->sport->type ?? 'N/A' }}</p>
            </div>

            <!-- Event Created -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Created</h3>
                <p class="text-xl font-bold text-gray-900">{{ $event->created_at->format('M d, Y') }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $event->created_at->diffForHumans() }}</p>
            </div>

            <!-- Admin Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Created By</h3>
                <p class="text-xl font-bold text-gray-900">{{ $event->creator->name ?? 'System' }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $event->creator->email ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Teams Comparison -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Teams</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Team 1 -->
                @if ($event->team1)
                    <div class="border-2 border-gray-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ $event->team1->name }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Members:</span>
                                <span class="font-semibold">{{ $event->team1->members()->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Captain:</span>
                                <span class="font-semibold">{{ $event->team1->captain->name ?? 'Not assigned' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">{{ ucfirst($event->team1->status) }}</span>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-gray-200 pt-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Players</h4>

                            @if($event->team1->members->isNotEmpty())
                                <ul class="space-y-2">
                                    @foreach($event->team1->members as $member)
                                        <li class="flex items-center justify-between px-3 py-2 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $member->user->name ?? $member->full_name }}</p>
                                                <p class="text-xs text-gray-500">{{ $member->department->name ?? 'No department' }}</p>
                                            </div>
                                            <span class="text-xs text-blue-600 uppercase tracking-wide">{{ $member->pivot->role }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-500">No players assigned to this team yet.</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="border-2 border-gray-200 rounded-lg p-4 text-center text-gray-500">
                        <p>No Team 1 assigned</p>
                    </div>
                @endif

                <!-- Team 2 -->
                @if ($event->team2)
                    <div class="border-2 border-gray-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ $event->team2->name }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Members:</span>
                                <span class="font-semibold">{{ $event->team2->members()->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Captain:</span>
                                <span class="font-semibold">{{ $event->team2->captain->name ?? 'Not assigned' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">{{ ucfirst($event->team2->status) }}</span>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-gray-200 pt-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Players</h4>

                            @if($event->team2->members->isNotEmpty())
                                <ul class="space-y-2">
                                    @foreach($event->team2->members as $member)
                                        <li class="flex items-center justify-between px-3 py-2 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $member->user->name ?? $member->full_name }}</p>
                                                <p class="text-xs text-gray-500">{{ $member->department->name ?? 'No department' }}</p>
                                            </div>
                                            <span class="text-xs text-green-600 uppercase tracking-wide">{{ $member->pivot->role }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-500">No players assigned to this team yet.</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="border-2 border-gray-200 rounded-lg p-4 text-center text-gray-500">
                        <p>No Team 2 assigned</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Prediction Section -->
        @if ($prediction)
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg border border-purple-200 shadow-md p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 7H7v6h6V7z"></path>
                    </svg>
                    Winner Prediction
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Probabilities -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-semibold text-gray-700 uppercase mb-3">Win Probabilities</h3>

                        <!-- Team 1 Probability -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $event->team1->name ?? 'Team 1' }}</span>
                                <span class="text-lg font-bold text-blue-600">{{ round($prediction->team1_win_probability * 100) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $prediction->team1_win_probability * 100 }}%"></div>
                            </div>
                        </div>

                        <!-- Team 2 Probability -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $event->team2->name ?? 'Team 2' }}</span>
                                <span class="text-lg font-bold text-green-600">{{ round($prediction->team2_win_probability * 100) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $prediction->team2_win_probability * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Prediction Stats -->
                    <div class="space-y-3">
                        <h3 class="text-sm font-semibold text-gray-700 uppercase mb-3">Prediction Details</h3>

                        <div class="bg-white rounded p-3 border border-gray-200">
                            <p class="text-xs text-gray-600 mb-1">Predicted Winner</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $prediction->predicted_winner == 1 ? $event->team1->name : $event->team2->name }}
                            </p>
                        </div>

                        <div class="bg-white rounded p-3 border border-gray-200">
                            <p class="text-xs text-gray-600 mb-1">Confidence Score</p>
                            <p class="text-lg font-bold text-purple-600">{{ round($prediction->confidence_score * 100) }}%</p>
                        </div>

                        <div class="bg-white rounded p-3 border border-gray-200">
                            <p class="text-xs text-gray-600 mb-1">Model Version</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $prediction->model_version ?? 'v1.0' }}</p>
                        </div>

                        <p class="text-xs text-gray-500 mt-2">Last updated: {{ $prediction->updated_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Re-predict Button -->
                <div class="text-center mt-6">
                    <form action="{{ route('admin.events.predict-winner', $event) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            Re-predict Winner
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center mb-6">
                <p class="text-yellow-800 font-medium mb-3">No prediction generated yet</p>
                <form action="{{ route('admin.events.predict-winner', $event) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Generate Prediction
                    </button>
                </form>
            </div>
        @endif

        <!-- Description -->
        @if ($event->description)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Description</h3>
                <p class="text-gray-700">{{ $event->description }}</p>
            </div>
        @endif

        <!-- Schedules for this Event -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-lg font-bold text-gray-900">Schedules</h3>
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

<!-- Edit Event Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-96 overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Edit Event</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Form -->
        <form action="{{ route('admin.events.update', $event) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <!-- Event Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Event Title</label>
                <input type="text" id="title" name="title" value="{{ $event->title }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Event title">
            </div>

            <!-- Event Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="pending" {{ $event->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $event->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="ongoing" {{ $event->status === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ $event->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $event->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Event description">{{ $event->description }}</textarea>
            </div>

            <!-- Team 1 -->
            <div>
                <label for="team1_id" class="block text-sm font-medium text-gray-700 mb-2">Team 1</label>
                <input type="hidden" name="team1_id" value="{{ $event->team1_id }}">
                <input type="text" value="{{ $event->team1->name ?? 'N/A' }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                <p class="text-xs text-gray-500 mt-1">Cannot change teams after event creation</p>
            </div>

            <!-- Team 2 -->
            <div>
                <label for="team2_id" class="block text-sm font-medium text-gray-700 mb-2">Team 2</label>
                <input type="hidden" name="team2_id" value="{{ $event->team2_id }}">
                <input type="text" value="{{ $event->team2->name ?? 'N/A' }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                <p class="text-xs text-gray-500 mt-1">Cannot change teams after event creation</p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col gap-3 pt-4 border-t border-gray-200">
                <!-- Primary Actions -->
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Save Changes
                    </button>
                    <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        Cancel
                    </button>
                </div>

                <!-- Additional Actions -->
                <div class="border-t border-gray-200 pt-3 mt-2">
                    <p class="text-xs text-gray-600 mb-3 font-semibold uppercase">More Options</p>
                    <div class="flex gap-2">
                        <button type="button" onclick="openDeleteConfirmation()" class="flex-1 bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-lg font-medium text-sm transition-colors border border-red-200">
                            Delete Event
                        </button>
                        <button type="button" onclick="closeEditModal(); document.forms[0].scrollIntoView();" class="flex-1 bg-purple-50 hover:bg-purple-100 text-purple-700 px-3 py-2 rounded-lg font-medium text-sm transition-colors border border-purple-200">
                            View Details
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <!-- Modal Header -->
        <div class="bg-white flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                Delete Event
            </h3>
            <button onclick="closeDeleteConfirmation()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <p class="text-gray-700 mb-2">Are you sure you want to delete this event?</p>
            <p class="text-sm text-gray-600">
                <strong>{{ $event->title }}</strong> ({{ $event->team1->name ?? 'Team 1' }} vs {{ $event->team2->name ?? 'Team 2' }})
            </p>
            <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-3">
                <p class="text-xs text-red-700">
                    <strong>Warning:</strong> This action cannot be undone. The event and all associated predictions and schedules will be permanently deleted.
                </p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex gap-3 p-6 border-t border-gray-200 bg-gray-50">
            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Yes, Delete Event
                </button>
            </form>
            <button type="button" onclick="closeDeleteConfirmation()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
function openEditModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    closeDeleteConfirmation();
}

function openDeleteConfirmation() {
    document.getElementById('deleteConfirmationModal').classList.remove('hidden');
}

function closeDeleteConfirmation() {
    document.getElementById('deleteConfirmationModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('editModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

document.getElementById('deleteConfirmationModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteConfirmation();
    }
});
</script>
@endsection
