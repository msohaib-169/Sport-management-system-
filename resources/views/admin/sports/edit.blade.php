@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Form Container -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <!-- Page Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Edit Sport</h2>
                    <a href="{{ route('admin.sports.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                       Back to List
                    </a>
                </div>

                <!-- Form Content -->
                <form action="{{ route('admin.sports.update', $sport->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Sport Name -->
                        <div class="col-span-1">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Sport Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $sport->name) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter Sport Name" required>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Type -->
                        <div class="col-span-1">
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                            <select name="type" id="type" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="team" {{ old('type', $sport->type) == 'team' ? 'selected' : '' }}>Team</option>
                                <option value="individual" {{ old('type', $sport->type) == 'individual' ? 'selected' : '' }}>Individual</option>
                            </select>
                            @error('type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Min Players -->
                        <div class="col-span-1">
                            <label for="min_players" class="block text-sm font-medium text-gray-700 mb-1">Minimum Players <span class="text-red-500">*</span></label>
                            <input type="number" name="min_players" id="min_players" value="{{ old('min_players', $sport->min_players) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter Minimum Players" min="1" required>
                            @error('min_players')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Players -->
                        <div class="col-span-1">
                            <label for="max_players" class="block text-sm font-medium text-gray-700 mb-1">Maximum Players <span class="text-red-500">*</span></label>
                            <input type="number" name="max_players" id="max_players" value="{{ old('max_players', $sport->max_players) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter Maximum Players" min="1" required>
                            @error('max_players')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter Sport Description">{{ old('description', $sport->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Rules -->
                        <div class="col-span-2">
                            <label for="rules" class="block text-sm font-medium text-gray-700 mb-1">Rules</label>
                            <textarea name="rules" id="rules" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter Sports Rules">{{ old('rules', $sport->rules) }}</textarea>
                            @error('rules')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Equipment Needed -->
                        <div class="col-span-2">
                            <label for="equipment_needed" class="block text-sm font-medium text-gray-700 mb-1">Equipment Needed</label>
                            <textarea name="equipment_needed" id="equipment_needed" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter Equipment Needed">{{ old('equipment_needed', $sport->equipment_needed) }}</textarea>
                            @error('equipment_needed')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" 
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Update Sport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
