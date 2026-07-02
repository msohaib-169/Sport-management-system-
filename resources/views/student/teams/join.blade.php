@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Request to Join Team</h2>
                    <a href="{{ route('student.teams.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Teams
                    </a>
                </div>

                <!-- Team Information -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-xl font-semibold mb-4">{{ $team->name }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="font-medium text-gray-700">Sport:</span>
                            <p class="text-gray-900">{{ $team->sport->name }}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Event:</span>
                            <p class="text-gray-900">{{ $team->event->title ?? 'No specific event' }}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Captain:</span>
                            <p class="text-gray-900">{{ $team->captain->user->name ?? 'Not assigned' }}</p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Current Members:</span>
                            <p class="text-gray-900">{{ $team->getCurrentPlayerCount() }}/{{ $team->max_players }}</p>
                        </div>
                    </div>
                    
                    @if($team->notes)
                        <div class="mt-4">
                            <span class="font-medium text-gray-700">Team Notes:</span>
                            <p class="text-gray-900 mt-1">{{ $team->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Join Request Form -->
                <form action="{{ route('student.teams.request-join', $team) }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Message to Team Captain/Admin (Optional)
                        </label>
                        <textarea 
                            name="message" 
                            id="message" 
                            rows="4" 
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Tell them why you want to join this team, your experience, or any other relevant information..."
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <h4 class="font-semibold text-blue-900 mb-2">Before you submit your request:</h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Your request will be reviewed by the team captain or administrators</li>
                            <li>• You will be notified of the decision via the notification system</li>
                            <li>• If approved, you will automatically become a team member</li>
                            <li>• You can only be a member of one team per sport</li>
                        </ul>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('student.teams.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            Cancel
                        </a>
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                            <i class="fas fa-paper-plane mr-2"></i>Send Join Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection