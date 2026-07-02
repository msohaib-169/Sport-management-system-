<?php $__env->startSection('title', 'Data Collection'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Data Collection</h1>
                    <p class="mt-1 text-sm text-gray-600">Select an event and collect match and player performance data for ML training</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="<?php echo e(route('admin.data-collection.download-db', 'match')); ?>"
                       class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Match
                    </a>
                    <a href="<?php echo e(route('admin.data-collection.download-db', 'players')); ?>"
                       class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Players
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-8">

            <!-- Step 0: Event Selection -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Select an Event</h2>
                    <p class="mt-1 text-sm text-gray-600">Choose an event to collect data for</p>
                </div>
                <div class="p-6">
                    <?php if($events->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer event-card"
                                     data-event-id="<?php echo e($event->id); ?>"
                                     onclick="selectEvent(<?php echo e($event->id); ?>)">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h3 class="text-md font-medium text-gray-900"><?php echo e($event->title); ?></h3>
                                            <p class="mt-1 text-sm text-gray-600"><?php echo e($event->sport->name ?? 'Unknown Sport'); ?></p>
                                            <div class="mt-2 text-xs text-gray-500">
                                                <p><strong>Team 1:</strong> <?php echo e($event->team1->name ?? 'N/A'); ?></p>
                                                <p><strong>Team 2:</strong> <?php echo e($event->team2->name ?? 'N/A'); ?></p>
                                            </div>
                                            <p class="mt-2 text-xs text-gray-400">Created: <?php echo e($event->created_at->format('M d, Y')); ?></p>
                                        </div>
                                        <input type="radio" name="event" value="<?php echo e($event->id); ?>" id="event_<?php echo e($event->id); ?>"
                                               class="mt-1 event-radio" onchange="selectEvent(<?php echo e($event->id); ?>)">
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="mt-4 text-gray-600">No events available. Please create an event first.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Data Collection (Match + Players) -->
            <div class="bg-white shadow rounded-lg" id="matchSection" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Match/Player Data</h2>
                </div>
                <div class="p-6">
                    <!-- Match Data Status Alert -->
                    <div id="matchStatusAlert" class="mb-6 p-4 rounded-lg text-sm" style="display: none;">
                        <!-- This will be filled by JavaScript -->
                    </div>

                    <form id="allDataForm" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" id="event_id" name="event_id">
                        <input type="hidden" id="sport" name="sport">
                        <input type="hidden" id="event_date" name="event_date">
                        <input type="hidden" id="winner_id" name="winner_id" value="1">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="team1_name" class="block text-sm font-medium text-gray-700">Team 1</label>
                                <input type="text" id="team1_name" name="team1_name" readonly
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-100">
                            </div>
                            <div>
                                <label for="team2_name" class="block text-sm font-medium text-gray-700">Team 2</label>
                                <input type="text" id="team2_name" name="team2_name" readonly
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-100">
                            </div>

                            <!-- Dynamic model parameters -->
                            <div class="md:col-span-2">
                                <h3 class="text-sm font-semibold text-gray-900 mb-2">Model Parameters (used in ML dataset)</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <h4 class="text-sm font-semibold text-gray-800 mb-3">Team 1 Parameters</h4>
                                        <div id="team1Params" class="space-y-3"></div>
                                    </div>
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <h4 class="text-sm font-semibold text-gray-800 mb-3">Team 2 Parameters</h4>
                                        <div id="team2Params" class="space-y-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Players -->
                        <div class="pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Players Data</h3>
                            <p class="text-sm text-gray-600 mt-1">Collect metrics for players of both teams.</p>
                        </div>

                        <input type="hidden" id="players_event_id" name="event_id">

                        <div>
                            <h3 class="text-md font-medium text-gray-900 mb-4">Team 1 Players</h3>
                            <div id="team1Players" class="overflow-x-auto">
                                <table class="min-w-full border-collapse">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Player ID</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Name</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Recent Form (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Career Rating (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Fitness (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Consistency (0-100)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="team1PlayerList"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h3 class="text-md font-medium text-gray-900 mb-4">Team 2 Players</h3>
                            <div id="team2Players" class="overflow-x-auto">
                                <table class="min-w-full border-collapse">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Player ID</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Name</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Recent Form (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Career Rating (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Fitness (0-100)</th>
                                            <th class="border px-3 py-2 text-left text-xs font-medium text-gray-700">Consistency (0-100)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="team2PlayerList"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit" id="saveAllBtn"
                                    class="inline-flex items-center px-5 py-2.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-gray bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Save Dataset (Match + Players)
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Step 3: Best Players Recommendation -->
            <div class="bg-white shadow rounded-lg" id="bestPlayersSection" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Top Performing Players from This Event</h2>
                    <p class="mt-1 text-sm text-gray-600">Based on collected performance data</p>
                </div>
                <div class="p-6">
                    <div id="bestPlayersList" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Best players will be listed here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentEventData = null;
let currentDatasetSchema = null;

function selectEvent(eventId) {
    // Mark selected
    document.querySelectorAll('.event-card').forEach(card => {
        card.classList.remove('border-indigo-500', 'bg-indigo-50');
        card.classList.add('border-gray-200');
    });
    document.querySelector(`[data-event-id="${eventId}"]`).classList.remove('border-gray-200');
    document.querySelector(`[data-event-id="${eventId}"]`).classList.add('border-indigo-500', 'bg-indigo-50');

    // Fetch event details
    fetch(`<?php echo e(route('admin.data-collection.event-details', '')); ?>/${eventId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentEventData = data.event;
                currentDatasetSchema = data.event.dataset_schema || null;
                
                // Populate form fields
                document.getElementById('event_id').value = eventId;
                document.getElementById('players_event_id').value = eventId;
                document.getElementById('team1_name').value = data.event.team1_name;
                document.getElementById('team2_name').value = data.event.team2_name;
                document.getElementById('sport').value = data.event.sport;
                document.getElementById('winner_id').value = data.event.saved_match_data?.winner_id ?? 1;
                document.getElementById('event_date').value = data.event.saved_match_data?.event_date ?? new Date().toISOString().slice(0, 10);

                // Render parameter inputs based on backend schema
                renderTeamParameterInputs();

                // Load team players into tables
                loadTeamPlayers(1, data.event.team1_members, data.event.saved_players?.team1 || []);
                loadTeamPlayers(2, data.event.team2_members, data.event.saved_players?.team2 || []);

                // Show match status if already collected
                const statusAlert = document.getElementById('matchStatusAlert');
                if (data.event.match_data_collected) {
                    statusAlert.innerHTML = `
                        <div class="bg-green-50 border border-green-200 text-green-800 rounded">
                            <strong>✓ Match Data Already Collected</strong><br>
                            Winner: ${
                                (data.event.saved_match_data?.winner_id ?? data.event.match_result?.winning_team) === 1
                                    ? data.event.team1_name
                                    : data.event.team2_name
                            }<br>
                            Saved data has been loaded into the form.
                        </div>
                    `;
                    statusAlert.style.display = 'block';
                } else {
                    statusAlert.innerHTML = '';
                    statusAlert.style.display = 'none';
                }

                // Show match section
                document.getElementById('matchSection').style.display = 'block';
                document.getElementById('matchSection').scrollIntoView({ behavior: 'smooth' });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load event details');
        });
}

function loadTeamPlayers(teamNumber, members, savedPlayers = []) {
    const tableBody = teamNumber === 1 ? 
        document.getElementById('team1PlayerList') : 
        document.getElementById('team2PlayerList');
    
    tableBody.innerHTML = '';

    if (!members || members.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="6" class="border px-3 py-2 text-center text-gray-500">No players found for this team</td></tr>`;
        return;
    }

    members.forEach((member, index) => {
        const savedPlayer = savedPlayers.find((player) => String(player.player_id) === String(member.id)) || {};
        const row = document.createElement('tr');
        row.className = 'border-t hover:bg-gray-50';
        row.innerHTML = `
            <td class="border px-3 py-2">
                <input type="hidden" name="team${teamNumber}_players[${index}][player_id]" value="${member.id}">
                <span class="text-sm font-medium text-gray-900">${member.id}</span>
            </td>
            <td class="border px-3 py-2">
                <input type="hidden" name="team${teamNumber}_players[${index}][name]" value="${member.name}">
                <span class="text-sm text-gray-900">${member.name}</span>
            </td>
            <td class="border px-3 py-2">
                <input type="number" name="team${teamNumber}_players[${index}][recent_form_score]" 
                       min="0" max="1" step="0.01" required placeholder="0-1"
                       value="${savedPlayer.recent_form_score ?? ''}"
                       class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </td>
            <td class="border px-3 py-2">
                <input type="number" name="team${teamNumber}_players[${index}][career_rating]" 
                       min="0" max="1" step="0.01" required placeholder="0-1"
                       value="${savedPlayer.career_rating ?? ''}"
                       class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </td>
            <td class="border px-3 py-2">
                <input type="number" name="team${teamNumber}_players[${index}][fitness_score]" 
                       min="0" max="1" step="0.01" required placeholder="0-1"
                       value="${savedPlayer.fitness_score ?? ''}"
                       class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </td>
            <td class="border px-3 py-2">
                <input type="number" name="team${teamNumber}_players[${index}][consistency_score]" 
                       min="0" max="1" step="0.01" required placeholder="0-1"
                       value="${savedPlayer.consistency_score ?? ''}"
                       class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function renderTeamParameterInputs() {
    const team1Container = document.getElementById('team1Params');
    const team2Container = document.getElementById('team2Params');

    if (!team1Container || !team2Container) return;

    const params = currentDatasetSchema?.match_team_parameters || [];
    if (!Array.isArray(params) || params.length === 0) {
        team1Container.innerHTML = '<p class="text-xs text-gray-500">No parameters defined.</p>';
        team2Container.innerHTML = '<p class="text-xs text-gray-500">No parameters defined.</p>';
        return;
    }

    team1Container.innerHTML = '';
    team2Container.innerHTML = '';
    const savedMatchData = currentEventData?.saved_match_data || null;

    params.forEach((p) => {
        const common = `
            <label class="block text-xs font-medium text-gray-700 mb-1">${p.label}</label>
            <input
                type="${p.type || 'number'}"
                step="${p.step || '0.01'}"
                min="${p.min ?? ''}"
                max="${p.max ?? ''}"
                value=""
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 text-sm"
            />
        `;

        const wrap1 = document.createElement('div');
        wrap1.innerHTML = common;
        const input1 = wrap1.querySelector('input');
        input1.setAttribute('name', `team1_params[${p.key}]`);
        input1.value = savedMatchData?.team1_params?.[p.key] ?? p.default ?? '';
        team1Container.appendChild(wrap1);

        const wrap2 = document.createElement('div');
        wrap2.innerHTML = common;
        const input2 = wrap2.querySelector('input');
        input2.setAttribute('name', `team2_params[${p.key}]`);
        input2.value = savedMatchData?.team2_params?.[p.key] ?? p.default ?? '';
        team2Container.appendChild(wrap2);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Save all data in one request
    document.getElementById('allDataForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        // Extract team params into nested objects
        const team1_params = {};
        const team2_params = {};
        for (const [k, v] of formData.entries()) {
            const m1 = k.match(/^team1_params\[(.+)\]$/);
            if (m1) team1_params[m1[1]] = parseFloat(v);
            const m2 = k.match(/^team2_params\[(.+)\]$/);
            if (m2) team2_params[m2[1]] = parseFloat(v);
        }

        // Extract players arrays from form fields
        const team1_players = [];
        const team2_players = [];
        for (const [k, v] of formData.entries()) {
            let m = k.match(/^team1_players\[(\d+)\]\[(\w+)\]$/);
            if (m) {
                const idx = parseInt(m[1], 10);
                const field = m[2];
                if (!team1_players[idx]) team1_players[idx] = {};
                team1_players[idx][field] = (field === 'player_id' || field === 'name') ? v : parseFloat(v);
                continue;
            }
            m = k.match(/^team2_players\[(\d+)\]\[(\w+)\]$/);
            if (m) {
                const idx = parseInt(m[1], 10);
                const field = m[2];
                if (!team2_players[idx]) team2_players[idx] = {};
                team2_players[idx][field] = (field === 'player_id' || field === 'name') ? v : parseFloat(v);
            }
        }

        const payload = {
            event_id: data.event_id,
            team1_name: data.team1_name,
            team2_name: data.team2_name,
            winner_id: parseInt(data.winner_id, 10),
            event_date: data.event_date,
            sport: data.sport,
            team1_params,
            team2_params,
            team1_players: team1_players.filter(Boolean),
            team2_players: team2_players.filter(Boolean),
        };

        fetch('<?php echo e(route("admin.data-collection.store-all")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('✓ Dataset saved successfully!');
                loadBestPlayers(payload.event_id);
            } else {
                alert('Error: ' + (result.message || 'Failed to save data'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while saving data.');
        });
    });

    function loadBestPlayers(eventId) {
        fetch(`<?php echo e(route('admin.data-collection.best-players', '')); ?>/${eventId}`)
            .then(response => response.json())
            .then(data => {
                const playersList = document.getElementById('bestPlayersList');
                playersList.innerHTML = '';

                if (data.success && data.players.length > 0) {
                    data.players.forEach((player, index) => {
                        const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '⭐';
                        const html = `
                            <div class="border border-gray-200 rounded-lg p-4 bg-gradient-to-br from-indigo-50 to-blue-50">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="text-md font-bold text-gray-900">${medal} ${player.name}</h3>
                                        <p class="text-sm text-gray-600">ID: ${player.player_id}</p>
                                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                                            <div class="bg-white p-2 rounded">
                                                <span class="text-gray-600">Form:</span> <strong>${player.recent_form_score}</strong>
                                            </div>
                                            <div class="bg-white p-2 rounded">
                                                <span class="text-gray-600">Career:</span> <strong>${player.career_rating}</strong>
                                            </div>
                                            <div class="bg-white p-2 rounded">
                                                <span class="text-gray-600">Fitness:</span> <strong>${player.fitness_score}</strong>
                                            </div>
                                            <div class="bg-white p-2 rounded">
                                                <span class="text-gray-600">Consistency:</span> <strong>${player.consistency_score}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right ml-4">
                                        <div class="text-2xl font-bold text-indigo-600">${player.overall_rating}</div>
                                        <div class="text-xs text-gray-600">Overall Rating</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        playersList.insertAdjacentHTML('beforeend', html);
                    });

                    document.getElementById('bestPlayersSection').style.display = 'block';
                    document.getElementById('bestPlayersSection').scrollIntoView({ behavior: 'smooth' });
                } else {
                    // Show message if no players
                    playersList.innerHTML = '<p class="text-gray-600 text-center col-span-2">No player data available yet.</p>';
                }
            })
            .catch(error => {
                console.error('Error loading best players:', error);
            });
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/data-collection/index.blade.php ENDPATH**/ ?>