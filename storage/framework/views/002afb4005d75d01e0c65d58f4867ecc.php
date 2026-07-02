

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Feedback Details</h2>
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('admin.feedbacks.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <!-- Feedback Details -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Student Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Name:</span>
                                    <span class="ml-2"><?php echo e($feedback->student->user->name ?? 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Email:</span>
                                    <span class="ml-2"><?php echo e($feedback->student->user->email ?? 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Registration #:</span>
                                    <span class="ml-2"><?php echo e($feedback->student->registration_number ?? 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Department:</span>
                                    <span class="ml-2"><?php echo e($feedback->student->department->name ?? 'N/A'); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Feedback Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-600 font-medium">Feedback ID:</span>
                                    <span class="ml-2">#<?php echo e($feedback->id); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Submitted At:</span>
                                    <span class="ml-2"><?php echo e($feedback->submitted_at ? $feedback->submitted_at->format('d M Y, H:i') : ($feedback->created_at ? $feedback->created_at->format('d M Y, H:i') : 'N/A')); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Type:</span>
                                    <span class="ml-2">
                                        <span class="bg-<?php echo e($feedback->event_id ? 'blue' : 'gray'); ?>-200 text-<?php echo e($feedback->event_id ? 'blue' : 'gray'); ?>-800 py-1 px-3 rounded-full text-xs">
                                            <?php echo e($feedback->event_id ? 'Event Feedback' : 'General Feedback'); ?>

                                        </span>
                                    </span>
                                </div>
                                <?php if($feedback->event): ?>
                                <div>
                                    <span class="text-gray-600 font-medium">Related Event:</span>
                                    <span class="ml-2"><?php echo e($feedback->event->title); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Content -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner">
                    <h3 class="text-lg font-semibold mb-4">Feedback Message</h3>
                    <div class="bg-white p-4 rounded border-l-4 border-blue-500">
                        <p class="text-gray-700 leading-relaxed" style="white-space: pre-wrap;"><?php echo e($feedback->feedback_text); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/feedbacks/show.blade.php ENDPATH**/ ?>