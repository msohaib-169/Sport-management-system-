@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Edit Team: {{ $team->name }}</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('student.teams.show', $team) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancel
                        </a>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('student.teams.update', $team) }}" method="POST" id="teamForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Team Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Team Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $team->name) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Enter team name" required>
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Team Members Section -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Team Members (Current: {{ $team->members->count() }})</h3>
                        
                        @if($team->members->count() > 0)
                            <div class="space-y-4 mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Select Team Members *</label>
                                <div class="space-y-2 border border-gray-300 rounded-md p-4 max-h-96 overflow-y-auto">
                                    @foreach($team->members as $member)
                                        <div class="flex items-center">
                                            <input type="checkbox" name="members[]" value="{{ $member->id }}" 
                                                   id="member_{{ $member->id }}"
                                                   class="rounded border-gray-300"
                                                   checked>
                                            <label for="member_{{ $member->id }}" class="ml-2 text-gray-700 cursor-pointer flex-1">
                                                {{ $member->full_name }}
                                                @if($team->captain_id == $member->id)
                                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded ml-2">Captain</span>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('members')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Add More Members -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Add More Members</label>
                            <div class="space-y-2 border border-gray-300 rounded-md p-4 max-h-96 overflow-y-auto">
                                @forelse($students as $student)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="add_members[]" value="{{ $student->id }}" 
                                               id="add_member_{{ $student->id }}"
                                               class="rounded border-gray-300">
                                        <label for="add_member_{{ $student->id }}" class="ml-2 text-gray-700 cursor-pointer flex-1">
                                            {{ $student->full_name }} ({{ $student->registration_number ?? 'N/A' }})
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-gray-500 text-sm">No other students available.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('student.teams.show', $team) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Team
                        </button>
                    </div>
                </form>

                <!-- Warning Message -->
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-yellow-800 text-sm">
                        <strong>Note:</strong> Updating the team will reset its approval status to pending. The admin will need to approve the changes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('teamForm').addEventListener('submit', function(e) {
        const checkedMembers = document.querySelectorAll('input[name="members[]"]:checked');
        if (checkedMembers.length === 0) {
            e.preventDefault();
            alert('Please select at least one team member.');
            return false;
        }
    });
</script>
@endsection
