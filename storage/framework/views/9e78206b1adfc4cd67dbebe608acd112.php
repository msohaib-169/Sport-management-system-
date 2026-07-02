<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold"><?php echo e($team->name); ?></h2>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('admin.teams.edit', $team)); ?>" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Team
                        </a>
                        <a href="<?php echo e(route('admin.teams.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Teams
                        </a>
                    </div>
                </div>

                <?php if(session('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <!-- Team Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Sport</h3>
                        <p class="text-gray-700"><?php echo e($team->sport->name ?? 'Not assigned'); ?></p>
                        <?php if($team->sport): ?>
                            <p class="text-sm text-gray-500">Default Max: <?php echo e($team->sport->max_players); ?> players</p>
                        <?php endif; ?>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Event</h3>
                        <p class="text-gray-700"><?php echo e($team->event->title ?? 'No event assigned'); ?></p>
                        <?php if($team->event): ?>
                            <p class="text-sm text-gray-500"><?php echo e($team->event->start_date ? $team->event->start_date->format('M d, Y') : ''); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Status</h3>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            <?php if($team->status == 'approved'): ?> bg-green-100 text-green-800
                            <?php elseif($team->status == 'rejected'): ?> bg-red-100 text-red-800
                            <?php else: ?> bg-yellow-100 text-yellow-800 <?php endif; ?>">
                            <?php echo e(ucfirst($team->status)); ?>

                        </span>
                    </div>
                </div>

                <!-- Team Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-blue-600"><?php echo e($team->members->count()); ?></div>
                        <div class="text-sm text-gray-600">Current Players</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-600"><?php echo e($team->max_players); ?></div>
                        <div class="text-sm text-gray-600">Max Players</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-purple-600"><?php echo e($team->max_players - $team->members->count()); ?></div>
                        <div class="text-sm text-gray-600">Available Spots</div>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-orange-600"><?php echo e($team->members->count() > 0 ? round(($team->members->count() / $team->max_players) * 100) : 0); ?>%</div>
                        <div class="text-sm text-gray-600">Team Filled</div>
                    </div>
                </div>

                <!-- Team Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-lg font-semibold">Team Capacity</h3>
                        <span class="text-sm font-medium
                            <?php if($team->members->count() >= $team->max_players): ?> text-red-600
                            <?php elseif($team->members->count() >= $team->max_players * 0.8): ?> text-yellow-600
                            <?php else: ?> text-blue-600 <?php endif; ?>">
                            <?php if($team->members->count() >= $team->max_players): ?>
                                Team Full!
                            <?php elseif($team->members->count() >= $team->max_players * 0.8): ?>
                                Almost Full
                            <?php else: ?>
                                <?php echo e($team->max_players - $team->members->count()); ?> spots remaining
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="h-4 rounded-full transition-all duration-300
                            <?php if($team->members->count() >= $team->max_players): ?> bg-red-600
                            <?php elseif($team->members->count() >= $team->max_players * 0.8): ?> bg-yellow-600
                            <?php else: ?> bg-blue-600 <?php endif; ?>" 
                             style="width: <?php echo e($team->max_players > 0 ? ($team->members->count() / $team->max_players) * 100 : 0); ?>%"></div>
                    </div>
                </div>

                <!-- Team Captain -->
                <?php if($team->captain): ?>
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Team Captain</h3>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                                    <?php echo e(substr($team->captain->full_name, 0, 1)); ?>

                                </div>
                                <div>
                                    <div class="font-semibold text-lg"><?php echo e($team->captain->full_name); ?></div>
                                    <div class="text-gray-600"><?php echo e($team->captain->user->email); ?></div>
                                    <?php if($team->captain->department): ?>
                                        <div class="text-sm text-gray-500"><?php echo e($team->captain->department->name); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Team Members -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Team Members (<?php echo e($team->members->count()); ?>)</h3>
                    
                    <?php if($team->members->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="border border-gray-300 rounded-lg p-4 hover:shadow-md transition-shadow
                                    <?php if($member->id == $team->captain_id): ?> border-yellow-400 bg-yellow-50 <?php else: ?> bg-white <?php endif; ?>">
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                            <?php echo e(substr($member->full_name, 0, 1)); ?>

                                        </div>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900"><?php echo e($member->full_name); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo e($member->user->email); ?></div>
                                            <?php if($member->department): ?>
                                                <div class="text-xs text-gray-400"><?php echo e($member->department->name); ?></div>
                                            <?php endif; ?>
                                            <div class="mt-1 flex items-center justify-between">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    <?php if($member->id == $team->captain_id): ?> bg-yellow-100 text-yellow-800
                                                    <?php else: ?> bg-blue-100 text-blue-800 <?php endif; ?>">
                                                    <?php if($member->id == $team->captain_id): ?>
                                                        👑 Captain
                                                    <?php else: ?>
                                                        <?php echo e($member->pivot->role ?? 'Player'); ?>

                                                    <?php endif; ?>
                                                </span>
                                                <?php if($member->id != $team->captain_id): ?>
                                                    <form action="<?php echo e(route('admin.teams.make-captain', [$team, $member])); ?>" method="POST" class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <button type="submit" class="text-yellow-600 hover:text-yellow-800 text-xs font-medium px-2 py-1 rounded border border-yellow-300 hover:bg-yellow-100 transition-colors" 
                                                                title="Make Captain" onclick="return confirm('Make <?php echo e($member->full_name); ?> the team captain?')">
                                                            👑 Make Captain
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-6xl mb-4">👥</div>
                            <p class="text-gray-500 text-lg">No team members added yet</p>
                            <p class="text-gray-400">Add players to build your team</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('admin.teams.edit', $team)); ?>" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Team
                        </a>
                        
                        <?php if($team->status == 'pending'): ?>
                            <form action="<?php echo e(route('admin.teams.approve', $team)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Approve Team
                                </button>
                            </form>
                            
                            <form action="<?php echo e(route('admin.teams.reject', $team)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center" 
                                        onclick="return confirm('Are you sure you want to reject this team?')">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Reject Team
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <form action="<?php echo e(route('admin.teams.destroy', $team)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-4 rounded inline-flex items-center" 
                                    onclick="return confirm('Are you sure you want to delete this team? This action cannot be undone.')">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete Team
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/teams/show.blade.php ENDPATH**/ ?>