

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-6">My Notifications</h2>
                
                <!-- Notifications List -->
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $recentNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow transition-shadow duration-200 <?php echo e($notification->is_read ? 'bg-gray-50' : 'bg-white border-l-4 border-blue-500'); ?>">
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-800">
                                            <?php echo e($notification->title); ?>

                                            <?php if(!$notification->is_read): ?>
                                                <span class="inline-block w-2 h-2 ml-2 bg-blue-500 rounded-full"></span>
                                            <?php endif; ?>
                                        </h3>
                                        <p class="text-gray-600 mt-1"><?php echo e($notification->message); ?></p>
                                        <div class="mt-2 flex items-center text-sm text-gray-500">
                                            <span><?php echo e($notification->created_at->diffForHumans()); ?></span>
                                            <span class="mx-2">•</span>
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                                <?php echo e(['high' => 'bg-red-100 text-red-800', 'medium' => 'bg-yellow-100 text-yellow-800'][$notification->priority] ?? 'bg-green-100 text-green-800'); ?>">
                                                <?php echo e(ucfirst($notification->priority)); ?> priority
                                            </span>
                                        </div>
                                    </div>
                                    <form action="<?php echo e(route('student.notifications.markAsRead', $notification)); ?>" method="POST" class="ml-4">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            <?php echo e($notification->is_read ? 'Mark Unread' : 'Mark Read'); ?>

                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No notifications yet</h3>
                            <p class="mt-1 text-sm text-gray-500">You don't have any notifications at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($recentNotifications->hasPages()): ?>
                    <div class="mt-6">
                        <?php echo e($recentNotifications->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/notifications/index.blade.php ENDPATH**/ ?>