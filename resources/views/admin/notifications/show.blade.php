@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Notification Details</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.notifications.edit', $notification->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <!-- Notification Details -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Title:</span>
                                    <span class="ml-2">{{ $notification->title }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Type:</span>
                                    <span class="ml-2">
                                        <span class="badge bg-{{ $notification->type_color }}">
                                            {{ ucfirst($notification->type) }}
                                        </span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Priority:</span>
                                    <span class="ml-2">
                                        <span class="badge bg-{{ $notification->priority_color }}">
                                            {{ ucfirst($notification->priority) }}
                                        </span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Status:</span>
                                    <form class="inline-block" method="POST" action="{{ route('admin.notifications.update-status', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $notification->is_active ? 0 : 1 }}">
                                        <button type="button" 
                                                class="toggle-status-btn ml-2 px-3 py-1 rounded-full text-xs font-medium {{ $notification->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $notification->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Timing</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Start Date:</span>
                                    <span class="ml-2">{{ $notification->start_date->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">End Date:</span>
                                    <span class="ml-2">{{ $notification->end_date ? $notification->end_date->format('M d, Y H:i') : 'Not set' }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Created At:</span>
                                    <span class="ml-2">{{ $notification->created_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Content -->
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold mb-2">Message Content</h3>
                        <div class="bg-white p-4 border rounded">
                            {{ $notification->message }}
                        </div>
                    </div>
                    
                <!-- Actions -->
                <div class="flex justify-end space-x-4">
                    <form action="{{ route('admin.notifications.broadcast', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Resend Notification
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                onclick="return confirm('Are you sure you want to delete this notification?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.toggle-status-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const form = this.closest('form');
        const statusInput = form.querySelector('input[name="status"]');
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status: statusInput.value,
                _method: 'PATCH'
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Update button appearance
                this.classList.remove('bg-green-100', 'text-green-800', 'bg-gray-100', 'text-gray-800');
                this.classList.add(data.new_status ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800');
                this.textContent = data.status_text;
                
                // Toggle the status value for next click
                statusInput.value = data.new_status ? 0 : 1;
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
@endpush

@endsection