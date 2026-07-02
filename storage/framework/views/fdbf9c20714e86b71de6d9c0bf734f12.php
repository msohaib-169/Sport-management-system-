<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Create New Team</h2>
            <a href="<?php echo e(route('admin.teams.index')); ?>" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
               ← Back to Teams
            </a>
        </div>

        <!-- Error Messages -->
        <?php if($errors->any()): ?>
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <h3 class="font-semibold text-red-900 mb-2">Please fix the following errors:</h3>
                <ul class="list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="text-red-700 text-sm"><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form Container -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <form action="<?php echo e(route('admin.teams.store')); ?>" method="POST" id="teamForm">
                <?php echo csrf_field(); ?>

                <!-- Team Type Selection -->
                <div class="mb-8">
                    <label class="block text-lg font-semibold text-gray-900 mb-4">
                        Select Team Type <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Individual Option -->
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition <?php echo e(old('team_type') == 'individual' ? 'border-blue-500 bg-blue-50' : ''); ?>" id="individual-label">
                            <input type="radio" name="team_type" value="individual" class="w-5 h-5 text-blue-600 mr-4" id="type_individual" required <?php echo e(old('team_type') == 'individual' ? 'checked' : ''); ?>>
                            <div>
                                <span class="text-base font-semibold text-gray-900">Individual Sports</span>
                                <p class="text-sm text-gray-600">Single or small-team events based on sport rules</p>
                            </div>
                        </label>
                        <!-- Team Option -->
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:border-green-500 hover:bg-green-50 cursor-pointer transition <?php echo e(old('team_type') == 'team' ? 'border-green-500 bg-green-50' : ''); ?>" id="team-label">
                            <input type="radio" name="team_type" value="team" class="w-5 h-5 text-green-600 mr-4" id="type_team" required <?php echo e(old('team_type') == 'team' ? 'checked' : ''); ?>>
                            <div>
                                <span class="text-base font-semibold text-gray-900">Team Sports</span>
                                <p class="text-sm text-gray-600">Multiple Player competitions</p>
                            </div>
                        </label>
                    </div>
                    <?php $__errorArgs = ['team_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Sport Selection -->
                <div class="mb-6">
                    <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Sport <span class="text-red-500">*</span>
                    </label>
                    <div id="sportsContainer" class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                        <p class="text-sm text-gray-600">Select a team type above to view available sports</p>
                    </div>
                    <?php $__errorArgs = ['sport_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <input type="hidden" name="sport_id" id="sport_id" value="<?php echo e(old('sport_id')); ?>">
                    <p class="mt-2 text-xs text-gray-500">Select a sport to display approved players for that sport</p>
                </div>

                <!-- Athletics Sports Section (Multiple Selection) -->
                <div id="athleticsSection" style="display: none;" class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">🏃 Selected Athletics Sports</h3>
                    <div id="athleticsSportsDiv" class="space-y-6">
                        <!-- Each selected athletics sport will be added here as a separate div -->
                    </div>
                </div>

                <!-- Team Name, Max Players, and Created By -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Team Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Team Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" 
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                               placeholder="Enter unique team name" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Max Players -->
                    <div>
                        <label for="max_players" class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Players <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="max_players" id="max_players" value="<?php echo e(old('max_players', 1)); ?>" 
                                   class="flex-1 border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   min="1" max="50" required>
                            <span class="text-xs text-gray-500 w-32" id="max-players-hint">Individual: 1 player</span>
                        </div>
                        <?php $__errorArgs = ['max_players'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                </div>

                <!-- Approved Students Section -->
                <div id="membersSection" style="display: none;">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Team Members</h3>
                        <div class="p-4 mb-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <p class="text-sm text-blue-900">
                                <i class="fas fa-info-circle mr-2"></i>
                                These students have been approved for registration. You can select up to the maximum number of players.
                            </p>
                        </div>
                        
                        <div id="membersGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                            <!-- Members will be populated here via JavaScript -->
                        </div>

                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg">
                            <div class="space-x-2">
                                <button type="button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm" id="select-all">
                                    Select All
                                </button>
                                <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm" id="clear-all">
                                    Clear All
                                </button>
                            </div>
                            <div class="text-sm text-gray-600">
                                Selected: <span id="selected-count" class="font-semibold">0</span> / <span id="max-count">1</span>
                            </div>
                        </div>
                        <?php $__errorArgs = ['members'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Captain Selection -->
                <div class="mb-6" id="captain-section" style="display: none;">
                    <label for="captain_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Captain 
                    </label>
                    <select name="captain_id" id="captain_id" class="w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Choose captain from selected members...</option>
                    </select>
                    <?php $__errorArgs = ['captain_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Second Captain Selection -->
                <div class="mb-6" id="second-captain-section" style="display: none;">
                    <label for="second_captain_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Vice Captain 
                    </label>
                    <select name="second_captain_id" id="second_captain_id" class="w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Choose vice captain from selected members...</option>
                    </select>
                    <?php $__errorArgs = ['second_captain_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Status -->
                <div class="mb-6">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Team Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" class="w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="pending" <?php echo e(old('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="approved" <?php echo e(old('status') == 'approved' ? 'selected' : ''); ?>>Approved</option>
                        <option value="rejected" <?php echo e(old('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                    <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes <span class="text-gray-500">(Optional)</span>
                    </label>
                    <textarea name="notes" id="notes" rows="4" 
                              class="w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Any additional notes about the team..."><?php echo e(old('notes')); ?></textarea>
                    <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Form Footer -->
                <div class="flex justify-end space-x-3">
                    <a href="<?php echo e(route('admin.teams.index')); ?>" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                        Create Team
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const sportsData = <?php echo json_encode($sportsByType ?? []); ?>;
    const approvedStudentsData = <?php echo json_encode($approvedStudentsData ?? []); ?>;
    const bestPlayersBySport = <?php echo json_encode($bestPlayersBySport ?? []); ?>;
    
    let selectedAthleticsSports = new Map(); // Store selected athletics sports with their details
    const shownBestPlayerSuggestions = new Set();
    
    const teamTypeRadios = document.querySelectorAll('input[name="team_type"]');
    const sportsContainer = document.getElementById('sportsContainer');
    const sportIdInput = document.getElementById('sport_id');
    const athleticsSection = document.getElementById('athleticsSection');
    const athleticsSportsDiv = document.getElementById('athleticsSportsDiv');
    const maxPlayersInput = document.getElementById('max_players');
    const maxPlayersHint = document.getElementById('max-players-hint');
    const membersSection = document.getElementById('membersSection');
    const membersGrid = document.getElementById('membersGrid');
    const selectAllBtn = document.getElementById('select-all');
    const clearAllBtn = document.getElementById('clear-all');
    const selectedCountSpan = document.getElementById('selected-count');
    const maxCountSpan = document.getElementById('max-count');
    const captainSection = document.getElementById('captain-section');
    const captainSelect = document.getElementById('captain_id');
    const secondCaptainSection = document.getElementById('second-captain-section');
    const secondCaptainSelect = document.getElementById('second_captain_id');
    const teamForm = document.getElementById('teamForm');

    // Handle team type change
    teamTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            selectedAthleticsSports.clear();
            shownBestPlayerSuggestions.clear();
            athleticsSection.style.display = 'none';
            athleticsSportsDiv.innerHTML = '';
            membersSection.style.display = 'none';
            const teamType = this.value;
            sportIdInput.value = '';
            displaySports(teamType);
            updateMaxPlayersHint(teamType);
        });
    });

    function displaySports(teamType) {
        sportsContainer.innerHTML = '';
        const sportsList = sportsData[teamType] || [];

        if (sportsList.length === 0) {
            sportsContainer.innerHTML = '<p class="text-sm text-gray-600">No sports available for this type</p>';
            return;
        }

        // Separate athletics from others
        const athleticsSports = sportsList.filter(s => s.category === 'Athletics');
        const otherSports = sportsList.filter(s => s.category !== 'Athletics');

        // Create radio buttons for non-athletics sports
        otherSports.forEach(sport => {
            const label = createSportOption(sport, false);
            sportsContainer.appendChild(label);
        });

        // Create athletics section with checkboxes if athletics sports exist
        if (athleticsSports.length > 0) {
            const athleticsDiv = createAthleticsGroup(athleticsSports);
            sportsContainer.appendChild(athleticsDiv);
        }
    }

    function createSportOption(sport, isAthletics = false) {
        const label = document.createElement('label');
        label.className = 'flex items-center p-3 border border-gray-300 rounded hover:bg-blue-50 cursor-pointer transition sport-option';
        
        if (isAthletics) {
            // Checkbox for athletics
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'athletics-checkbox w-4 h-4 text-amber-600 mr-3';
            checkbox.value = sport.id;
            checkbox.dataset.sportName = sport.name;
            
            label.appendChild(checkbox);
            
            const span = document.createElement('span');
            span.className = 'text-gray-900';
            span.textContent = sport.name;
            label.appendChild(span);
            
            checkbox.addEventListener('change', function() {
                updateAthleticsSelection();
            });
        } else {
            // Radio for regular sports
            const radio = document.createElement('input');
            radio.type = 'radio';
            radio.name = 'sport_option';
            radio.value = sport.id;
            radio.className = 'w-4 h-4 text-blue-600 mr-3';
            radio.dataset.sportId = sport.id;
            
            label.appendChild(radio);
            
            const span = document.createElement('span');
            span.className = 'text-gray-900';
            span.textContent = sport.name;
            label.appendChild(span);
            
            radio.addEventListener('change', function() {
                selectSport(sport.id, sport.name);
            });
        }

        return label;
    }

    function createAthleticsGroup(athleticsSports) {
        const wrapper = document.createElement('div');
        wrapper.className = 'border border-gray-300 rounded-lg mt-4 overflow-hidden';

        // Header
        const header = document.createElement('button');
        header.type = 'button';
        header.className = 'w-full px-4 py-3 bg-amber-50 hover:bg-amber-100 flex items-center justify-between font-semibold text-gray-900 transition';
        header.innerHTML = `
            <span>🏃 Athletics Events (Multiple Selection)</span>
            <span class="toggle-icon">▼</span>
        `;

        // Content
        const content = document.createElement('div');
        content.className = 'athletics-content p-4 bg-white hidden';

        athleticsSports.forEach(sport => {
            const label = createSportOption(sport, true);
            label.classList.add('mb-2');
            content.appendChild(label);
        });

        // Toggle
        header.addEventListener('click', (e) => {
            e.preventDefault();
            content.classList.toggle('hidden');
            header.querySelector('.toggle-icon').textContent = content.classList.contains('hidden') ? '▼' : '▲';
        });

        wrapper.appendChild(header);
        wrapper.appendChild(content);

        return wrapper;
    }

    function selectSport(sportId, sportName) {
        selectedAthleticsSports.clear();
        athleticsSection.style.display = 'none';
        sportIdInput.value = sportId;
        loadMembersForSport(sportId);
        showBestPlayerPopup(sportId, sportName);
    }

    function updateAthleticsSelection() {
        const checkedBoxes = document.querySelectorAll('.athletics-checkbox:checked');
        shownBestPlayerSuggestions.clear();
        selectedAthleticsSports.clear();
        
        checkedBoxes.forEach(checkbox => {
            selectedAthleticsSports.set(checkbox.value, checkbox.dataset.sportName);
            showBestPlayerPopup(checkbox.value, checkbox.dataset.sportName);
        });
        
        if (selectedAthleticsSports.size > 0) {
            // Set first as main sport
            const firstSportId = Array.from(selectedAthleticsSports.keys())[0];
            sportIdInput.value = firstSportId;
            renderAthleticsSports();
        } else {
            athleticsSection.style.display = 'none';
            membersSection.style.display = 'none';
            sportIdInput.value = '';
        }
    }

    function renderAthleticsSports() {
        athleticsSportsDiv.innerHTML = '';
        
        for (let [sportId, sportName] of selectedAthleticsSports) {
            const sportDiv = document.createElement('div');
            sportDiv.className = 'bg-amber-50 border-2 border-amber-300 rounded-lg p-5 mb-5';
            sportDiv.id = `sport_${sportId}`;
            
            // Sport header
            const sportHeader = document.createElement('div');
            sportHeader.className = 'flex justify-between items-center mb-4 pb-3 border-b-2 border-amber-200';
            sportHeader.innerHTML = `
                <h4 class="text-lg font-bold text-amber-900">🏃 ${sportName}</h4>
            `;
            sportDiv.appendChild(sportHeader);
            
            // Students section
            const studentsLabel = document.createElement('label');
            studentsLabel.className = 'block text-sm font-semibold text-amber-900 mb-3';
            studentsLabel.textContent = 'Select Approved Athletes:';
            sportDiv.appendChild(studentsLabel);
            
            const studentsGrid = document.createElement('div');
            studentsGrid.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3';
            studentsGrid.id = `students_${sportId}`;
            
            // Load students for this sport
            loadAthleticsStudents(sportId, studentsGrid);
            
            sportDiv.appendChild(studentsGrid);
            athleticsSportsDiv.appendChild(sportDiv);
        }
        
        athleticsSection.style.display = 'block';
    }

    function loadAthleticsStudents(sportId, container) {
        const students = approvedStudentsData[sportId] || [];
        
        if (students.length === 0) {
            container.innerHTML = '<p class="text-yellow-800 col-span-full text-sm font-semibold">No approved athletes found for this sport</p>';
            return;
        }
        
        students.forEach(student => {
            const label = document.createElement('label');
            label.className = 'flex items-start p-3 border-2 border-amber-200 rounded-lg hover:bg-amber-100 cursor-pointer transition';
            label.innerHTML = `
                <input type="checkbox" name="athletics_members[${sportId}][]" value="${student.id}" 
                       class="athletics-student-checkbox mt-1 h-4 w-4 text-amber-600 rounded focus:ring-amber-500"
                       data-sport-id="${sportId}"
                       data-student-id="${student.id}">
                <div class="ml-3 flex-1">
                    <div class="font-semibold text-gray-900 text-sm">${escapeHtml(student.name)}</div>
                    <div class="text-xs text-gray-600 mt-1">
                        <div>ID: ${escapeHtml(student.registration_number)}</div>
                        <div>${escapeHtml(student.department)}</div>
                        <div>PI: ${student.performance_index ?? 0}</div>
                    </div>
                </div>
            `;
            container.appendChild(label);
        });
    }

    function loadMembersForSport(sportId) {
        const members = approvedStudentsData[sportId] || [];

        if (members.length === 0) {
            membersGrid.innerHTML = `
                <div class="col-span-full p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-900">No approved students found for this sport</p>
                </div>
            `;
            membersSection.style.display = 'block';
            updateSelectedCount();
            return;
        }

        membersGrid.innerHTML = '';

        members.forEach(student => {
            const label = document.createElement('label');
            label.className = 'flex items-start p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition';
            label.innerHTML = `
                <input type="checkbox" 
                       name="members[]" 
                       value="${student.id}" 
                       class="student-checkbox mt-1 h-4 w-4 text-blue-600 rounded focus:ring-blue-500"
                       data-student-id="${student.id}">
                <div class="ml-3 flex-1">
                    <div class="font-medium text-gray-900">${escapeHtml(student.name)}</div>
                    <div class="text-xs text-gray-600 mt-1 space-y-0.5">
                        <div>ID: ${escapeHtml(student.registration_number)}</div>
                        <div>${escapeHtml(student.department)}</div>
                        <div class="text-blue-600">${escapeHtml(student.sport)}</div>
                        <div class="text-indigo-600">PI: ${student.performance_index ?? 0}</div>
                    </div>
                </div>
            `;

            label.querySelector('input').addEventListener('change', function() {
                updateSelectedCount();
            });
            
            membersGrid.appendChild(label);
        });

        membersSection.style.display = 'block';
        updateSelectedCount();
    }

    function updateMaxPlayersHint(teamType) {
        if (teamType === 'individual') {
            maxPlayersInput.value = '1';
            maxPlayersInput.disabled = true;
            maxPlayersHint.textContent = 'Individual: 1 player required';
            maxCountSpan.textContent = '1';
        } else {
            maxPlayersInput.disabled = false;
            maxPlayersInput.value = '11';
            maxPlayersHint.textContent = 'Team: 2-50 players';
            maxCountSpan.textContent = '11';
        }
    }

    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
        selectedCountSpan.textContent = checkedCount;
        
        if (checkedCount > 0) {
            captainSection.style.display = 'block';
            secondCaptainSection.style.display = 'block';
            populateCaptainOptions();
            populateSecondCaptainOptions();
        } else {
            captainSection.style.display = 'none';
            secondCaptainSection.style.display = 'none';
        }
    }

    function populateCaptainOptions() {
        const selectedStudents = Array.from(document.querySelectorAll('.student-checkbox:checked'))
            .map(cb => {
                const label = cb.closest('label');
                const nameDiv = label.querySelector('.font-medium');
                return {
                    id: cb.value,
                    name: nameDiv ? nameDiv.textContent : 'Unknown'
                };
            });

        captainSelect.innerHTML = '<option value="">Choose captain from selected members...</option>';
        selectedStudents.forEach(student => {
            const option = document.createElement('option');
            option.value = student.id;
            option.textContent = student.name;
            captainSelect.appendChild(option);
        });
    }

    function populateSecondCaptainOptions() {
        const selectedStudents = Array.from(document.querySelectorAll('.student-checkbox:checked'))
            .map(cb => {
                const label = cb.closest('label');
                const nameDiv = label.querySelector('.font-medium');
                return {
                    id: cb.value,
                    name: nameDiv ? nameDiv.textContent : 'Unknown'
                };
            });

        secondCaptainSelect.innerHTML = '<option value="">Choose vice captain from selected members...</option>';
        selectedStudents.forEach(student => {
            const option = document.createElement('option');
            option.value = student.id;
            option.textContent = student.name;
            secondCaptainSelect.appendChild(option);
        });
    }

    selectAllBtn?.addEventListener('click', function(e) {
        e.preventDefault();
        const maxPlayers = parseInt(maxPlayersInput.value) || 1;
        let count = 0;
        document.querySelectorAll('.student-checkbox:not(:checked)').forEach(cb => {
            if (count < maxPlayers) {
                cb.checked = true;
                count++;
            }
        });
        updateSelectedCount();
    });

    clearAllBtn?.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = false);
        updateSelectedCount();
    });

    maxPlayersInput?.addEventListener('change', function() {
        maxCountSpan.textContent = this.value || '1';
        const maxPlayers = parseInt(this.value) || 1;
        const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
        
        if (checkedCount > maxPlayers) {
            alert(`You have selected ${checkedCount} players but maximum is ${maxPlayers}. Please deselect some players.`);
        }
    });

    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showBestPlayerPopup(sportId, sportName) {
        if (shownBestPlayerSuggestions.has(String(sportId))) {
            return;
        }

        const best = bestPlayersBySport[String(sportId)];

        if (!best) {
            return;
        }

        shownBestPlayerSuggestions.add(String(sportId));
        alert(`Best player suggestion for ${sportName || 'this sport'}: ${best.name} (Performance Index: ${best.performance_index})`);
    }

    // Form submission validation
    teamForm.addEventListener('submit', function(e) {
        const teamType = document.querySelector('input[name="team_type"]:checked')?.value;
        const sportId = document.getElementById('sport_id').value;
        const isAthletics = document.querySelector('.athletics-checkbox:checked')?.length > 0;

        if (!teamType) {
            e.preventDefault();
            alert('Please select a team type');
            return false;
        }

        if (!sportId && !isAthletics) {
            e.preventDefault();
            alert('Please select a sport');
            return false;
        }

        // For regular teams, check if members are selected when max_players > 0
        if (!isAthletics && teamType === 'team') {
            const selectedMembers = document.querySelectorAll('.student-checkbox:checked').length;
            const maxPlayers = parseInt(maxPlayersInput.value) || 0;
            
            if (selectedMembers === 0 && maxPlayers > 0) {
                e.preventDefault();
                alert('Please select at least one team member');
                return false;
            }
        }

        // Add team_type to form data
        const teamTypeInput = document.createElement('input');
        teamTypeInput.type = 'hidden';
        teamTypeInput.name = 'team_type';
        teamTypeInput.value = teamType;
        this.appendChild(teamTypeInput);
    });

    // Initialize with current values if any
    const currentTeamType = document.querySelector('input[name="team_type"]:checked')?.value;
    if (currentTeamType) {
        displaySports(currentTeamType);
        updateMaxPlayersHint(currentTeamType);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/teams/create.blade.php ENDPATH**/ ?>