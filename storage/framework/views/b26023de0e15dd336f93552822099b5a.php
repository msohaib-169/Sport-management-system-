

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Registration Details</h1>
                    <p class="mt-2 text-sm text-gray-600">Review sport registration information</p>
                </div>
                <a href="<?php echo e(route('admin.sport-registrations.index')); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if(session('success')): ?>
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Registration Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <!-- Status Banner -->
                    <div class="px-6 py-4 
                        <?php echo e($sportRegistration->status === 'pending' ? 'bg-yellow-50 border-b border-yellow-200' : ''); ?>

                        <?php echo e($sportRegistration->status === 'approved' ? 'bg-green-50 border-b border-green-200' : ''); ?>

                        <?php echo e($sportRegistration->status === 'rejected' ? 'bg-red-50 border-b border-red-200' : ''); ?>">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <?php if($sportRegistration->status === 'pending'): ?>
                                    <svg class="w-6 h-6 text-yellow-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-lg font-semibold text-yellow-800">Pending Review</span>
                                <?php elseif($sportRegistration->status === 'approved'): ?>
                                    <svg class="w-6 h-6 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-lg font-semibold text-green-800">Approved</span>
                                <?php else: ?>
                                    <svg class="w-6 h-6 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-lg font-semibold text-red-800">Rejected</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Basic Information -->
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Basic Information</h2>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Sport</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold"><?php echo e($sportRegistration->sport->name); ?></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Registration Type</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?php echo e($sportRegistration->sport_type === 'individual' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>">
                                        <?php echo e(ucfirst($sportRegistration->sport_type)); ?>

                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Submission Date</dt>
                                <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->created_at->format('F d, Y h:i A')); ?></dd>
                            </div>
                            <?php if($sportRegistration->reviewed_at): ?>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Review Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->reviewed_at->format('F d, Y h:i A')); ?></dd>
                                </div>
                                <?php if($sportRegistration->reviewer): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Reviewed By</dt>
                                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->reviewer->name); ?></dd>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </dl>
                    </div>

                    <!-- Individual Sport Details -->
                    <?php if($sportRegistration->sport_type === 'individual' && $sportRegistration->individual_details): ?>
                        <div class="p-6 border-b border-gray-200 bg-purple-50">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Individual Sport Details</h2>
                            <dl class="space-y-4">
                                <?php if(isset($sportRegistration->individual_details['experience_level'])): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Experience Level</dt>
                                        <dd class="mt-1 text-sm text-gray-900"><?php echo e(ucfirst($sportRegistration->individual_details['experience_level'])); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if(isset($sportRegistration->individual_details['achievements']) && $sportRegistration->individual_details['achievements']): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Achievements</dt>
                                        <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line"><?php echo e($sportRegistration->individual_details['achievements']); ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if(isset($sportRegistration->individual_details['medical_conditions']) && $sportRegistration->individual_details['medical_conditions']): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Medical Conditions</dt>
                                        <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line"><?php echo e($sportRegistration->individual_details['medical_conditions']); ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                    <?php endif; ?>

                    <!-- Team Sport Details -->
                    <?php if($sportRegistration->sport_type === 'team'): ?>
                        <div class="p-6 border-b border-gray-200 bg-blue-50">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Team Sport Details</h2>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Team Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold"><?php echo e($sportRegistration->team_name ?? '-'); ?></dd>
                                </div>
                                <?php if($sportRegistration->captain): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Team Captain</dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($sportRegistration->captain->user->name ?? 'N/A'); ?>

                                            <span class="text-gray-500">(<?php echo e($sportRegistration->captain->registration_number ?? '-'); ?>)</span>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                                <?php if($sportRegistration->team_members && count($sportRegistration->team_members) > 0): ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 mb-2">Team Members (<?php echo e(count($sportRegistration->team_members)); ?>)</dt>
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
                                                        <?php $__currentLoopData = $sportRegistration->team_members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr>
                                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e($index + 1); ?></td>
                                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e($member['name']); ?></td>
                                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e($member['registration_number']); ?></td>
                                                                <td class="px-4 py-2 text-sm text-gray-500"><?php echo e($member['position'] ?? '-'); ?></td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                    <?php endif; ?>

                    <!-- Rejection Reason -->
                    <?php if($sportRegistration->status === 'rejected' && $sportRegistration->rejection_reason): ?>
                        <div class="p-6 bg-red-50">
                            <h2 class="text-xl font-semibold text-red-900 mb-2">Rejection Reason</h2>
                            <p class="text-sm text-red-800 whitespace-pre-line"><?php echo e($sportRegistration->rejection_reason); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Student Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold"><?php echo e($sportRegistration->student->user->name); ?></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->student->user->email); ?></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Registration Number</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->student->registration_number); ?></dd>
                        </div>
                        <?php if($sportRegistration->student->department): ?>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department</dt>
                                <dd class="mt-1 text-sm text-gray-900"><?php echo e($sportRegistration->student->department->name); ?></dd>
                            </div>
                        <?php endif; ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Verification Status</dt>
                            <dd class="mt-1">
                                <?php if($sportRegistration->student->is_verified): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Verified
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Not Verified
                                    </span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Actions -->
                <?php if($sportRegistration->status === 'pending'): ?>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                        <div class="space-y-3">
                            <form action="<?php echo e(route('admin.sport-registrations.approve', $sportRegistration)); ?>" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to approve this registration?');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" 
                                        class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Approve Registration
                                </button>
                            </form>
                            <button onclick="openRejectModal()" 
                                    class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                Reject Registration
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Delete Option -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Danger Zone</h3>
                    <form action="<?php echo e(route('admin.sport-registrations.destroy', $sportRegistration)); ?>" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this registration? This action cannot be undone.');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 font-medium rounded-lg transition-colors duration-200">
                            Delete Registration
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form action="<?php echo e(route('admin.sport-registrations.reject', $sportRegistration)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Reject Registration</h3>
                <div>
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Rejection Reason (Optional)
                    </label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="4"
                              placeholder="Provide a reason for rejection..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"></textarea>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-3 rounded-b-lg">
                <button type="button" onclick="closeRejectModal()" 
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors duration-200">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200">
                    Reject Registration
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal() {
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejection_reason').value = '';
}

// Close modal on outside click
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/sport-registrations/show.blade.php ENDPATH**/ ?>