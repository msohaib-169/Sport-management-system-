<?php $__env->startSection('content'); ?>
<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Events &amp; Schedules</h1>
                <p class="text-gray-600 mt-1">Manage events and quickly review recent match schedules</p>
            </div>
            <button onclick="openEventModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Event/Schedule
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Generated</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e($totalGenerated); ?></p>
                    </div>
                    <svg class="w-12 h-12 text-blue-100" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">With Predictions</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e($totalPredictions); ?></p>
                    </div>
                    <svg class="w-12 h-12 text-green-100" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Success Rate</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e($totalGenerated > 0 ? round(($totalPredictions / $totalGenerated) * 100) : 0); ?>%</p>
                    </div>
                    <svg class="w-12 h-12 text-purple-100" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <h3 class="text-red-900 font-semibold mb-2">Errors</h3>
                <ul class="text-red-700 text-sm list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <p class="text-green-700"><?php echo e(session('success')); ?></p>
                <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        <?php endif; ?>

        <!-- Events + Schedules (Combined) -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Events &amp; Schedules</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teams</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prediction</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Winner</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $schedule = $event->schedule;
                                $matchResult = $schedule?->matchResult;
                                $isCompleted = (bool) $matchResult;
                                $statusLabel = $isCompleted ? 'completed' : ($schedule?->status ?? $event->status ?? 'pending');

                                $winnerName = null;
                                if ($matchResult) {
                                    if ($matchResult->result_status === 'draw') {
                                        $winnerName = 'Draw';
                                    } elseif ($matchResult->winning_team === 1) {
                                        $winnerName = $event->team1?->name;
                                    } elseif ($matchResult->winning_team === 2) {
                                        $winnerName = $event->team2?->name;
                                    }
                                }
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm font-medium text-gray-900"><?php echo e($event->title); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo e($event->sport?->name ?? 'N/A'); ?></p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-900"><?php echo e($event->team1?->name ?? 'Team 1'); ?></span>
                                        <span class="text-xs text-gray-400">vs</span>
                                        <span class="text-sm text-gray-900"><?php echo e($event->team2?->name ?? 'Team 2'); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($event->prediction): ?>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold <?php echo e($event->prediction->predicted_winner == 1 ? 'text-green-600' : 'text-red-600'); ?>">
                                                <?php echo e($event->prediction->predicted_winner == 1 ? ($event->team1?->name ?? 'Team 1') : ($event->team2?->name ?? 'Team 2')); ?>

                                                (<?php echo e(round(($event->prediction->confidence_score ?? 0) * 100)); ?>%)
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">No prediction</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($schedule): ?>
                                        <div class="text-sm text-gray-900"><?php echo e($schedule->venue?->name ?? 'N/A'); ?></div>
                                        <div class="text-xs text-gray-500">
                                            <?php echo e($schedule->scheduled_date?->format('M d, Y') ?? 'TBD'); ?>

                                            <?php if($schedule->scheduled_time): ?>
                                                • <?php echo e(\Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->format('h:i A')); ?>

                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">Not scheduled</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-xs font-medium rounded-full <?php echo e($statusLabel === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($statusLabel === 'confirmed' ? 'bg-blue-100 text-blue-800' : ($statusLabel === 'ongoing' ? 'bg-purple-100 text-purple-800' : ($statusLabel === 'cancelled' ? 'bg-red-100 text-red-800' : ($statusLabel === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'))))); ?>">
                                        <?php echo e(ucfirst($statusLabel)); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($winnerName): ?>
                                        <span class="text-sm font-semibold text-gray-900"><?php echo e($winnerName); ?></span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="<?php echo e(route('admin.events.show', $event)); ?>"
                                           class="text-gray-700 hover:text-blue-600 transition-colors duration-150"
                                           title="View">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="<?php echo e(route('admin.events.edit', $event)); ?>"
                                           class="text-gray-700 hover:text-yellow-600 transition-colors duration-150"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <?php if($schedule): ?>
                                            <a href="<?php echo e(route('admin.schedules.show', $schedule)); ?>"
                                               class="text-gray-700 hover:text-indigo-600 transition-colors duration-150"
                                               title="View Schedule">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('admin.events.destroy', $event)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                    class="text-gray-700 hover:text-red-600 transition-colors duration-150"
                                                    title="Delete"
                                                    onclick="return confirm('Delete this event?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <p class="text-gray-500">No events created yet. <button onclick="openEventModal()" class="text-blue-600 hover:text-blue-900 font-medium">Create your first event</button></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($events->hasPages()): ?>
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <?php echo e($events->links()); ?>

                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Create Event + Schedule Modal - Medium Size & Compact Spacing -->
