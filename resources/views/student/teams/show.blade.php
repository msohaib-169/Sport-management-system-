@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Team Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold">{{ $team->name }}</h2>
                        <p class="text-gray-600 flex items-center mt-1">
                            {{ $team->sport->name ?? 'N/A' }}
                            @if($team->team_type)
                                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $team->team_type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ ucfirst($team->team_type) }} Sport
                                </span>
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $team->status === 'approved' ? 'bg-green-100 text-green-800' : 
                               ($team->status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($team->status) }}
                        </span>
                        <a href="{{ route('student.teams.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Teams
                        </a>
                    </div>
                </div>

                <!-- Team Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Event</h4>
                        <p class="text-gray-600">{{ $team->event->title ?? 'No Event' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Captain</h4>
                        <p class="text-gray-600">{{ $team->captain->full_name ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Vice Captain</h4>
                        <p class="text-gray-600">{{ $team->viceCaptain->full_name ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Members</h4>
                        <p class="text-gray-600">{{ $team->getCurrentPlayerCount() }}/{{ $team->max_players }}</p>
                    </div>
                </div>

                @if($team->notes)
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-2">Notes</h4>
                        <p class="text-gray-600 bg-gray-50 p-4 rounded-lg">{{ $team->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Team Members -->
            <div class="lg:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold">Team Members</h3>
                            @if($canManage && !$team->isFull())
                                <button onclick="toggleAddPlayerForm()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Add Player
                                </button>
                            @endif
                        </div>

                        <!-- Add Player Form (Hidden by default) -->
                        @if($canManage)
                            <div id="addPlayerForm" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                                <form action="{{ route('student.teams.add-player', $team) }}" method="POST">
                                    @csrf
                                    <div class="flex items-end space-x-4">
                                        <div class="flex-1">
                                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Select Student</label>
                                            <select name="student_id" id="student_id" required
                                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                <option value="">Choose a student...</option>                                @foreach($eligibleStudents as $student)
                                                    <option value="{{ $student->id }}">
                                                        {{ $student->user->name }} ({{ $student->user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                Add
                                            </button>
                                            <button type="button" onclick="toggleAddPlayerForm()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- Members List -->
                        <div class="space-y-4">
                            @forelse($team->members as $member)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                            <span class="text-gray-600 font-semibold">{{ substr($member->user->name, 0, 1) }}</span>
                                        </div>                                        <div>
                                            <h4 class="font-semibold">{{ $member->user->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $member->user->email }}</p>
                                            @if($member->department)
                                                <p class="text-xs text-gray-500">{{ $member->department->name }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @if($team->captain_id == $member->id)
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">Captain</span>
                                        @endif
                                        @if($team->vice_captain_id == $member->id)
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Vice Captain</span>
                                        @endif
                                        @if($canManage && $team->captain_id != $member->id)
                                            <form action="{{ route('student.teams.remove-player', [$team, $member]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure you want to remove this player?')" 
                                                        class="text-red-600 hover:text-red-800 text-sm">
                                                    Remove
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center p-6 bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">No team members yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Management -->
            @if($canManage)
                <div class="space-y-6">
                    <!-- Assign Captain -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Assign Captain</h3>
                            <form action="{{ route('student.teams.assign-captain', $team) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <select name="captain_id" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Select Captain</option>                                        @foreach($team->members as $member)
                                            <option value="{{ $member->id }}" {{ $team->captain_id == $member->id ? 'selected' : '' }}>
                                                {{ $member->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Assign Captain
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Assign Vice Captain -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Assign Vice Captain</h3>
                            <form action="{{ route('student.teams.assign-vice-captain', $team) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <select name="vice_captain_id" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Select Vice Captain</option>                                        @foreach($team->members as $member)
                                            @if($team->captain_id != $member->id)
                                                <option value="{{ $member->id }}" {{ $team->vice_captain_id == $member->id ? 'selected' : '' }}>
                                                    {{ $member->user->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Assign Vice Captain
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Team Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Team Actions</h3>
                            <div class="space-y-3">
                                <a href="{{ route('student.teams.edit', $team) }}" 
                                   class="w-full bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded block text-center">
                                    Edit Team
                                </a>
                                <form action="{{ route('student.teams.destroy', $team) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this team? This action cannot be undone.')" 
                                            class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Delete Team
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleAddPlayerForm() {
    const form = document.getElementById('addPlayerForm');
    form.classList.toggle('hidden');
}
</script>
@endsection