<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <?php if(session('success') || session('error') || session('info')): ?>
            <div id="toast" class="fixed top-4 right-4 z-50 max-w-sm w-full">
                <div class="rounded-lg shadow-lg px-4 py-3 bg-white border border-gray-200">
                    <?php if(session('success')): ?>
                        <p class="text-sm font-medium text-green-700"><?php echo e(session('success')); ?></p>
                    <?php elseif(session('error')): ?>
                        <p class="text-sm font-medium text-red-700"><?php echo e(session('error')); ?></p>
                    <?php else: ?>
                        <p class="text-sm font-medium text-blue-700"><?php echo e(session('info')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast');
                    if (toast) {
                        toast.remove();
                    }
                }, 5000);
            </script>
        <?php endif; ?>
        <!-- My Teams Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">My Teams</h2>
                    <div class="flex items-center space-x-4">
                        <?php if($canCreateTeam): ?>
                            <a href="<?php echo e(route('student.teams.create')); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i>Create Team
                            </a>
                        <?php endif; ?>
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            <?php if($canCreateTeam): ?>
                                You can create teams or request to join existing ones.
                            <?php else: ?>
                                You need approved event registrations to create teams.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $myTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="bg-white border rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
                            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800"><?php echo e($team->name); ?></h3>
                                    <p class="text-sm text-gray-600 flex items-center mt-1">
                                        <?php echo e($team->sport->name ?? 'N/A'); ?>

                                        <?php if($team->team_type): ?>
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                <?php echo e($team->team_type === 'individual' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'); ?>">
                                                <?php echo e(ucfirst($team->team_type)); ?>

                                            </span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo e($team->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($team->status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                        'bg-yellow-100 text-yellow-800')); ?>">
                                    <?php echo e(ucfirst($team->status)); ?>

                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-600 mb-4">
                                    <div>
                                        <span class="font-medium">Captain:</span>
                                        <p><?php echo e($team->captain?->full_name ?? 'Not Assigned'); ?></p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Vice Captain:</span>
                                        <p><?php echo e($team->viceCaptain?->full_name ?? 'Not Assigned'); ?></p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Members:</span>
                                        <p><?php echo e($team->getCurrentPlayerCount()); ?>/<?php echo e($team->max_players); ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div class="text-xs text-gray-500">
                                        Captain: <?php echo e($team->captain?->full_name ?? 'Not Assigned'); ?>

                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(route('student.teams.show', $team)); ?>" class="bg-blue-500 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded">
                                            View Details
                                        </a>
                                        <?php if($team->captain_id == auth()->user()->student->id): ?>
                                            <a href="<?php echo e(route('student.teams.edit', $team)); ?>" class="bg-yellow-500 hover:bg-yellow-700 text-white text-xs px-3 py-1 rounded">
                                                Edit
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center p-6 bg-gray-50 border rounded-lg">
                            <p class="text-gray-500">You are not a member of any teams yet.</p>
                            <p class="text-sm text-gray-400 mt-2">Browse available teams below and request to join one!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Available Teams Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-6">Available Teams</h2>
                
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $allTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="bg-white border rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
                            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800"><?php echo e($team->name); ?></h3>
                                    <p class="text-sm text-gray-600 flex items-center mt-1">
                                        <?php echo e($team->sport->name ?? 'N/A'); ?>

                                        <?php if($team->team_type): ?>
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                <?php echo e($team->team_type === 'individual' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'); ?>">
                                                <?php echo e(ucfirst($team->team_type)); ?>

                                            </span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo e($team->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($team->status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                        'bg-yellow-100 text-yellow-800')); ?>">
                                    <?php echo e(ucfirst($team->status)); ?>

                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-600 mb-4">
                                    <div>
                                        <span class="font-medium">Captain:</span>
                                        <p><?php echo e($team->captain?->full_name ?? 'Not Assigned'); ?></p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Vice Captain:</span>
                                        <p><?php echo e($team->viceCaptain?->full_name ?? 'Not Assigned'); ?></p>
                                    </div>
                                    <div>
                                        <span class="font-medium">Members:</span>
                                        <p><?php echo e($team->getCurrentPlayerCount()); ?>/<?php echo e($team->max_players); ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div class="text-xs text-gray-500">
                                        Created by: <?php echo e($team->creator?->full_name ?? 'Admin'); ?>

                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(route('student.teams.show', $team)); ?>" class="bg-gray-500 hover:bg-gray-700 text-white text-xs px-3 py-1 rounded">
                                            View Details
                                        </a>
                                        
                                        <?php
                                            $joinRequest = $joinRequests->get($team->id);
                                        ?>
                                        
                                        <?php if($joinRequest): ?>
                                            <?php if($joinRequest->isPending()): ?>
                                                <span class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded">
                                                    Request Pending
                                                </span>
                                            <?php elseif($joinRequest->isRejected()): ?>
                                                <span class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded">
                                                    Request Rejected
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php if($team->isFull()): ?>
                                                <span class="bg-gray-100 text-gray-800 text-xs px-3 py-1 rounded">
                                                    Team Full
                                                </span>
                                            <?php else: ?>
                                                <form action="<?php echo e(route('student.teams.request-join', $team)); ?>" method="POST" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white text-xs px-3 py-1 rounded">
                                                        Request to Join
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center p-6 bg-gray-50 border rounded-lg">
                            <p class="text-gray-500">No teams available to join at the moment.</p>
                            <p class="text-sm text-gray-400 mt-2">Check back later or contact administrators for more information.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($allTeams->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/teams/index.blade.php ENDPATH**/ ?>