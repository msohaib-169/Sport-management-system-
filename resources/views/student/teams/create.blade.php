@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Create New Team</h1>
            <a href="{{ route('student.teams.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
               Back to Teams
            </a>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <h3 class="font-semibold text-red-900 mb-2">Please fix the following errors:</h3>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700 text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Container -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
            <form action="{{ route('student.teams.store') }}" method="POST" id="teamForm">
                @csrf

                <!-- Team Type Selection -->
                <div class="mb-8">
                    <label class="block text-lg font-semibold text-gray-900 mb-4">
                        Select Team Type <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Individual Option -->
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition {{ old('team_type') == 'individual' ? 'border-blue-500 bg-blue-50' : '' }}">
                            <input type="radio" name="team_type" value="individual" class="w-5 h-5 text-blue-600 mr-4" required {{ old('team_type') == 'individual' ? 'checked' : '' }}>
                            <div>
                                <span class="text-base font-semibold text-gray-900">Individual Sports</span>
                                <p class="text-sm text-gray-600">1 Player competitions</p>
                            </div>
                        </label>
                        <!-- Team Option -->
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg hover:border-green-500 hover:bg-green-50 cursor-pointer transition {{ old('team_type') == 'team' ? 'border-green-500 bg-green-50' : '' }}">
                            <input type="radio" name="team_type" value="team" class="w-5 h-5 text-green-600 mr-4" required {{ old('team_type') == 'team' ? 'checked' : '' }}>
                            <div>
                                <span class="text-base font-semibold text-gray-900">Team Sports</span>
                                <p class="text-sm text-gray-600">Multiple Player competitions</p>
                            </div>
                        </label>
                    </div>
                    @error('team_type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Team Name -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Team Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                           placeholder="Enter team name"
                           value="{{ old('name') }}"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sport Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sport <span class="text-red-500">*</span>
                    </label>
                    <div id="sportsContainer" class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                        <p class="text-sm text-gray-600">Select a team type above to view available sports</p>
                    </div>
                    @error('sport_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <input type="hidden" name="sport_id" id="sport_id" value="{{ old('sport_id') }}">
                </div>

                <!-- Max Players (only for team sports) -->
                <div id="maxPlayersSection" class="mb-6" style="display: none;">
                    <label for="max_players" class="block text-sm font-medium text-gray-700 mb-2">
                        Maximum Team Size <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="max_players" 
                           name="max_players" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('max_players') border-red-500 @enderror"
                           min="2"
                           max="50"
                           placeholder="e.g., 11"
                           value="{{ old('max_players', 11) }}">
                    <p class="mt-1 text-sm text-gray-500">Enter the maximum number of players for your team (2-50)</p>
                    @error('max_players')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Individual Sport Note -->
                <div id="individualNote" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg" style="display: none;">
                    <p class="text-sm text-blue-900">
                        <strong>Note:</strong> Individual sport teams consist of a single player. You will be set as the team member.
                    </p>
                </div>

                <!-- Team Members Selection (for team sports only) -->
                <div id="membersSection" class="mb-6" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Invite Team Members
                        <span class="text-gray-500 font-normal">(Optional - you can add players after team creation)</span>
                    </label>
                    
                    <div class="space-y-2 border border-gray-200 rounded-lg p-4 max-h-96 overflow-y-auto">
                        <p class="text-sm text-gray-500">Select a sport above to see available players</p>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Select players to invite to your team</p>
                    @error('invited_players')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes <span class="text-gray-500">(Optional)</span>
                    </label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                              placeholder="Any additional notes about your team...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Footer -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('student.teams.index') }}" 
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
    const sportsData = {!! json_encode($sportsByType ?? []) !!};
    
    const teamTypeRadios = document.querySelectorAll('input[name="team_type"]');
    const sportsContainer = document.getElementById('sportsContainer');
    const sportIdInput = document.getElementById('sport_id');
    const maxPlayersInput = document.getElementById('max_players');
    const maxPlayersSection = document.getElementById('maxPlayersSection');
    const individualNote = document.getElementById('individualNote');
    const membersSection = document.getElementById('membersSection');

    // Handle team type change
    teamTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const teamType = this.value;
            sportIdInput.value = '';
            displaySports(teamType);
            
            if (teamType === 'individual') {
                maxPlayersSection.style.display = 'none';
                individualNote.style.display = 'block';
                membersSection.style.display = 'none';
            } else {
                maxPlayersSection.style.display = 'block';
                individualNote.style.display = 'none';
                membersSection.style.display = 'block';
            }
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
            const label = createSportOption(sport);
            sportsContainer.appendChild(label);
        });

        // Create collapsible athletics section if athletics sports exist
        if (athleticsSports.length > 0) {
            const athleticsDiv = createAthleticsGroup(athleticsSports);
            sportsContainer.appendChild(athleticsDiv);
        }
    }

    function createSportOption(sport) {
        const label = document.createElement('label');
        label.className = 'flex items-center p-3 border border-gray-300 rounded hover:bg-blue-50 cursor-pointer transition sport-option';
        label.innerHTML = `
            <input type="radio" name="sport_option" value="${sport.id}" class="w-4 h-4 text-blue-600 mr-3">
            <span class="text-gray-900">${sport.name}</span>
        `;
        
        label.querySelector('input').addEventListener('change', function() {
            selectSport(sport.id);
        });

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
            <span>🏃 Athletics Events</span>
            <span class="toggle-icon">▼</span>
        `;

        // Content
        const content = document.createElement('div');
        content.className = 'athletics-content p-4 bg-white hidden';

        athleticsSports.forEach(sport => {
            const label = createSportOption(sport);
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

    async function selectSport(sportId) {
        sportIdInput.value = sportId;
        
        // Fetch eligible students for this specific sport
        try {
            const response = await fetch(`/student/api/teams/eligible-students?sport_id=${sportId}`);
            const data = await response.json();
            updateEligibleStudents(data.eligible_students || []);

            if (data.best_player) {
                const sportName = data.sport_name || 'this sport';
                alert(`Best player suggestion for ${sportName}: ${data.best_player.name} (Performance Index: ${data.best_player.performance_index})`);
            }
        } catch (error) {
            console.error('Error fetching eligible students:', error);
            updateEligibleStudents([]);
        }
    }

    function updateEligibleStudents(students) {
        const membersContainer = document.querySelector('#membersSection .space-y-2');
        
        if (!membersContainer) {
            return;
        }

        // Clear existing students
        membersContainer.innerHTML = '';

        if (students.length === 0) {
            membersContainer.innerHTML = '<p class="text-sm text-gray-500">No students with approved registration for this sport</p>';
            return;
        }

        // Get already selected student IDs from ALL checkboxes across the form
        const selectedStudentIds = new Set();
        document.querySelectorAll('input[name="invited_players[]"]:checked').forEach(checkbox => {
            selectedStudentIds.add(parseInt(checkbox.value));
        });

        // Add students for this sport
        students.forEach(student => {
            // Check if student is already selected
            const isSelected = selectedStudentIds.has(student.id);
            
            const label = document.createElement('label');
            label.className = `flex items-center p-3 border border-gray-100 rounded hover:bg-gray-50 cursor-pointer transition-colors ${isSelected ? 'opacity-50 bg-gray-100 pointer-events-none' : ''}`;
            label.id = `player-label-${student.id}`;
            label.innerHTML = `
                <input type="checkbox" 
                       name="invited_players[]" 
                       value="${student.id}"
                       class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500 border-gray-300 player-checkbox"
                       data-student-id="${student.id}"
                       ${isSelected ? 'disabled' : ''}>
                <div class="ml-3 flex-1">
                    <div class="text-sm font-medium text-gray-900">
                        ${student.name}
                    </div>
                    <div class="text-xs text-gray-500">
                        ${student.registration_number || 'N/A'}
                        • ${student.department}
                        • PI: ${student.performance_index ?? 0}
                    </div>
                </div>
            `;
            membersContainer.appendChild(label);
        });

        // Add change listeners to all checkboxes to update visibility
        addPlayerSelectionListeners();
    }

    function addPlayerSelectionListeners() {
        // Get all player checkboxes across the entire form
        const allPlayerCheckboxes = document.querySelectorAll('input[name="invited_players[]"]');
        
        allPlayerCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const studentId = parseInt(this.value);
                const playerLabels = document.querySelectorAll(`label[id="player-label-${studentId}"]`);
                
                if (this.checked) {
                    // Player selected - disable and hide other instances of this player
                    playerLabels.forEach(label => {
                        label.style.opacity = '0.5';
                        label.style.backgroundColor = '#f3f4f6';
                        label.style.pointerEvents = 'none';
                        const checkbox = label.querySelector('input[type="checkbox"]');
                        if (checkbox) {
                            checkbox.disabled = true;
                        }
                    });
                } else {
                    // Player deselected - show other instances
                    playerLabels.forEach(label => {
                        label.style.opacity = '1';
                        label.style.backgroundColor = '';
                        label.style.pointerEvents = 'auto';
                        const checkbox = label.querySelector('input[type="checkbox"]');
                        if (checkbox) {
                            checkbox.disabled = false;
                        }
                    });
                }
            });
        });
    }

    // Form submission validation
    const teamForm = document.getElementById('teamForm');
    teamForm.addEventListener('submit', function(e) {
        const teamType = document.querySelector('input[name="team_type"]:checked')?.value;
        const sportId = document.getElementById('sport_id').value;

        if (!teamType || !sportId) {
            e.preventDefault();
            alert('Please select a team type and sport');
            return false;
        }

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
        
        if (currentTeamType === 'individual') {
            maxPlayersSection.style.display = 'none';
            individualNote.style.display = 'block';
            membersSection.style.display = 'none';
        } else {
            maxPlayersSection.style.display = 'block';
            individualNote.style.display = 'none';
            membersSection.style.display = 'block';
        }
    }
</script>
@endsection
