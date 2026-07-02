@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-black">{{ $league->name }}</h2>
                        <p class="text-gray-600 mt-1">League ID: {{ $league->id }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.leagues.edit', $league->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('admin.leagues.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="border-t pt-6">
                    @if($league->imageUrl)
                        <div class="mb-6">
                            <img src="{{ $league->imageUrl }}" alt="{{ $league->name }}" class="h-48 w-full object-cover rounded-lg">
                        </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Sport -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Sport</h3>
                            <p class="text-lg text-gray-900">{{ $league->sport->name }}</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Status</h3>
                            <p class="text-lg">
                                <span class="{{ $league->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} py-1 px-3 rounded-full text-sm font-semibold">
                                    {{ ucfirst($league->status) }}
                                </span>
                            </p>
                        </div>

                        <!-- Season -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Season</h3>
                            <p class="text-lg text-gray-900">{{ $league->season ?? 'N/A' }}</p>
                        </div>

                        <!-- Max Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Max Teams</h3>
                            <p class="text-lg text-gray-900">{{ $league->max_teams ?? 'Unlimited' }}</p>
                        </div>

                        <!-- Start Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Start Date</h3>
                            <p class="text-lg text-gray-900">{{ $league->start_date?->format('M d, Y') ?? 'N/A' }}</p>
                        </div>

                        <!-- End Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">End Date</h3>
                            <p class="text-lg text-gray-900">{{ $league->end_date?->format('M d, Y') ?? 'N/A' }}</p>
                        </div>

                        <!-- Teams Count -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Teams</h3>
                            <p class="text-lg text-gray-900">{{ $league->teams->count() }}</p>
                        </div>

                        <!-- Created Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Created On</h3>
                            <p class="text-lg text-gray-900">{{ $league->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($league->description)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Description</h3>
                            <p class="text-gray-900">{{ $league->description }}</p>
                        </div>
                    @endif

                    <!-- Rules -->
                    @if($league->rules)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Rules</h3>
                            <p class="text-gray-900">{{ $league->rules }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Teams Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-xl font-bold mb-4 text-black">Teams in This League</h3>
                
                @if($league->teams->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Team Name</th>
                                    <th class="py-3 px-6 text-left">Sport</th>
                                    <th class="py-3 px-6 text-center">Members</th>
                                    <th class="py-3 px-6 text-center">Captain</th>
                                    <th class="py-3 px-6 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-black text-sm">
                                @foreach($league->teams as $team)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-3 px-6 text-left font-medium">{{ $team->name }}</td>
                                        <td class="py-3 px-6 text-left">{{ $team->sport->name }}</td>
                                        <td class="py-3 px-6 text-center">{{ $team->members->count() }}/{{ $team->max_players }}</td>
                                        <td class="py-3 px-6 text-center">{{ $team->captain?->first_name ?? 'N/A' }}</td>
                                        <td class="py-3 px-6 text-center">
                                            <span class="{{ $team->status == 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} py-1 px-3 rounded-full text-xs font-semibold">
                                                {{ ucfirst($team->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-gray-500">No teams in this league yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
