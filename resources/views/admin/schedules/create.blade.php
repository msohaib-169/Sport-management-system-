@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Schedule New Match</h2>
                    <a href="{{ route('admin.schedules.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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

                @if ($events->isEmpty())
                    <div class="mb-6 p-4 bg-yellow-100 border border-yellow-400 text-yellow-800 rounded">
                        <h4 class="font-bold mb-2">No Available Events</h4>
                        <p>All pending and approved events already have schedules. Please create or approve new events first.</p>
                    </div>
                @endif
                
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Match *</label>
                            <select id="event_id" class="w-full px-3 py-2 border {{ $errors->has('event_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="event_id" required>
                                <option value="">-- Select a Match --</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        @if($event->sport && $event->team1 && $event->team2)
                                            {{ $event->sport->name }} - {{ $event->team1->name }} vs {{ $event->team2->name }}
                                        @elseif($event->sport)
                                            {{ $event->sport->name }} (Team 1 TBD vs Team 2 TBD)
                                        @else
                                            Event #{{ $event->id }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Venue *</label>
                            <select id="venue_id" class="w-full px-3 py-2 border {{ $errors->has('venue_id') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="venue_id" required>
                                <option value="">-- Select a Venue --</option>
                                @foreach ($venues as $venue)
                                    <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                        {{ $venue->name }} - {{ $venue->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venue_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Match Date *</label>
                            <input type="date" id="scheduled_date" class="w-full px-3 py-2 border {{ $errors->has('scheduled_date') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="scheduled_date" value="{{ old('scheduled_date') }}" required>
                            @error('scheduled_date')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Start Time (12 PM - 4:30 PM) *</label>
                            <select id="scheduled_time" class="w-full px-3 py-2 border {{ $errors->has('scheduled_time') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="scheduled_time" required>
                                <option value="">-- Select Time Slot --</option>
                                <option value="12:00" {{ old('scheduled_time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="13:00" {{ old('scheduled_time') == '13:00' ? 'selected' : '' }}>01:00 PM</option>
                                <option value="14:00" {{ old('scheduled_time') == '14:00' ? 'selected' : '' }}>02:00 PM</option>
                                <option value="15:00" {{ old('scheduled_time') == '15:00' ? 'selected' : '' }}>03:00 PM</option>
                                <option value="16:00" {{ old('scheduled_time') == '16:00' ? 'selected' : '' }}>04:00 PM</option>
                            </select>
                            @error('scheduled_time')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Booked Slots Alert -->
                    <div id="booked_slots_alert" class="mb-6 p-4 bg-orange-100 border border-orange-400 text-orange-800 rounded hidden">
                        <h4 class="font-bold mb-2">Booked Time Slots on This Date:</h4>
                        <p id="booked_slots_text" class="text-sm"></p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Duration (minutes) *</label>
                        <input type="number" class="w-full px-3 py-2 border {{ $errors->has('duration_minutes') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-gray-900" name="duration_minutes" min="30" max="300" step="15" value="{{ old('duration_minutes', 120) }}" required>
                        <p class="text-gray-500 text-sm mt-1">Between 30 and 300 minutes (typical: 120 for most sports)</p>
                        @error('duration_minutes')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="notes" rows="4" placeholder="Any additional notes about this schedule...">{{ old('notes') }}</textarea>
                        @error('notes')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div class="flex gap-3 mb-6">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            Schedule Match
                        </button>
                        <a href="{{ route('admin.schedules.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Show booked slots when date or venue is selected
document.getElementById('scheduled_date').addEventListener('change', checkBookedSlots);
document.getElementById('venue_id').addEventListener('change', checkBookedSlots);

function checkBookedSlots() {
    const date = document.getElementById('scheduled_date').value;
    const venueId = document.getElementById('venue_id').value;
    const alert = document.getElementById('booked_slots_alert');
    const text = document.getElementById('booked_slots_text');
    
    if (!date || !venueId) {
        alert.classList.add('hidden');
        return;
    }
    
    // Fetch schedules for this date and venue
    fetch(`{{ route('admin.schedules.index') }}?date=${date}&venue_id=${venueId}`)
        .then(response => response.text())
        .then(html => {
            // Parse the response to find scheduled times
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const rows = doc.querySelectorAll('tbody tr');
            
            let bookedSlots = [];
            rows.forEach(row => {
                const dateCell = row.querySelector('td:nth-child(3)');
                if (dateCell && dateCell.textContent.includes(date.split('-')[2])) {
                    const timeCell = row.querySelector('td:nth-child(3)');
                    if (timeCell) {
                        const timeText = timeCell.textContent.trim();
                        if (timeText) {
                            bookedSlots.push(timeText);
                        }
                    }
                }
            });
            
            if (bookedSlots.length > 0) {
                text.textContent = bookedSlots.join(', ');
                alert.classList.remove('hidden');
            } else {
                alert.classList.add('hidden');
            }
        })
        .catch(error => console.log('Could not fetch booked slots'));
}
</script>
@endsection
