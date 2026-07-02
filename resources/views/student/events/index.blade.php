@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Events and Schedules</h1>
                <p class="text-sm text-gray-600 mt-1">
                    One combined timeline of upcoming events and your team schedules.
                </p>
            </div>

            <div class="p-6">
                @if($items->isEmpty())
                    <div class="rounded-lg border border-dashed border-gray-300 p-10 text-center">
                        <p class="text-gray-700 font-medium">No upcoming events or schedules found.</p>
                        <p class="text-sm text-gray-500 mt-1">Please check back later for updates.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($items as $item)
                            @if($item['type'] === 'event')
                                @php($event = $item['data'])
                                @php($isCompleted = $event->status === 'completed')
                                <div class="rounded-lg border p-4 {{ $isCompleted ? 'border-gray-200 bg-gray-50' : 'border-green-100 bg-green-50' }}">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide {{ $isCompleted ? 'text-gray-600' : 'text-green-700' }}">Event</p>
                                            <h2 class="text-lg font-semibold text-gray-900 mt-1">
                                                {{ $event->title }}
                                            </h2>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ optional($event->sport)->name ?? 'Sport not set' }}
                                                @if($event->schedule && $event->schedule->scheduled_date)
                                                    • {{ $event->schedule->scheduled_date->format('M d, Y') }}
                                                    @if($event->schedule->scheduled_time)
                                                        • {{ \Carbon\Carbon::parse($event->schedule->scheduled_time)->format('h:i A') }}
                                                    @endif
                                                @else
                                                    • {{ $event->created_at->format('M d, Y') }}
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-700 mt-2">
                                                @if($event->schedule && $event->schedule->venue)
                                                    Venue: {{ $event->schedule->venue->name }}
                                                @else
                                                    {{ $event->description ?? 'No description' }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $isCompleted ? 'bg-gray-200 text-gray-700' : 'bg-green-100 text-green-700' }}">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                @php($schedule = $item['data'])
                                @php($isCompleted = optional($schedule->event)->status === 'completed')
                                <div class="rounded-lg border p-4 {{ $isCompleted ? 'border-gray-200 bg-gray-50' : 'border-green-100 bg-green-50' }}">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide {{ $isCompleted ? 'text-gray-600' : 'text-green-700' }}">Schedule</p>
                                            <h2 class="text-lg font-semibold text-gray-900 mt-1">
                                                {{ optional(optional($schedule->event)->team1)->name ?? 'TBD' }}
                                                vs
                                                {{ optional(optional($schedule->event)->team2)->name ?? 'TBD' }}
                                            </h2>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ optional(optional($schedule->event)->sport)->name ?? 'Sport not set' }}
                                                • {{ optional($schedule->scheduled_date)->format('M d, Y') }}
                                                @if($schedule->scheduled_time)
                                                    • {{ \Carbon\Carbon::parse($schedule->scheduled_time)->format('h:i A') }}
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-700 mt-2">
                                                Venue: {{ optional($schedule->venue)->name ?? 'TBD' }}
                                            </p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $isCompleted ? 'bg-gray-200 text-gray-700' : 'bg-green-100 text-green-700' }}">
                                            {{ ucfirst($schedule->event->status ?? $schedule->status ?? 'scheduled') }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
