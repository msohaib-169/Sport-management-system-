@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-black">{{ $sport->name }}</h2>
                        <p class="text-gray-600 mt-1">Sport ID: {{ $sport->id }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.sports.edit', $sport->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('admin.sports.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Type -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Type</h3>
                            <p class="text-lg">
                                <span class="{{ $sport->type == 'team' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }} py-1 px-3 rounded-full text-sm font-semibold">
                                    {{ ucfirst($sport->type) }}
                                </span>
                            </p>
                        </div>

                        <!-- Player Limits -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Player Limits</h3>
                            <p class="text-lg text-gray-900">{{ $sport->min_players }} - {{ $sport->max_players }} players</p>
                        </div>

                        <!-- Events Count -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Associated Events</h3>
                            <p class="text-lg text-gray-900">{{ $sport->events_count }}</p>
                        </div>

                        <!-- Created Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Created On</h3>
                            <p class="text-lg text-gray-900">{{ $sport->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($sport->description)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Description</h3>
                            <p class="text-gray-900">{{ $sport->description }}</p>
                        </div>
                    @endif

                    <!-- Rules -->
                    @if($sport->rules)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Rules</h3>
                            <p class="text-gray-900">{{ $sport->rules }}</p>
                        </div>
                    @endif

                    <!-- Equipment -->
                    @if($sport->equipment_needed)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Equipment Needed</h3>
                            <p class="text-gray-900">{{ $sport->equipment_needed }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Events Table -->
        @if($sport->events_count > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4 text-black">Associated Events</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Event Name</th>
                                    <th class="py-3 px-6 text-center">Status</th>
                                    <th class="py-3 px-6 text-center">Start Date</th>
                                </tr>
                            </thead>
                            <tbody class="text-black text-sm">
                                @foreach($sport->events as $event)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-3 px-6 text-left">{{ $event->name }}</td>
                                        <td class="py-3 px-6 text-center">
                                            <span class="{{ strtolower($event->status) == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} py-1 px-3 rounded-full text-xs font-semibold">
                                                {{ ucfirst($event->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-6 text-center">{{ $event->start_date ? $event->start_date->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
