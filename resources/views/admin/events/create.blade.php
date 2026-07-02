@extends('layouts.app')

@section('content')
<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Generate Events</h1>
            <p class="text-gray-600 mt-1">Use machine learning to intelligently generate matched events</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <h3 class="text-red-900 font-semibold mb-2">Validation Errors</h3>
                <ul class="text-red-700 text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Info Alert -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <div class="flex-1 text-sm text-blue-700">
                            <p><strong>How it works:</strong> The ML system will analyze all available teams in the selected sport, match teams of similar skill levels, and automatically create balanced events while preventing duplicates.</p>
                        </div>
                    </div>
                </div>

                <!-- Sport Selection -->
                <div class="form-group">
                    <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Sport <span class="text-red-500">*</span>
                    </label>
                    <select id="sport_id" name="sport_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Choose a sport --</option>
                        @foreach ($sports as $sport)
                            <option value="{{ $sport->id }}" {{ old('sport_id') == $sport->id ? 'selected' : '' }}>
                                {{ $sport->name }} ({{ $sport->teams()->count() }} teams available)
                            </option>
                        @endforeach
                    </select>
                    @error('sport_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Number of Events -->
                <div class="form-group">
                    <label for="count" class="block text-sm font-medium text-gray-700 mb-2">
                        Number of Events to Generate <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="count" name="count" value="{{ old('count', 5) }}" min="1" max="20" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Generate between 1 and 20 events at once</p>
                    @error('count')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Auto-Predict Checkbox -->
                <div class="form-group">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="auto_predict" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Auto-predict winners</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-2">Automatically generate winner predictions for created events</p>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Generate Events
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Tips -->
        <div class="bg-gray-50 rounded-lg border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-3">Tips for Better Results</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex gap-2">
                    <span class="text-green-600 font-bold">✓</span> Ensure you have at least 2 teams in the selected sport
                </li>
                <li class="flex gap-2">
                    <span class="text-green-600 font-bold">✓</span> More teams available = more diverse event matches
                </li>
                <li class="flex gap-2">
                    <span class="text-green-600 font-bold">✓</span> Use auto-predict to immediately generate winner predictions
                </li>
                <li class="flex gap-2">
                    <span class="text-green-600 font-bold">✓</span> Duplicate events are automatically prevented
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
