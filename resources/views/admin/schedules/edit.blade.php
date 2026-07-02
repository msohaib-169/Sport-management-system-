@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Edit Schedule</h2>
                    <a href="{{ route('admin.schedules.show', $schedule) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        ← Back
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <h4 class="font-bold mb-2">Validation Errors!</h4>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Event *</label>
                            @php
                                $eventName = 'Event not found';
                                if($schedule->event) {
                                    if($schedule->event->sport && $schedule->event->team1 && $schedule->event->team2) {
                                        $eventName = $schedule->event->sport->name . ' - ' . $schedule->event->team1->name . ' vs ' . $schedule->event->team2->name;
                                    } elseif($schedule->event->sport) {
                                        $eventName = $schedule->event->sport->name . ' (Teams: TBD)';
                                    } else {
                                        $eventName = 'Event #' . $schedule->event->id;
                                    }
                                }
                            @endphp
                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 bg-gray-100" readonly value="{{ $eventName }}">
                            <p class="text-gray-600 text-xs mt-1">Event cannot be changed (unique constraint)</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Venue *</label>
                            <select class="w-full px-3 py-2 border {{ $errors->has('venue_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="venue_id" required>
                                <option value="">-- Select a Venue --</option>
                                @foreach ($venues as $venue)
                                    <option value="{{ $venue->id }}" {{ old('venue_id', $schedule->venue_id) == $venue->id ? 'selected' : '' }}>
                                        {{ $venue->name }} - {{ $venue->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venue_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Team Selection Section -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Team 1 (Optional)</label>
                            <select class="w-full px-3 py-2 border {{ $errors->has('team1_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="team1_id">
                                <option value="">-- Select Team 1 --</option>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team1_id', $schedule->event?->team1_id) == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }} ({{ $team->sport?->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('team1_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Team 2 (Optional)</label>
                            <select class="w-full px-3 py-2 border {{ $errors->has('team2_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="team2_id">
                                <option value="">-- Select Team 2 --</option>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team2_id', $schedule->event?->team2_id) == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }} ({{ $team->sport?->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('team2_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Match Date *</label>
                            <input type="date" class="w-full px-3 py-2 border {{ $errors->has('scheduled_date') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="scheduled_date" value="{{ old('scheduled_date') ?: \Carbon\Carbon::parse($schedule->scheduled_date)->format('Y-m-d') }}" required>
                            @error('scheduled_date')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Start Time *</label>
                            <input type="time" class="w-full px-3 py-2 border {{ $errors->has('scheduled_time') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="scheduled_time" value="{{ old('scheduled_time', $schedule->scheduled_time) }}" required>
                            @error('scheduled_time')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Duration (minutes) *</label>
                            <input type="number" class="w-full px-3 py-2 border {{ $errors->has('duration_minutes') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="duration_minutes" min="30" max="300" step="15" value="{{ old('duration_minutes', $schedule->duration_minutes) }}" required>
                            @error('duration_minutes')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status *</label>
                            <select class="w-full px-3 py-2 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="status" required>
                                <option value="pending" {{ old('status', $schedule->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ old('status', $schedule->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ old('status', $schedule->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ old('status', $schedule->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea class="w-full px-3 py-2 border {{ $errors->has('notes') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="notes" rows="4">{{ old('notes', $schedule->notes) }}</textarea>
                        @error('notes')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div class="flex gap-3 mb-8">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            Update Schedule
                        </button>
                        <a href="{{ route('admin.schedules.show', $schedule) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="mt-8 bg-red-50 overflow-hidden shadow-sm sm:rounded-lg border-2 border-red-200">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-bold text-red-800 mb-4">⚠️ Danger Zone</h3>
                <p class="text-gray-700 mb-4">Deleting a schedule cannot be undone.</p>
                <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Are you absolutely sure you want to delete this schedule?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded">
                        🗑️ Delete Schedule
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
