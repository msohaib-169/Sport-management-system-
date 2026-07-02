@extends('layouts.app')

@section('title', 'Leagues')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-black">Available Leagues</h2>
                    <p class="text-gray-600 mt-1">Browse and view teams in active leagues</p>
                </div>
                
                <!-- Search and Filter -->
                <div class="mb-6">
                    <form action="{{ route('student.leagues.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or description" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                        </div>
                        <div class="w-full md:w-48">
                            <select name="sport_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Sports</option>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}" {{ request('sport_id') == $sport->id ? 'selected' : '' }}>{{ $sport->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Leagues Grid -->
                @if($leagues->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($leagues as $league)
                            <div class="bg-white border border-gray-200 rounded-lg shadow hover:shadow-lg transition duration-200">
                                @if($league->imageUrl)
                                    <img src="{{ $league->imageUrl }}" alt="{{ $league->name }}" class="h-40 w-full object-cover rounded-t-lg">
                                @else
                                    <div class="h-40 w-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-t-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-lg">{{ substr($league->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="mb-4">
                                        <h3 class="text-lg font-bold text-gray-900">{{ $league->name }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">{{ $league->sport->name }}</p>
                                    </div>

                                    @if($league->description)
                                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($league->description, 100) }}</p>
                                    @endif

                                    <div class="grid grid-cols-2 gap-4 py-4 border-t border-b">
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Teams</p>
                                            <p class="text-xl font-bold text-gray-900">{{ $league->teams_count }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Season</p>
                                            <p class="text-sm text-gray-900">{{ $league->season ?? 'N/A' }}</p>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ route('student.leagues.show', $league->id) }}" class="inline-block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                            View League & Teams
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $leagues->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">No leagues found matching your criteria.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
