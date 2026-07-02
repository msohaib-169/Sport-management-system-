@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Record/Update Match Result</h2>
                    <a href="{{ route('admin.schedules.show', $schedule) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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

                <!-- Match Information -->
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="text-lg font-bold text-black mb-4">Match Information</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Sport: <span class="font-semibold text-black">{{ $schedule->event->sport->name }}</span></p>
                            <p class="text-gray-600 text-sm">Team 1: <span class="font-semibold text-black">{{ $schedule->event->team1->name }}</span></p>
                            <p class="text-gray-600 text-sm">Team 2: <span class="font-semibold text-black">{{ $schedule->event->team2->name }}</span></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Date: <span class="font-semibold text-black">{{ \Carbon\Carbon::parse($schedule->scheduled_date)->format('l, F d, Y') }}</span></p>
                            <p class="text-gray-600 text-sm">Time: <span class="font-semibold text-black">{{ $schedule->scheduled_time ? \Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->format('h:i A') : 'TBD' }}</span></p>
                            <p class="text-gray-600 text-sm">Venue: <span class="font-semibold text-black">{{ $schedule->venue->name }}</span></p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.schedules.storeResult', $schedule) }}" method="POST">
                    @csrf

                    <!-- Match Score -->
                    <div class="mb-8 border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-bold text-black mb-6">Match Score</h3>
                        <p class="text-xs text-gray-600 mb-4">Allowed score: 0 or greater (0, 1, 2, 3, ...).</p>
                        <div class="grid grid-cols-5 gap-4 items-end">
                            <div class="col-span-2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">{{ $schedule->event->team1->name }}</label>
                                <input type="number" class="w-full px-4 py-3 border {{ $errors->has('team1_score') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-center text-3xl font-bold text-gray-900" 
                                       id="team1_score" name="team1_score" min="0" value="{{ old('team1_score', $schedule->matchResult?->team1_score ?? '') }}" 
                                       placeholder="e.g. 2" required>
                                @error('team1_score')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                            </div>
                            <div class="text-center">
                                <p class="text-gray-600 text-sm font-semibold">VS</p>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">{{ $schedule->event->team2->name }}</label>
                                <input type="number" class="w-full px-4 py-3 border {{ $errors->has('team2_score') ? 'border-red-500' : 'border-gray-300' }} rounded-md text-center text-3xl font-bold text-gray-900" 
                                       id="team2_score" name="team2_score" min="0" value="{{ old('team2_score', $schedule->matchResult?->team2_score ?? '') }}" 
                                       placeholder="e.g. 1" required>
                                @error('team2_score')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Win Prediction Model Inputs -->
                    <div class="mb-8 border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-bold text-black mb-2">Win Prediction Inputs (0 to 1)</h3>
                        <p class="text-xs text-gray-600 mb-6">Use decimal values between 0.00 and 1.00 (example: 0.65).</p>
                        @php
                            $feedback = json_decode($schedule->matchResult?->ml_feedback ?? '{}', true);
                            $team1Input = $feedback['model_inputs']['team1'] ?? [];
                            $team2Input = $feedback['model_inputs']['team2'] ?? [];
                        @endphp

                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <h4 class="font-semibold text-black mb-4">{{ $schedule->event->team1->name }} Inputs</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Win Rate</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team1_win_rate" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.65)" value="{{ old('team1_win_rate', $team1Input['win_rate'] ?? '0.50') }}">
                                        @error('team1_win_rate')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Recent Performance</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team1_recent_performance" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.58)" value="{{ old('team1_recent_performance', $team1Input['recent_performance'] ?? '0.50') }}">
                                        @error('team1_recent_performance')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Avg Player Strength</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team1_avg_player_strength" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.72)" value="{{ old('team1_avg_player_strength', $team1Input['avg_player_strength'] ?? '0.50') }}">
                                        @error('team1_avg_player_strength')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Consistency Score</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team1_consistency_score" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.61)" value="{{ old('team1_consistency_score', $team1Input['consistency_score'] ?? '0.50') }}">
                                        @error('team1_consistency_score')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-semibold text-black mb-4">{{ $schedule->event->team2->name }} Inputs</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Win Rate</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team2_win_rate" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.52)" value="{{ old('team2_win_rate', $team2Input['win_rate'] ?? '0.50') }}">
                                        @error('team2_win_rate')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Recent Performance</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team2_recent_performance" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.55)" value="{{ old('team2_recent_performance', $team2Input['recent_performance'] ?? '0.50') }}">
                                        @error('team2_recent_performance')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Avg Player Strength</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team2_avg_player_strength" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.69)" value="{{ old('team2_avg_player_strength', $team2Input['avg_player_strength'] ?? '0.50') }}">
                                        @error('team2_avg_player_strength')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Consistency Score</label>
                                        <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900" name="team2_consistency_score" min="0" max="1" step="0.01" placeholder="0.00 to 1.00 (e.g. 0.60)" value="{{ old('team2_consistency_score', $team2Input['consistency_score'] ?? '0.50') }}">
                                        @error('team2_consistency_score')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ML Configuration -->
                    <div class="mb-8 p-4 bg-purple-50 border-2 border-purple-200 rounded-lg">
                        <h3 class="text-lg font-bold text-black mb-4">🧠 Machine Learning Configuration</h3>
                        <label class="flex items-start gap-3">
                            <input type="checkbox" id="send_to_ml" name="send_to_ml" value="1" 
                                   {{ old('send_to_ml', $schedule->matchResult?->sent_to_ml_model ?? false) ? 'checked' : '' }}
                                   class="mt-1 w-4 h-4 border-gray-300 rounded">
                            <span class="text-gray-700">
                                <strong>Send this match result to ML model for training</strong>
                                <br>
                                <small class="text-gray-600">This will add the match data to the training dataset for improving future match outcome predictions.</small>
                            </span>
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            💾 Save Match Result
                        </button>
                        <a href="{{ route('admin.schedules.show', $schedule) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validate score inputs
document.getElementById('team1_score').addEventListener('change', validateScores);
document.getElementById('team2_score').addEventListener('change', validateScores);

function validateScores() {
    const team1Score = document.getElementById('team1_score').value;
    const team2Score = document.getElementById('team2_score').value;
    
    if (team1Score || team2Score) {
        if (!team1Score || !team2Score) {
            alert('Please enter scores for both teams');
        }
    }
}
</script>
@endsection