<div id="eventModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <!-- Compact Modal Header -->
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900">Create Event &amp; Schedule</h3>
            <button onclick="closeEventModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Form - Reduced padding and gaps -->
        <form id="eventScheduleForm" action="<?php echo e(route('admin.event-schedules.store')); ?>" method="POST" class="p-5 space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Step 1 -->
            <div id="es_step1" class="space-y-4">
                <div>
                    <label for="title" class="block text-xs font-medium text-gray-700 mb-1">
                        Event Name <span class="text-red-500">*</span>
                    </label>
                    <input id="title" name="title" type="text" required maxlength="255" placeholder="e.g., Semi Final - Football" class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <!-- Team 1 Selection -->
                    <div>
                        <label for="team1_id" class="block text-xs font-medium text-gray-700 mb-1">
                            Home Team <span class="text-red-500">*</span>
                        </label>
                        <select id="team1_id" name="team1_id" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" onchange="filterTeam2()">
                            <option value="">-- Select --</option>
                            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($team->id); ?>" data-sport="<?php echo e($team->sport_id); ?>">
                                    <?php echo e($team->name); ?> (<?php echo e($team->sport->name ?? 'N/A'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Team 2 Selection -->
                    <div>
                        <label for="team2_id" class="block text-xs font-medium text-gray-700 mb-1">
                            Away Team <span class="text-red-500">*</span>
                        </label>
                        <select id="team2_id" name="team2_id" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            <option value="">-- Select --</option>
                            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($team->id); ?>" data-sport="<?php echo e($team->sport_id); ?>">
                                    <?php echo e($team->name); ?> (<?php echo e($team->sport->name ?? 'N/A'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-0.5">Same sport</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="status" class="block text-xs font-medium text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            <option value="pending" selected>Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <!-- Venue -->
                    <div>
                        <label for="venue_id" class="block text-xs font-medium text-gray-700 mb-1">
                            Venue <span class="text-red-500">*</span>
                        </label>
                        <select id="venue_id" name="venue_id" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            <option value="">-- Select --</option>
                            <?php $__currentLoopData = $venues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($venue->id); ?>"><?php echo e($venue->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="scheduled_date" class="block text-xs font-medium text-gray-700 mb-1">
                            Date <span class="text-red-500">*</span>
                        </label>
                        <input id="scheduled_date" name="scheduled_date" type="date" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <p class="text-xs text-gray-500 mt-0.5">12:00 PM - 4:30 PM</p>
                    </div>
                    <div>
                        <label for="duration_minutes" class="block text-xs font-medium text-gray-700 mb-1">
                            Duration (min) <span class="text-red-500">*</span>
                        </label>
                        <input id="duration_minutes" name="duration_minutes" type="number" min="30" max="300" step="15" value="60" required class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-medium text-gray-700 mb-1">Notes</label>
                    <textarea id="notes" name="notes" rows="2" class="w-full px-3 py-1.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="Optional"></textarea>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="proceedToEventScheduleStep2()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md font-medium text-sm transition-colors">
                        Next: Time Slot →
                    </button>
                    <button type="button" onclick="closeEventModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1.5 rounded-md font-medium text-sm transition-colors">
                        Cancel
                    </button>
                </div>
            </div>

            <!-- Step 2 -->
            <div id="es_step2" class="space-y-4 hidden">
                <div>
                    <h4 class="text-sm font-semibold text-gray-700">Select Time Slot</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Available slots for venue &amp; date</p>
                </div>

                <input type="hidden" id="scheduled_time" name="scheduled_time" value="">

                <div id="es_slotsContainer" class="grid grid-cols-2 gap-2 max-h-56 overflow-y-auto">
                    <p class="col-span-2 text-gray-500 text-sm">Loading slots…</p>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="backToEventScheduleStep1()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1.5 rounded-md font-medium text-sm transition-colors">
                        ← Back
                    </button>
                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-gray px-3 py-1.5 rounded-md font-medium text-sm transition-colors">
                        Create Event
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEventModal() {
    document.getElementById('eventModal').classList.remove('hidden');
    document.getElementById('es_step1')?.classList.remove('hidden');
    document.getElementById('es_step2')?.classList.add('hidden');
}

function closeEventModal() {
    document.getElementById('eventModal').classList.add('hidden');
}

function filterTeam2() {
    const team1Select = document.getElementById('team1_id');
    const team2Select = document.getElementById('team2_id');
    const selectedTeam1 = team1Select.value;
    const selectedTeam1Sport = team1Select.options[team1Select.selectedIndex]?.dataset?.sport;

    // Reset team2 selection
    team2Select.value = '';

    // Show only teams from the same sport
    const team2Options = team2Select.querySelectorAll('option');
    team2Options.forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
        } else if (option.dataset.sport === selectedTeam1Sport && option.value !== selectedTeam1) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}

function proceedToEventScheduleStep2() {
    const title = document.getElementById('title')?.value;
    const team1Id = document.getElementById('team1_id')?.value;
    const team2Id = document.getElementById('team2_id')?.value;
    const venueId = document.getElementById('venue_id')?.value;
    const date = document.getElementById('scheduled_date')?.value;
    const durationMinutes = document.getElementById('duration_minutes')?.value;

    if (!title || !team1Id || !team2Id || !venueId || !date || !durationMinutes) {
        alert('Please fill all required fields first.');
        return;
    }

    document.getElementById('es_step1')?.classList.add('hidden');
    document.getElementById('es_step2')?.classList.remove('hidden');

    loadEventScheduleSlots();
}

function backToEventScheduleStep1() {
    document.getElementById('es_step2')?.classList.add('hidden');
    document.getElementById('es_step1')?.classList.remove('hidden');
}

function setSelectedSlot(timeValue) {
    document.getElementById('scheduled_time').value = timeValue;
}

function loadEventScheduleSlots() {
    const venueId = document.getElementById('venue_id')?.value;
    const date = document.getElementById('scheduled_date')?.value;
    const durationMinutes = document.getElementById('duration_minutes')?.value || 60;
    const container = document.getElementById('es_slotsContainer');

    if (!venueId || !date) {
        container.innerHTML = '<p class="col-span-2 text-red-600 text-sm">Please go back and select venue and date.</p>';
        return;
    }

    container.innerHTML = '<p class="col-span-2 text-gray-500 text-sm">⏳ Loading available slots…</p>';

    const url = `<?php echo e(route('admin.schedules.availableSlots')); ?>?venue_id=${encodeURIComponent(venueId)}&date=${encodeURIComponent(date)}&duration_minutes=${encodeURIComponent(durationMinutes)}`;

    fetch(url)
        .then((response) => {
            if (!response.ok) {
                return response.json().then((data) => {
                    throw new Error(data.message || 'Failed to load slots');
                });
            }
            return response.json();
        })
        .then((data) => {
            if (data.slots && data.slots.length > 0) {
                let html = '';
                data.slots.forEach((slot) => {
                    html += `
                        <label class="flex items-center gap-2 p-1.5 border border-green-200 rounded-md cursor-pointer hover:bg-green-50">
                            <input type="radio" name="slot_choice" value="${slot.time}" class="w-3.5 h-3.5 text-green-600" onchange="setSelectedSlot('${slot.time}')" required>
                            <span class="text-xs text-gray-700 font-medium">${slot.display}</span>
                        </label>
                    `;
                });
                container.innerHTML = html;

                // Default to the earliest available slot for faster scheduling.
                const firstSlot = data.slots[0];
                if (firstSlot) {
                    const firstRadio = container.querySelector(`input[name="slot_choice"][value="${firstSlot.time}"]`);
                    if (firstRadio) {
                        firstRadio.checked = true;
                    }
                    document.getElementById('scheduled_time').value = firstSlot.time;
                }
            } else {
                document.getElementById('scheduled_time').value = '';
                container.innerHTML = '<p class="col-span-2 text-orange-600 text-sm">No available slots for this date. Choose another date.</p>';
            }
        })
        .catch((error) => {
            container.innerHTML = `<p class="col-span-2 text-red-600 text-sm">${error.message}</p>`;
        });
}

// Close modal when clicking outside
document.getElementById('eventModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeEventModal();
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/events/index.blade.php ENDPATH**/ ?>