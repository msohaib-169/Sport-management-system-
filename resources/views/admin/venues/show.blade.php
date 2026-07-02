@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Venue Details</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.venues.edit', $venue->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit Venue
                        </a>
                        <a href="{{ route('admin.venues.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>

                <!-- Venue Details -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <div class="space-y-3">
                        <div><span class="font-medium">Name:</span> {{ $venue->name }}</div>
                        <div><span class="font-medium">Location:</span> {{ $venue->location ?? 'N/A' }}</div>
                        <div><span class="font-medium">Status:</span> 
                            <span class="{{ $venue->status == 'available' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} py-1 px-3 rounded-full text-xs">
                                {{ ucfirst($venue->status) }}
                            </span>
                        </div>
                        <div><span class="font-medium">Created At:</span> {{ $venue->created_at->format('F d, Y') }}</div>
                        <div><span class="font-medium">Last Updated:</span> {{ $venue->updated_at->format('F d, Y') }}</div>
                    </div>
                </div>

                <!-- Delete -->
                <div class="mt-8 flex justify-end">
                    <form action="{{ route('admin.venues.destroy', $venue->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this venue?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Delete Venue
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
