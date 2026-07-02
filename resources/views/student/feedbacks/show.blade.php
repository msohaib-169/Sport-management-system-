@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Feedback Details</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('student.feedbacks.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Back to My Feedbacks
                        </a>
                        <a href="{{ route('student.feedbacks.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Submit New Feedback
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Feedback Information -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Feedback Information</h3>
                        <div class="space-y-2">
                            <div>
                                <span class="font-medium text-gray-700">Submitted At:</span>
                                <span class="text-gray-900">
                                    {{ $feedback->submitted_at ? $feedback->submitted_at->format('d M Y, H:i') : ($feedback->created_at ? $feedback->created_at->format('d M Y, H:i') : 'N/A') }}
                                </span>
                            </div>
                            @if($feedback->event)
                            <div>
                                <span class="font-medium text-gray-700">Related Event:</span>
                                <span class="text-gray-900">{{ $feedback->event->name }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Status Information -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Status</h3>
                        <div class="space-y-2">
                            <div>
                                <span class="font-medium text-gray-700">Status:</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Submitted
                                </span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Type:</span>
                                <span class="text-gray-900">
                                    {{ $feedback->event_id ? 'Event Feedback' : 'General Feedback' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Content -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Your Feedback</h3>
                    <div class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $feedback->feedback_text }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-between">
                    <a href="{{ route('student.feedbacks.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to My Feedbacks
                    </a>
                    <a href="{{ route('student.feedbacks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Submit Another Feedback
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection