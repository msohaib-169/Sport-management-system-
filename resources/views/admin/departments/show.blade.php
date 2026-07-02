@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Department Details</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.departments.edit', $department->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit Department
                        </a>
                        <a href="{{ route('admin.departments.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <!-- Department Details -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Name:</span>
                                    <span class="ml-2">{{ $department->name }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Status:</span>
                                    <span class="ml-2">
                                        <span class="{{ $department->status == 'active' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} py-1 px-3 rounded-full text-xs">
                                            {{ ucfirst($department->status) }}
                                        </span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Created At:</span>
                                    <span class="ml-2">{{ $department->created_at->format('F d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Last Updated:</span>
                                    <span class="ml-2">{{ $department->updated_at->format('F d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Actions Section -->
                <div class="mt-8 flex justify-end space-x-4">
                    <form action="{{ route('admin.departments.destroy', $department->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this department? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Delete Department
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection