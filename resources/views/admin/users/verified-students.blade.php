@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Verified Students</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.users.pending-verification') }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Pending Verification
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            All Users
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Students Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Student Info</th>
                                <th class="py-3 px-6 text-left">Department</th>
                                <th class="py-3 px-6 text-left">Registration</th>
                                <th class="py-3 px-6 text-left">Verified</th>
                                <th class="py-3 px-6 text-left">Verified By</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            @forelse($students as $student)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-green-600 font-semibold">{{ substr($student->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-medium">{{ $student->name }}</div>
                                            <div class="text-gray-500">{{ $student->email }}</div>
                                            @if($student->gender)
                                                <div class="text-xs text-gray-400">{{ ucfirst($student->gender) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6">
                                    {{ $student->department->name ?? 'Not Assigned' }}
                                </td>
                                <td class="py-3 px-6">
                                    <div class="font-medium">{{ $student->registration_number }}</div>
                                </td>
                                <td class="py-3 px-6">
                                    <div class="flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        {{ $student->verified_at->format('M d, Y') }}
                                    </div>
                                </td>
                                <td class="py-3 px-6">
                                    {{ $student->verifiedBy->name ?? 'Unknown' }}
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex item-center justify-center space-x-2">
                                        <!-- View Details -->
                                        <a href="{{ route('admin.users.show', $student->id) }}" 
                                           class="bg-blue-500 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded">
                                            View
                                        </a>
                                        
                                        <!-- Unverify Button -->
                                        <button onclick="openUnverifyModal({{ $student->id }}, '{{ $student->name }}')" 
                                                class="bg-red-500 hover:bg-red-700 text-white text-xs px-3 py-1 rounded">
                                            Unverify
                                        </button>
                                        
                                        @if($student->verification_notes)
                                            <!-- View Notes -->
                                            <button onclick="showNotes('{{ addslashes($student->verification_notes) }}')" 
                                                    class="bg-gray-500 hover:bg-gray-700 text-white text-xs px-3 py-1 rounded">
                                                Notes
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-500">
                                    No verified students found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Unverify Modal -->
<div id="unverifyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg font-medium text-gray-900" id="unverifyModalTitle">Unverify Student</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="unverifyModalMessage">
                    Are you sure you want to remove verification from this student?
                </p>
            </div>
            <form id="unverifyForm" method="POST">
                @csrf
                <div class="mt-4">
                    <label for="unverify_notes" class="block text-sm font-medium text-gray-700 mb-1">Reason (Optional)</label>
                    <textarea name="verification_notes" id="unverify_notes" rows="3"
                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                              placeholder="Reason for removing verification..."></textarea>
                </div>
                <div class="items-center px-4 py-3">
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Remove Verification
                    </button>
                    <button type="button" onclick="closeUnverifyModal()" class="mt-3 px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Notes Modal -->
<div id="notesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Verification Notes</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-700" id="notesContent"></p>
            </div>
            <div class="mt-4 text-center">
                <button type="button" onclick="closeNotesModal()" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openUnverifyModal(studentId, studentName) {
    document.getElementById('unverifyModalTitle').textContent = 'Unverify Student';
    document.getElementById('unverifyModalMessage').textContent = `Are you sure you want to remove verification from ${studentName}?`;
    document.getElementById('unverifyForm').action = `/admin/users/${studentId}/unverify`;
    document.getElementById('unverifyModal').classList.remove('hidden');
}

function closeUnverifyModal() {
    document.getElementById('unverifyModal').classList.add('hidden');
    document.getElementById('unverify_notes').value = '';
}

function showNotes(notes) {
    document.getElementById('notesContent').textContent = notes;
    document.getElementById('notesModal').classList.remove('hidden');
}

function closeNotesModal() {
    document.getElementById('notesModal').classList.add('hidden');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const unverifyModal = document.getElementById('unverifyModal');
    const notesModal = document.getElementById('notesModal');
    
    if (event.target == unverifyModal) {
        closeUnverifyModal();
    }
    if (event.target == notesModal) {
        closeNotesModal();
    }
}
</script>
@endsection