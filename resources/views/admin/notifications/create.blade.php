@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <!-- Form Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Create New Notification</h2>
                    <a href="{{ route('admin.notifications.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to List
                    </a>
                </div>
                 <!-- Add this block here -->
    @if(session('success'))
        <div class="mb-4 text-green-600 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 text-red-600 font-bold">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 text-red-600 font-bold">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

                <!-- Notification Form -->
                <form action="{{ route('admin.notifications.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title*</label>
                            <input type="text" name="title" id="title" 
                                   value="{{ old('title') }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <!-- Type -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type*</label>
                            <select name="type" id="type" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @foreach(\App\Models\Notification::TYPES as $value => $label)
                                    <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority*</label>
                            <select name="priority" id="priority" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @foreach(\App\Models\Notification::PRIORITIES as $value => $label)
                                    <option value="{{ $value }}" {{ old('priority') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Target Audience -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Target Audience*</label>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="radio" id="all_students" name="target_audience" value="all_students" 
                                           class="target-audience-radio"
                                           {{ old('target_audience', 'all_students') == 'all_students' ? 'checked' : '' }}>
                                    <label for="all_students" class="ml-2 block text-sm text-gray-700">
                                        All Students
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="specific_student" name="target_audience" value="specific_student"
                                           class="target-audience-radio"
                                           {{ old('target_audience') == 'specific_student' ? 'checked' : '' }}>
                                    <label for="specific_student" class="ml-2 block text-sm text-gray-700">
                                        Specific Student
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Student Selection (Conditional) -->
                        <div id="student_selection" class="{{ old('target_audience') == 'specific_student' ? '' : 'hidden' }}">
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Select Student*</label>
                            <select name="student_id" id="student_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">-- Select Student --</option>
                                @foreach(\App\Models\Student::with('user')->join('users', 'students.user_id', '=', 'users.id')->orderBy('users.name')->select('students.*')->get() as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->user->name }} ({{ $student->user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Start/End Date -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date*</label>
                            <input type="datetime-local" name="start_date" id="start_date" 
                                   value="{{ old('start_date', now()->format('Y-m-d\TH:i')) }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="text-xs text-gray-500 mt-1">
                                Start date must be in the future (current time: {{ now()->format('M d, Y H:i') }})
                            </p>
                        </div>
                        
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                            <input type="datetime-local" name="end_date" id="end_date"
                                   value="{{ old('end_date', now()->addWeek()->format('Y-m-d\TH:i')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                    </div>
                    
                    <!-- Message -->
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message*</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('message') }}</textarea>
                    </div>
                    
                    <!-- Hidden fields for backend processing -->
                    <input type="hidden" name="is_for_all_students" id="is_for_all_students" value="1">
                    
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create Notification
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle student selection based on target audience
        const targetAudienceRadios = document.querySelectorAll('.target-audience-radio');
        const studentSelection = document.getElementById('student_selection');
        const isForAllStudents = document.getElementById('is_for_all_students');
        const studentIdSelect = document.getElementById('student_id');
        
        function updateStudentSelection() {
            const selectedValue = document.querySelector('input[name="target_audience"]:checked').value;
            
            if (selectedValue === 'specific_student') {
                studentSelection.classList.remove('hidden');
                studentIdSelect.required = true;
                isForAllStudents.value = '0';
            } else {
                studentSelection.classList.add('hidden');
                studentIdSelect.required = false;
                isForAllStudents.value = '1';
            }
        }
        
        // Add event listeners
        targetAudienceRadios.forEach(radio => {
            radio.addEventListener('change', updateStudentSelection);
        });
        
        // Initialize on page load
        updateStudentSelection();
    });
</script>
@endpush
@endsection