

<?php $__env->startSection('content'); ?>
<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Events and Schedules</h1>
                <p class="text-sm text-gray-600 mt-1">
                    One combined timeline of upcoming events and your team schedules.
                </p>
            </div>

            <div class="p-6">
                <?php if($items->isEmpty()): ?>
                    <div class="rounded-lg border border-dashed border-gray-300 p-10 text-center">
                        <p class="text-gray-700 font-medium">No upcoming events or schedules found.</p>
                        <p class="text-sm text-gray-500 mt-1">Please check back later for updates.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item['type'] === 'event'): ?>
                                <?php ($event = $item['data']); ?>
                                <?php ($isCompleted = $event->status === 'completed'); ?>
                                <div class="rounded-lg border p-4 <?php echo e($isCompleted ? 'border-gray-200 bg-gray-50' : 'border-green-100 bg-green-50'); ?>">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide <?php echo e($isCompleted ? 'text-gray-600' : 'text-green-700'); ?>">Event</p>
                                            <h2 class="text-lg font-semibold text-gray-900 mt-1">
                                                <?php echo e($event->title); ?>

                                            </h2>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <?php echo e(optional($event->sport)->name ?? 'Sport not set'); ?>

                                                <?php if($event->schedule && $event->schedule->scheduled_date): ?>
                                                    • <?php echo e($event->schedule->scheduled_date->format('M d, Y')); ?>

                                                    <?php if($event->schedule->scheduled_time): ?>
                                                        • <?php echo e(\Carbon\Carbon::parse($event->schedule->scheduled_time)->format('h:i A')); ?>

                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    • <?php echo e($event->created_at->format('M d, Y')); ?>

                                                <?php endif; ?>
                                            </p>
                                            <p class="text-sm text-gray-700 mt-2">
                                                <?php if($event->schedule && $event->schedule->venue): ?>
                                                    Venue: <?php echo e($event->schedule->venue->name); ?>

                                                <?php else: ?>
                                                    <?php echo e($event->description ?? 'No description'); ?>

                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium <?php echo e($isCompleted ? 'bg-gray-200 text-gray-700' : 'bg-green-100 text-green-700'); ?>">
                                            <?php echo e(ucfirst($event->status)); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php ($schedule = $item['data']); ?>
                                <?php ($isCompleted = optional($schedule->event)->status === 'completed'); ?>
                                <div class="rounded-lg border p-4 <?php echo e($isCompleted ? 'border-gray-200 bg-gray-50' : 'border-green-100 bg-green-50'); ?>">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide <?php echo e($isCompleted ? 'text-gray-600' : 'text-green-700'); ?>">Schedule</p>
                                            <h2 class="text-lg font-semibold text-gray-900 mt-1">
                                                <?php echo e(optional(optional($schedule->event)->team1)->name ?? 'TBD'); ?>

                                                vs
                                                <?php echo e(optional(optional($schedule->event)->team2)->name ?? 'TBD'); ?>

                                            </h2>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <?php echo e(optional(optional($schedule->event)->sport)->name ?? 'Sport not set'); ?>

                                                • <?php echo e(optional($schedule->scheduled_date)->format('M d, Y')); ?>

                                                <?php if($schedule->scheduled_time): ?>
                                                    • <?php echo e(\Carbon\Carbon::parse($schedule->scheduled_time)->format('h:i A')); ?>

                                                <?php endif; ?>
                                            </p>
                                            <p class="text-sm text-gray-700 mt-2">
                                                Venue: <?php echo e(optional($schedule->venue)->name ?? 'TBD'); ?>

                                            </p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium <?php echo e($isCompleted ? 'bg-gray-200 text-gray-700' : 'bg-green-100 text-green-700'); ?>">
                                            <?php echo e(ucfirst($schedule->event->status ?? $schedule->status ?? 'scheduled')); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/events/index.blade.php ENDPATH**/ ?>