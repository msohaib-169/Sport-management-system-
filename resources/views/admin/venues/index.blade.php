@extends('layouts.app')

@section('title', 'Venues')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Venue Management</h2>
                    <a href="{{ route('admin.venues.create') }}" class="bg-dark-500 hover:bg-dark-700 text-white font-bold py-2 px-4 rounded flex items-center gap-2">
                        Create New Venue
                    </a>
                </div>

                <!-- Search and Filter -->
                <div class="mb-6">
                    <form action="{{ route('admin.venues.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                        </div>
                        <div>
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Venues Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Name</th>
                                <th class="py-3 px-6 text-left">Location</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-black text-sm">
                            @forelse($venues as $venue)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-6 font-semibold text-black">{{ $venue->name }}</td>
                                    <td class="py-3 px-6 text-black">{{ $venue->location ?? 'N/A' }}</td>
                                    <td class="py-3 px-6 text-xs text-black">
                                        @if($venue->status == 'available')
                                            <span class="inline-block bg-green-100 text-green-700 px-2 py-1 rounded">Available</span>
                                        @else
                                            <span class="inline-block bg-red-100 text-red-700 px-2 py-1 rounded">Unavailable</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex item-center justify-center">
                                            <!-- Show -->
                                            <a href="{{ route('admin.venues.show', $venue->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="View Details">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            <!-- Edit -->
                                            <a href="{{ route('admin.venues.edit', $venue->id) }}" class="w-4 mr-2 transform hover:text-yellow-500 hover:scale-110" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('admin.venues.destroy', $venue->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this venue?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-4 transform hover:text-red-500 hover:scale-110" title="Delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-black">
                                        No venues found. <a href="{{ route('admin.venues.create') }}" class="text-blue-500 hover:underline">Create one</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $venues->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection