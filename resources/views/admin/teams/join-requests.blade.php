@extends('layouts.app')

@section('title', 'Team Join Requests')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-black">Team Join Requests</h2>
                        <p class="text-sm text-gray-600 mt-1">Review and manage student requests to join teams.</p>
                    </div>
                    <a href="{{ route('admin.teams.index') }}" class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Manage Teams
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.teams.join-requests') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div>
                        <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-1">Sport</label>
                        <select name="sport_id" id="sport_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                            <option value="">All Sports</option>
                            @foreach($sports as $sport)
                                <option value="{{ $sport->id }}" {{ request('sport_id') == $sport->id ? 'selected' : '' }}>
                                    {{ $sport->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="team_id" class="block text-sm font-medium text-gray-700 mb-1">Team</label>
                        <select name="team_id" id="team_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                            <option value="">All Teams</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }} ({{ $team->sport->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Filter
                        </button>
                    </div>
                </form>

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-black">
                        Join Requests
                        @if(request('status'))
                            - {{ ucfirst(request('status')) }}
                        @else
                            - Pending
                        @endif
                    </h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                        {{ $joinRequests->total() }} total
                    </span>
                </div>

                @if($joinRequests->count() > 0)
                    <div class="space-y-4">
                        @foreach($joinRequests as $joinRequest)
                            <div class="border border-gray-200 rounded-lg p-5 bg-white shadow-sm">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                    <div class="flex-1 space-y-3">
                                        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-900">{{ $joinRequest->student->user->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ $joinRequest->student->user->email }}</p>
                                                <p class="text-sm text-gray-500">{{ $joinRequest->student->department->name ?? 'No Department' }}</p>
                                            </div>
                                            <div class="flex gap-2 flex-wrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $joinRequest->team->sport->name }}
                                                </span>
                                                @if($joinRequest->status === 'pending')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                                @elseif($joinRequest->status === 'approved')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                            <div class="bg-gray-50 rounded-lg p-3">
                                                <p class="text-gray-500">Team</p>
                                                <p class="font-medium text-gray-900">{{ $joinRequest->team->name }}</p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    {{ $joinRequest->team->getCurrentPlayerCount() }}/{{ $joinRequest->team->max_players }} members
                                                </p>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-3">
                                                <p class="text-gray-500">Requested At</p>
                                                <p class="font-medium text-gray-900">{{ $joinRequest->created_at->format('M d, Y') }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{ $joinRequest->created_at->format('H:i') }}</p>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-3">
                                                <p class="text-gray-500">Student ID</p>
                                                <p class="font-medium text-gray-900">{{ $joinRequest->student->id }}</p>
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 rounded-lg p-3">
                                            <p class="text-sm font-medium text-gray-700 mb-1">Message</p>
                                            <p class="text-sm text-gray-600">
                                                {{ $joinRequest->message ?: 'No message provided.' }}
                                            </p>
                                        </div>

                                        @if(!$joinRequest->isPending())
                                            <div class="bg-indigo-50 rounded-lg p-3">
                                                <p class="text-sm font-medium text-indigo-900 mb-1">Admin Response</p>
                                                <p class="text-sm text-indigo-800">
                                                    {{ $joinRequest->admin_response ?: 'No response message.' }}
                                                </p>
                                                @if($joinRequest->responded_at)
                                                    <p class="text-xs text-indigo-600 mt-2">
                                                        Responded: {{ $joinRequest->responded_at->format('M d, Y H:i') }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    @if($joinRequest->isPending())
                                        <div class="w-full lg:w-96 space-y-4">
                                            <form action="{{ route('admin.teams.approve-join-request', $joinRequest) }}" method="POST" class="border border-green-200 rounded-lg p-4 bg-green-50">
                                                @csrf
                                                <h5 class="text-sm font-semibold text-green-900 mb-2">Approve Request</h5>
                                                <textarea name="admin_response" rows="3" class="w-full rounded-md border-green-300 shadow-sm focus:border-green-400 focus:ring focus:ring-green-200 focus:ring-opacity-50 text-sm" placeholder="Welcome message or joining instructions..."></textarea>
                                                <button type="submit" class="mt-3 w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                                                    Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.teams.reject-join-request', $joinRequest) }}" method="POST" class="border border-red-200 rounded-lg p-4 bg-red-50">
                                                @csrf
                                                <h5 class="text-sm font-semibold text-red-900 mb-2">Reject Request</h5>
                                                <textarea name="admin_response" rows="3" required class="w-full rounded-md border-red-300 shadow-sm focus:border-red-400 focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm" placeholder="Provide a reason for rejection..."></textarea>
                                                <button type="submit" class="mt-3 w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $joinRequests->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        <h4 class="text-lg font-medium text-gray-700">No join requests found</h4>
                        <p class="mt-2 text-sm text-gray-500">
                            @if(request('status'))
                                No {{ request('status') }} join requests match your filters.
                            @else
                                No pending join requests at the moment.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection