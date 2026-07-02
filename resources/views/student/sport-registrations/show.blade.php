@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Registration Details</h1>
                    <p class="mt-2 text-sm text-gray-600">View your sport registration information</p>
                </div>
                <a href="{{ route('student.sport-registrations.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Status Banner -->
            <div class="px-6 py-4 
                {{ $sportRegistration->status === 'pending' ? 'bg-yellow-50 border-b border-yellow-200' : '' }}
                {{ $sportRegistration->status === 'approved' ? 'bg-green-50 border-b border-green-200' : '' }}
                {{ $sportRegistration->status === 'rejected' ? 'bg-red-50 border-b border-red-200' : '' }}">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        @if($sportRegistration->status === 'pending')
                            <svg class="w-6 h-6 text-yellow-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-lg font-semibold text-yellow-800">Pending Review</span>
                        @elseif($sportRegistration->status === 'approved')
                            <svg class="w-6 h-6 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-lg font-semibold text-green-800">Approved</span>
                        @else
                            <svg class="w-6 h-6 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-lg font-semibold text-red-800">Rejected</span>
                        @endif
                    </div>
                    <span class="text-sm 
                        {{ $sportRegistration->status === 'pending' ? 'text-yellow-700' : '' }}
                        {{ $sportRegistration->status === 'approved' ? 'text-green-700' : '' }}
                        {{ $sportRegistration->status === 'rejected' ? 'text-red-700' : '' }}">
                        Submitted {{ $sportRegistration->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            <!-- Basic Information -->
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Basic Information</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Sport</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $sportRegistration->sport->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registration Type</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $sportRegistration->sport_type === 'individual' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($sportRegistration->sport_type) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Submission Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $sportRegistration->created_at->format('F d, Y h:i A') }}</dd>
                    </div>
                    @if($sportRegistration->reviewed_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Review Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $sportRegistration->reviewed_at->format('F d, Y h:i A') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Individual Sport Details -->
            @if($sportRegistration->sport_type === 'individual' && $sportRegistration->individual_details)
                <div class="p-6 border-b border-gray-200 bg-purple-50">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Individual Sport Details</h2>
                    <dl class="space-y-4">
                        @if(isset($sportRegistration->individual_details['experience_level']))
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Experience Level</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($sportRegistration->individual_details['experience_level']) }}</dd>
                            </div>
                        @endif
                        @if(isset($sportRegistration->individual_details['achievements']) && $sportRegistration->individual_details['achievements'])
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Achievements</dt>
                                <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $sportRegistration->individual_details['achievements'] }}</dd>
                            </div>
                        @endif
                        @if(isset($sportRegistration->individual_details['medical_conditions']) && $sportRegistration->individual_details['medical_conditions'])
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Medical Conditions</dt>
                                <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $sportRegistration->individual_details['medical_conditions'] }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <!-- Team Sport Details -->
            @if($sportRegistration->sport_type === 'team')
                <div class="p-6 border-b border-gray-200 bg-blue-50">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Team Sport Details</h2>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Team Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $sportRegistration->team_name ?? '-' }}</dd>
                        </div>
                        @if($sportRegistration->captain)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Team Captain</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $sportRegistration->captain->user->name ?? 'N/A' }}
                                    <span class="text-gray-500">({{ $sportRegistration->captain->registration_number ?? '-' }})</span>
                                </dd>
                            </div>
                        @endif
                        @if($sportRegistration->team_members && count($sportRegistration->team_members) > 0)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Team Members ({{ count($sportRegistration->team_members) }})</dt>
                                <dd class="mt-1">
                                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Registration Number</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200">
                                                @foreach($sportRegistration->team_members as $index => $member)
                                                    <tr>
                                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $index + 1 }}</td>
                                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $member['name'] }}</td>
                                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $member['registration_number'] }}</td>
                                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $member['position'] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <!-- Rejection Reason -->
            @if($sportRegistration->status === 'rejected' && $sportRegistration->rejection_reason)
                <div class="p-6 border-b border-gray-200 bg-red-50">
                    <h2 class="text-xl font-semibold text-red-900 mb-2">Rejection Reason</h2>
                    <p class="text-sm text-red-800 whitespace-pre-line">{{ $sportRegistration->rejection_reason }}</p>
                </div>
            @endif

            <!-- Actions -->
            <div class="p-6 bg-gray-50">
                <div class="flex items-center justify-end gap-3">
                    @if($sportRegistration->status === 'pending')
                        <form action="{{ route('student.sport-registrations.destroy', $sportRegistration) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to cancel this registration?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                Cancel Registration
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('student.sport-registrations.index') }}" 
                       class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
