@extends('layouts.app')

@section('title', 'Compare Student Performance')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold">Compare Student Performance</h2>
                <p class="text-gray-600 text-sm mt-1">Head-to-head performance analysis</p>
            </div>
            <a href="{{ route('admin.performance.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Back
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Selection Form -->
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Student 1</label>
                        <select name="student1_id" class="w-full px-4 py-2 border border-gray-300 rounded bg-white" required>
                            <option value="">Select Student</option>
                            @foreach($studentsForCompare as $stud)
                                <option value="{{ $stud->id }}" {{ request('student1_id') == $stud->id ? 'selected' : '' }}>
                                    {{ $stud->name }} ({{ $stud->registration_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Student 2</label>
                        <select name="student2_id" class="w-full px-4 py-2 border border-gray-300 rounded bg-white" required>
                            <option value="">Select Student</option>
                            @foreach($studentsForCompare as $stud)
                                <option value="{{ $stud->id }}" {{ request('student2_id') == $stud->id ? 'selected' : '' }}>
                                    {{ $stud->name }} ({{ $stud->registration_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Compare
                        </button>
                    </div>
                </form>

                @if(!empty($student1) && !empty($student2) && !empty($comparison))
                    <!-- Student Scores Head-to-Head -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Student 1 Card -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-semibold text-lg text-gray-900 mb-2">{{ $student1Identity['name'] ?? ('Student ' . $student1->id) }}</h3>
                            <p class="text-sm text-gray-600 mb-1">{{ $student1Identity['email'] ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500 mb-4">Reg #: {{ $student1Identity['registration_number'] ?? 'Not Assigned' }}</p>
                            <div class="bg-blue-50 rounded p-3">
                                <p class="text-gray-600 text-xs uppercase tracking-wide">Score</p>
                                <p class="text-3xl font-bold text-blue-600">{{ round($comparison['student1']['total_score'] ?? 0, 1) }}%</p>
                            </div>
                        </div>

                        <!-- VS Card -->
                        <div class="border border-gray-200 rounded-lg p-4 flex flex-col justify-center items-center">
                            <p class="text-4xl font-bold text-gray-400 mb-2">VS</p>
                            @if($comparison['student1']['total_score'] > $comparison['student2']['total_score'])
                                <p class="text-sm font-semibold text-blue-600">Student 1 Stronger ✓</p>
                            @elseif($comparison['student2']['total_score'] > $comparison['student1']['total_score'])
                                <p class="text-sm font-semibold text-purple-600">Student 2 Stronger ✓</p>
                            @else
                                <p class="text-sm font-semibold text-gray-600">Tied</p>
                            @endif
                        </div>

                        <!-- Student 2 Card -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-semibold text-lg text-gray-900 mb-2">{{ $student2Identity['name'] ?? ('Student ' . $student2->id) }}</h3>
                            <p class="text-sm text-gray-600 mb-1">{{ $student2Identity['email'] ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500 mb-4">Reg #: {{ $student2Identity['registration_number'] ?? 'Not Assigned' }}</p>
                            <div class="bg-purple-50 rounded p-3">
                                <p class="text-gray-600 text-xs uppercase tracking-wide">Score</p>
                                <p class="text-3xl font-bold text-purple-600">{{ round($comparison['student2']['total_score'] ?? 0, 1) }}%</p>
                            </div>
                        </div>
                    </div>

                    <!-- Metrics Comparison Table -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @php
                            $metrics = [
                                ['label' => 'Match Performance', 'key' => 'match_performance'],
                                ['label' => 'Team Rating', 'key' => 'team_rating'],
                                ['label' => 'Event Participation', 'key' => 'event_participation'],
                                ['label' => 'Consistency', 'key' => 'consistency'],
                            ];
                        @endphp

                        @foreach($metrics as $metric)
                            @php
                                $s1_val = $comparison['metrics_comparison'][$metric['key']]['student1'] ?? 0;
                                $s2_val = $comparison['metrics_comparison'][$metric['key']]['student2'] ?? 0;
                                $winner = $s1_val > $s2_val ? 'student1' : ($s2_val > $s1_val ? 'student2' : 'tie');
                            @endphp
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 mb-4">{{ $metric['label'] }}</h4>
                                <div class="space-y-3">
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <span class="text-sm text-gray-700">{{ $student1Identity['name'] ?? ('Student ' . $student1->id) }}</span>
                                            <span class="text-sm font-semibold {{ $winner === 'student1' ? 'text-blue-600' : 'text-gray-600' }}">
                                                {{ round($s1_val, 1) }}{{ in_array($metric['key'], ['team_rating']) ? '/100' : '%' }}
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ min($s1_val, 100) }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <span class="text-sm text-gray-700">{{ $student2Identity['name'] ?? ('Student ' . $student2->id) }}</span>
                                            <span class="text-sm font-semibold {{ $winner === 'student2' ? 'text-purple-600' : 'text-gray-600' }}">
                                                {{ round($s2_val, 1) }}{{ in_array($metric['key'], ['team_rating']) ? '/100' : '%' }}
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-500 h-2 rounded-full" style="width: {{ min($s2_val, 100) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif(request()->has('student1_id') && request()->has('student2_id'))
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4">
                        <p class="font-bold">No Comparison Data</p>
                        <p class="text-sm">Unable to fetch comparison data. Please try again.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
