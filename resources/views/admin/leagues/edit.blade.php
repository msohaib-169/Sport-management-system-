@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Form Container -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <!-- Page Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Edit League</h2>
                    <a href="{{ route('admin.leagues.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                       Back to List
                    </a>
                </div>

                <!-- Form Content -->
                <form action="{{ route('admin.leagues.update', $league->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- League Name -->
                        <div class="col-span-1">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">League Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $league->name) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter League Name" required>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sport -->
                        <div class="col-span-1">
                            <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-1">Sport <span class="text-red-500">*</span></label>
                            <select name="sport_id" id="sport_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}" {{ old('sport_id', $league->sport_id) == $sport->id ? 'selected' : '' }}>{{ $sport->name }}</option>
                                @endforeach
                            </select>
                            @error('sport_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-span-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="active" {{ old('status', $league->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $league->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Season -->
                        <div class="col-span-1">
                            <label for="season" class="block text-sm font-medium text-gray-700 mb-1">Season</label>
                            <input type="text" name="season" id="season" value="{{ old('season', $league->season) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g., Spring 2024">
                            @error('season')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Teams -->
                        <div class="col-span-1">
                            <label for="max_teams" class="block text-sm font-medium text-gray-700 mb-1">Maximum Teams</label>
                            <input type="number" name="max_teams" id="max_teams" value="{{ old('max_teams', $league->max_teams) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Leave blank for unlimited" min="1">
                            @error('max_teams')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter League Description">{{ old('description', $league->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Rules -->
                        <div class="col-span-2">
                            <label for="rules" class="block text-sm font-medium text-gray-700 mb-1">Rules</label>
                            <textarea name="rules" id="rules" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter League Rules">{{ old('rules', $league->rules) }}</textarea>
                            @error('rules')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- League Image -->
                        <div class="col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">League Image</label>
                            @if($league->imageUrl)
                                <div class="mb-3">
                                    <img src="{{ $league->imageUrl }}" alt="{{ $league->name }}" class="h-32 w-32 object-cover rounded-md">
                                    <p class="text-sm text-gray-600 mt-2">Current Image</p>
                                </div>
                            @endif
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-sm text-gray-500 mt-1">Accepted formats: JPEG, PNG, JPG, GIF (Max 2MB)</p>
                            @error('image')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Teams Selection -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Teams in League</label>
                            <div id="teamsContainer">
                                @if($availableTeams->count() > 0)
                                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                                        <p class="text-sm text-gray-600 mb-4">Select a sport to update available teams</p>
                                    </div>
                                @else
                                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                                        <p class="text-gray-600">No approved teams available.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" 
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Update League
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sportSelect = document.getElementById('sport_id');
    const teamsContainer = document.getElementById('teamsContainer');
    const currentTeams = {!! json_encode($currentTeams) !!};

    // Initial load with current sport teams
    loadTeamsForSport(sportSelect.value);

    sportSelect.addEventListener('change', function() {
        loadTeamsForSport(this.value);
    });

    function loadTeamsForSport(sportId) {
        if (!sportId) {
            teamsContainer.innerHTML = `
                <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                    <p class="text-sm text-gray-600 mb-4">Select a sport to view available teams</p>
                </div>
            `;
            return;
        }

        // Show loading state
        teamsContainer.innerHTML = `
            <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                <p class="text-gray-600">Loading teams...</p>
            </div>
        `;

        // Fetch teams for selected sport
        fetch(`/admin/leagues/teams-by-sport/${sportId}`)
            .then(response => response.json())
            .then(teams => {
                if (teams.length === 0) {
                    teamsContainer.innerHTML = `
                        <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                            <p class="text-gray-600">No approved teams available for this sport.</p>
                        </div>
                    `;
                    return;
                }

                let teamsHTML = `
                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                        <p class="text-sm text-gray-600 mb-4">Select approved teams for this league:</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                `;

                teams.forEach(team => {
                    const captainName = team.captain?.user?.name || 'N/A';
                    const isChecked = currentTeams.includes(team.id);
                    teamsHTML += `
                        <label class="flex items-center p-3 border border-gray-200 rounded-md hover:bg-blue-50 cursor-pointer">
                            <input type="checkbox" name="teams[]" value="${team.id}"
                                   ${isChecked ? 'checked' : ''}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <div class="ml-3">
                                <p class="font-medium text-gray-900">${team.name}</p>
                                <p class="text-sm text-gray-600">${team.sport.name} • Captain: ${captainName}</p>
                            </div>
                        </label>
                    `;
                });

                teamsHTML += `
                        </div>
                    </div>
                `;

                teamsContainer.innerHTML = teamsHTML;
            })
            .catch(error => {
                console.error('Error fetching teams:', error);
                teamsContainer.innerHTML = `
                    <div class="border border-gray-300 rounded-md p-4 bg-red-50 text-center">
                        <p class="text-red-600">Error loading teams. Please try again.</p>
                    </div>
                `;
            });
    }
});
</script>
@endsection
