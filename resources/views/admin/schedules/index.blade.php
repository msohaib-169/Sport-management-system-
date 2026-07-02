@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Match Schedules</h2>
                    <div class="space-x-2">
                        <button onclick="openQuickScheduleModal()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            ⚡ Quick Schedule
                        </button>
                        <a href="{{ route('admin.schedules.create') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            + New Schedule
                        </a>
                    </div>
                </div>
                
                <!-- Search and Filter -->
                <div class="mb-6">
                    <form action="{{ route('admin.schedules.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <select name="venue_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Venues</option>
                                @foreach ($venues as $venue)
                                    <option value="{{ $venue->id }}" {{ request('venue_id') == $venue->id ? 'selected' : '' }}>
                                        {{ $venue->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded w-full">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
                
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <h4 class="font-bold mb-2">Error!</h4>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                <!-- Schedules Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Match</th>
                                <th class="py-3 px-6 text-left">Venue</th>
                                <th class="py-3 px-6 text-left">Date & Time</th>
                                <th class="py-3 px-6 text-left">Duration</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Result</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-black text-sm">
                            @forelse($schedules as $schedule)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-6 text-left">
                                        <div class="font-medium">{{ $schedule->event?->sport?->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $schedule->event?->team1?->name ?? 'Team 1' }} vs {{ $schedule->event?->team2?->name ?? 'Team 2' }}</div>
                                    </td>
                                    <td class="py-3 px-6 text-left">{{ $schedule->venue->name ?? 'N/A' }}</td>
                                    <td class="py-3 px-6 text-left">
                                        <div>{{ \Carbon\Carbon::parse($schedule->scheduled_date)->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $schedule->scheduled_time ? \Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->format('h:i A') : 'TBD' }}</div>
                                    </td>
                                    <td class="py-3 px-6 text-left">{{ $schedule->duration_minutes }} min</td>
                                    <td class="py-3 px-6 text-left">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                            ];
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$schedule->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($schedule->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        @if ($schedule->matchResult)
                                            @php
                                                $result = $schedule->matchResult;
                                                $team1Name = $schedule->event?->team1?->name ?? 'Team 1';
                                                $team2Name = $schedule->event?->team2?->name ?? 'Team 2';
                                            @endphp
                                            <div class="text-xs font-semibold text-gray-900">
                                                {{ $team1Name }} {{ $result->team1_score }} - {{ $result->team2_score }} {{ $team2Name }}
                                            </div>
                                            <div class="mt-1">
                                                @if ($result->result_status === 'draw')
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Draw</span>
                                                @elseif ($result->winning_team === 1)
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">{{ $team1Name }} Won</span>
                                                @elseif ($result->winning_team === 2)
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">{{ $team2Name }} Won</span>
                                                @else
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Recorded</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('admin.schedules.show', $schedule) }}" title="View" class="text-gray-700 hover:text-blue-600 transition-colors duration-150">
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.schedules.edit', $schedule) }}" title="Edit" class="text-gray-700 hover:text-yellow-600 transition-colors duration-150">
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            @if ($schedule->status === 'pending')
                                                <form action="{{ route('admin.schedules.confirm', $schedule) }}" method="POST" class="inline-block m-0 p-0">
                                                    @csrf
                                                    <button type="submit" title="Confirm" class="text-gray-700 hover:text-green-600 transition-colors duration-150" onclick="return confirm('Confirm this schedule?')">
                                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                            @php
                                                $hasEnded = false;
                                                if ($schedule->scheduled_time) {
                                                    $scheduleEndAt = \Carbon\Carbon::parse($schedule->scheduled_date->format('Y-m-d') . ' ' . $schedule->scheduled_time)
                                                        ->addMinutes((int) $schedule->duration_minutes);
                                                    $hasEnded = $scheduleEndAt->isPast();
                                                }
                                            @endphp
                                            @if (in_array($schedule->status, ['pending', 'confirmed']) && !$schedule->matchResult && $hasEnded)
                                                <form action="{{ route('admin.schedules.collectCompletedData', $schedule) }}" method="POST" class="inline-block m-0 p-0">
                                                    @csrf
                                                    <button type="submit" title="Collect Data" class="text-gray-700 hover:text-indigo-600 transition-colors duration-150" onclick="return confirm('Collect match and team data now?')">
                                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline-block m-0 p-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete" class="text-gray-700 hover:text-red-600 transition-colors duration-150" onclick="return confirm('Are you sure you want to delete this schedule?')">
                                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 px-6 text-center text-gray-500">No schedules found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($schedules->hasPages())
                    <div class="mt-6 flex justify-center">
                        {{ $schedules->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Schedule Modal -->
<div id="quickScheduleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50" onclick="if(event.target === this) closeQuickScheduleModal()">
    <div class="relative top-10 mx-auto p-6 border w-full max-w-md shadow-lg rounded-lg bg-white max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">⚡ Quick Schedule Match</h3>
            <button type="button" onclick="closeQuickScheduleModal()" class="text-gray-600 hover:text-gray-900 text-2xl leading-none">&times;</button>
        </div>

        <!-- Step 1: Select Event & Venue -->
        <div id="step1" class="step-content">
            <div class="mb-5">
                <label for="modal_event_id" class="block text-gray-700 text-sm font-bold mb-2">Select Match Event *</label>
                <select name="event_id" id="modal_event_id" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 bg-white" required>
                    <option value="">-- Choose Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">
                            @if($event->sport && $event->team1 && $event->team2)
                                {{ $event->sport->name }} - {{ $event->team1->name }} vs {{ $event->team2->name }}
                            @elseif($event->sport)
                                {{ $event->sport->name }} (Teams: TBD)
                            @else
                                Event #{{ $event->id }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @if($events->isEmpty())
                    <p class="text-xs text-orange-600 mt-1">No events available for scheduling. Create events first.</p>
                @else
                    <p class="text-xs text-gray-500 mt-1">Select the match event to be scheduled</p>
                @endif
            </div>

            <div class="mb-6">
                <label for="modal_venue_id" class="block text-gray-700 text-sm font-bold mb-2">Select Venue *</label>
                <select name="venue_id" id="modal_venue_id" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 bg-white" required>
                    <option value="">-- Choose Venue --</option>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Select the venue where match will be held</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeQuickScheduleModal()" class="px-4 py-2 bg-gray-400 hover:bg-gray-600 text-white rounded-md font-semibold transition">
                    Cancel
                </button>
                <button type="button" onclick="proceedToStep2()" class="px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-md font-semibold transition">
                    Check Availability →
                </button>
            </div>
        </div>

        <!-- Step 2: Select Date & Time Slot -->
        <div id="step2" class="step-content hidden">
            <form id="quickScheduleForm" method="POST" action="{{ route('admin.schedules.store') }}">
                @csrf

                <input type="hidden" name="event_id" id="form_event_id">
                <input type="hidden" name="venue_id" id="form_venue_id">

                <div class="mb-5">
                    <label for="modal_scheduled_date" class="block text-gray-700 text-sm font-bold mb-2">Match Date *</label>
                    <input type="date" name="scheduled_date" id="modal_scheduled_date" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" required onchange="loadAvailableSlots()">
                    <p class="text-xs text-gray-500 mt-1">Select date to check available time slots</p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Available Time Slots *</label>
                    <div id="slotsContainer" class="grid grid-cols-2 gap-2">
                        <p class="col-span-2 text-gray-500 text-sm">Select a date first to see available slots</p>
                    </div>
                    @error('scheduled_time')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>

                <div class="mb-6">
                    <label for="modal_duration" class="block text-gray-700 text-sm font-bold mb-2">Duration (Minutes)</label>
                    <input type="number" name="duration_minutes" id="modal_duration" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" value="120" min="30" max="300" step="15">
                    <p class="text-xs text-gray-500 mt-1">Match duration in minutes (default: 120)</p>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="backToStep1()" class="px-4 py-2 bg-gray-400 hover:bg-gray-600 text-white rounded-md font-semibold transition">
                        ← Back
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-500 hover:bg-green-700 text-white rounded-md font-semibold transition">
                        ✓ Create Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Schedule Completed Popup -->
<div id="completedScheduleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-24 mx-auto p-6 border w-full max-w-lg shadow-lg rounded-lg bg-white">
        <h3 class="text-xl font-bold text-gray-900 mb-2">Schedule is Completed</h3>
        <p class="text-gray-700 mb-5" id="completedScheduleMessage">
            The scheduled match time has ended. Collect the match result and both teams' member details now.
        </p>

        <div class="bg-gray-50 border border-gray-200 rounded-md p-3 mb-5">
            <p class="text-sm text-gray-700"><span class="font-semibold">Match:</span> <span id="completedScheduleMatch">-</span></p>
            <p class="text-sm text-gray-700"><span class="font-semibold">Ended At:</span> <span id="completedScheduleEndedAt">-</span></p>
        </div>

        <div class="flex justify-end gap-3">
            <button type="button" onclick="closeCompletedScheduleModal()" class="px-4 py-2 bg-gray-500 hover:bg-gray-700 text-white rounded-md font-semibold">
                Later
            </button>
            <button type="button" onclick="submitCollectCompletedData()" class="px-4 py-2 bg-blue-600 hover:bg-blue-800 text-white rounded-md font-semibold">
                Collect Match Result Data
            </button>
        </div>
    </div>
</div>

<form id="collectCompletedDataForm" method="POST" class="hidden">
    @csrf
</form>

<script>
function openQuickScheduleModal() {
    document.getElementById('quickScheduleModal').classList.remove('hidden');
    // Reset to step 1
    document.getElementById('step1').classList.remove('hidden');
    document.getElementById('step2').classList.add('hidden');
    // Clear fields
    document.getElementById('modal_event_id').value = '';
    document.getElementById('modal_venue_id').value = '';
    document.getElementById('modal_scheduled_date').value = '';
    document.getElementById('modal_duration').value = '120';
}

function closeQuickScheduleModal() {
    const modal = document.getElementById('quickScheduleModal');
    modal.classList.add('hidden');
}

function proceedToStep2() {
    const eventId = document.getElementById('modal_event_id').value;
    const venueId = document.getElementById('modal_venue_id').value;
    
    if (!eventId || !venueId) {
        alert('Please select both Event and Venue');
        return;
    }
    
    // Store values for later submission
    document.getElementById('form_event_id').value = eventId;
    document.getElementById('form_venue_id').value = venueId;
    
    // Move to step 2
    document.getElementById('step1').classList.add('hidden');
    document.getElementById('step2').classList.remove('hidden');
    
    // Focus on date field
    setTimeout(() => {
        document.getElementById('modal_scheduled_date').focus();
    }, 100);
}

function backToStep1() {
    document.getElementById('step1').classList.remove('hidden');
    document.getElementById('step2').classList.add('hidden');
}

function loadAvailableSlots() {
    const venueId = document.getElementById('form_venue_id').value;
    const date = document.getElementById('modal_scheduled_date').value;
    
    if (!venueId) {
        document.getElementById('slotsContainer').innerHTML = '<p class="col-span-2 text-red-500 text-sm">Please go back and select a venue</p>';
        return;
    }
    
    if (!date) {
        document.getElementById('slotsContainer').innerHTML = '<p class="col-span-2 text-gray-500 text-sm">Select a date first</p>';
        return;
    }
    
    const slotsContainer = document.getElementById('slotsContainer');
    slotsContainer.innerHTML = '<p class="col-span-2 text-gray-500 text-sm">⏳ Loading available slots...</p>';
    
    // Fetch available slots from server
    console.log('Fetching slots for venue:', venueId, 'date:', date);
    
    fetch(`/admin/schedules/available-slots?venue_id=${venueId}&date=${date}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Server error: ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Slots data received:', data);
            
            if (data.slots && data.slots.length > 0) {
                let html = '';
                data.slots.forEach(slot => {
                    html += `
                        <label class="flex items-center space-x-2 p-2 border border-green-300 rounded-md cursor-pointer hover:bg-green-50">
                            <input type="radio" name="scheduled_time" value="${slot.time}" class="w-4 h-4 text-green-500" required>
                            <span class="text-sm text-gray-700 font-medium">${slot.display}</span>
                        </label>
                    `;
                });
                slotsContainer.innerHTML = html;
            } else {
                slotsContainer.innerHTML = '<p class="col-span-2 text-orange-500 text-sm">⚠️ No available slots for this date. Choose another date.</p>';
            }
        })
        .catch(error => {
            console.error('Error loading slots:', error);
            slotsContainer.innerHTML = `<p class="col-span-2 text-red-500 text-sm">❌ ${error.message}</p>`;
        });
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('quickScheduleModal');
    if (modal && event.target === modal) {
        closeQuickScheduleModal();
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('quickScheduleModal');
    
    // ESC key to close modal
    if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
        closeQuickScheduleModal();
    }
    
    // ENTER key to submit form or proceed
    if (event.key === 'Enter' && modal && !modal.classList.contains('hidden')) {
        event.preventDefault();
        
        if (!document.getElementById('step2').classList.contains('hidden')) {
            // On step 2, submit the form
            const submitBtn = document.querySelector('#quickScheduleForm button[type="submit"]');
            if (submitBtn) {
                submitBtn.click();
            }
        } else {
            // On step 1, proceed to step 2
            proceedToStep2();
        }
    }
});

const completedScheduleCandidates = @json($completedScheduleCandidates);

const collectRouteTemplate = @json(route('admin.schedules.collectCompletedData', ['schedule' => '__SCHEDULE_ID__']));
const completedScheduleQueue = [];
let activeCompletedSchedule = null;

function scheduleExpiredMatchChecks() {
    if (!Array.isArray(completedScheduleCandidates) || completedScheduleCandidates.length === 0) {
        return;
    }

    const now = Date.now();

    completedScheduleCandidates.forEach((schedule) => {
        const endTimestamp = new Date(schedule.end_at_iso).getTime();
        const delay = endTimestamp - now;

        if (Number.isNaN(endTimestamp)) {
            return;
        }

        if (delay <= 0) {
            enqueueCompletedSchedule(schedule);
            return;
        }

        setTimeout(() => {
            enqueueCompletedSchedule(schedule);
        }, delay);
    });
}

function enqueueCompletedSchedule(schedule) {
    if (completedScheduleQueue.find((item) => item.id === schedule.id) || (activeCompletedSchedule && activeCompletedSchedule.id === schedule.id)) {
        return;
    }

    completedScheduleQueue.push(schedule);
    showNextCompletedSchedulePopup();
}

function showNextCompletedSchedulePopup() {
    if (activeCompletedSchedule || completedScheduleQueue.length === 0) {
        return;
    }

    activeCompletedSchedule = completedScheduleQueue.shift();
    document.getElementById('completedScheduleMatch').textContent = activeCompletedSchedule.match_name;
    document.getElementById('completedScheduleEndedAt').textContent = activeCompletedSchedule.end_at_display;
    document.getElementById('completedScheduleModal').classList.remove('hidden');
}

function closeCompletedScheduleModal() {
    document.getElementById('completedScheduleModal').classList.add('hidden');
    activeCompletedSchedule = null;
    showNextCompletedSchedulePopup();
}

function submitCollectCompletedData() {
    if (!activeCompletedSchedule) {
        return;
    }

    const form = document.getElementById('collectCompletedDataForm');
    form.action = collectRouteTemplate.replace('__SCHEDULE_ID__', activeCompletedSchedule.id);
    form.submit();
}

scheduleExpiredMatchChecks();
</script>
@endsection
