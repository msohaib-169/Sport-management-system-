@extends('layouts.app')

@section('title', 'Performance Leaderboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">Performance Leaderboard</h2>
                        <p class="text-gray-600 text-sm mt-1">Student rankings by overall performance</p>
                    </div>
                    <a href="{{ route('admin.performance.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        ← Back
                    </a>
                </div>

                @if(empty($leaderboard) || count($leaderboard) === 0)
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4">
                        <p class="font-bold">No Data Available</p>
                        <p class="text-sm">Performance leaderboard is being calculated.</p>
                    </div>
                @else
                    <!-- Leaderboard Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Rank</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Department</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase">Score</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase">Rating</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase">Teams</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase">Win Rate</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($leaderboard as $index => $student)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-center font-semibold">
                                            @if($index === 0)
                                                <span class="text-2xl">🥇</span>
                                            @elseif($index === 1)
                                                <span class="text-2xl">🥈</span>
                                            @elseif($index === 2)
                                                <span class="text-2xl">🥉</span>
                                            @else
                                                #{{ $student['rank'] }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-gray-900">{{ $student['student_name'] }}</p>
                                            <p class="text-sm text-gray-600">{{ $student['email'] }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $student['department'] }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-bold rounded">{{ round($student['total_score'], 1) }}%</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded">{{ $student['performance_rating'] }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded">{{ $student['teams']['total_teams'] }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-semibold rounded">{{ round($student['matches']['win_rate'], 1) }}%</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('admin.performance.show', $student['student_id']) }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
