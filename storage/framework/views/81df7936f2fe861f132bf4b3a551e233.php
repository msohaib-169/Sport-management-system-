<!-- resources/views/admin/users/show.blade.php -->


<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">User Details</h2>
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit User
                        </a>
                        <a href="<?php echo e(route('admin.users.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <!-- User Details -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Name:</span>
                                    <span class="ml-2"><?php echo e($user->name); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Email:</span>
                                    <span class="ml-2"><?php echo e($user->email); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Role:</span>
                                    <span class="ml-2">
                                        <span class="<?php echo e($user->role == 'admin' ? 'bg-purple-200 text-purple-800' : 'bg-green-200 text-green-800'); ?> py-1 px-3 rounded-full text-xs">
                                            <?php echo e(ucfirst($user->role)); ?>

                                        </span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Department:</span>
                                    <span class="ml-2"><?php echo e($user->department ? $user->department->name : 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Registration Number:</span>
                                    <span class="ml-2"><?php echo e($user->registration_number ?? 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Gender:</span>
                                    <span class="ml-2"><?php echo e(ucfirst($user->gender ?? 'Not specified')); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Account Created:</span>
                                    <span class="ml-2"><?php echo e($user->created_at->format('F d, Y')); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <?php if($user->role == 'student'): ?>
                                <h3 class="text-lg font-semibold mb-4">Student Information</h3>
                                <div class="space-y-3">
                                    <!-- Team Memberships -->
                                    <div>
                                        <span class="text-gray-600 font-medium">Team Memberships:</span>
                                        <span class="ml-2"><?php echo e($user->teams->count()); ?></span>
                                    </div>
                                    
                                    <!-- Teams as Captain -->
                                    <div>
                                        <span class="text-gray-600 font-medium">Teams as Captain:</span>
                                        <span class="ml-2"><?php echo e($user->captainedTeams->count()); ?></span>
                                    </div>
                                    
                                    <!-- View Teams Button -->
                                    <?php if($user->teams->count() > 0 || $user->captainedTeams->count() > 0): ?>
                                        <div class="mt-2">
                                            <span class="text-sm text-gray-500">Teams details available</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php elseif($user->role == 'admin'): ?>
                                <h3 class="text-lg font-semibold mb-4">Admin Information</h3>
                                <div class="space-y-3">
                                    <!-- Events Created -->
                                    <div>
                                        <span class="text-gray-600 font-medium">Events Created:</span>
                                        <span class="ml-2"><?php echo e($user->events->count() ?? 0); ?></span>
                                    </div>
                                    
                                    <!-- View Events Button -->
                                    <?php if(isset($user->events) && $user->events->count() > 0): ?>
                                        <div class="mt-2">
                                            <span class="text-sm text-gray-500">Events details available</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Actions Section -->
                <div class="mt-8 flex justify-end space-x-4">
                    <?php if($user->id != auth()->id()): ?>
                        <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Delete User
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/users/show.blade.php ENDPATH**/ ?>