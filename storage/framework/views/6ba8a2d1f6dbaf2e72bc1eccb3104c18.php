

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Notification Management</h2>
                    <a href="<?php echo e(route('admin.notifications.create')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                         Create New
                    </a>
                </div>
                
                <!-- Search and Filter -->
                <div class="mb-6">
                    <form action="<?php echo e(route('admin.notifications.index')); ?>" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                                   placeholder="Search by title" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                        </div>
                        <div class="w-full md:w-48">
                            <select name="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Types</option>
                                <option value="info" <?php echo e(request('type') == 'info' ? 'selected' : ''); ?>>Info</option>
                                <option value="warning" <?php echo e(request('type') == 'warning' ? 'selected' : ''); ?>>Warning</option>
                                <option value="urgent" <?php echo e(request('type') == 'urgent' ? 'selected' : ''); ?>>Urgent</option>
                            </select>
                        </div>
                        <div class="w-full md:w-48">
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Statuses</option>
                                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Notifications Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">ID</th>
                                <th class="py-3 px-6 text-left">Title</th>
                                <th class="py-3 px-6 text-left">Type</th>
                                <th class="py-3 px-6 text-left">Priority</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Start Date</th>
                                <th class="py-3 px-6 text-left">Read Status</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-black text-sm">
                            <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6"><?php echo e($notification->id); ?></td>
                                <td class="py-3 px-6"><?php echo e(Str::limit($notification->title, 30)); ?></td>
                                <td class="py-3 px-6">
                                    <span class="badge bg-<?php echo e($notification->type_color); ?>">
                                        <?php echo e(ucfirst($notification->type)); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-6">
                                    <span class="badge bg-<?php echo e($notification->priority_color); ?>">
                                        <?php echo e(ucfirst($notification->priority)); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-6">
                                    <form class="toggle-status-form" action="<?php echo e(route('admin.notifications.update-status', $notification->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="status" value="<?php echo e($notification->is_active ? 0 : 1); ?>">
                                            <button type="button" class="toggle-status-btn px-3 py-1 rounded-full text-xs font-medium <?php echo e($notification->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                                <?php echo e($notification->is_active ? 'Active' : 'Inactive'); ?>

                                            </button>
                                    </form>
                                </td>
                                <td class="py-3 px-6"><?php echo e($notification->start_date->format('M d, Y')); ?></td>
                                <td class="py-3 px-6">
                                    <div class="flex flex-col">
                                        <div class="mb-1">
                                            <span class="text-xs font-medium">
                                                <?php echo e($notification->read_count); ?> / <?php echo e($notification->total_students); ?> students
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: <?php echo e($notification->read_percentage); ?>%"></div>
                                        </div>
                                        <div class="mt-1">
                                            <a href="<?php echo e(route('admin.notifications.read-by-students', $notification->id)); ?>" class="text-xs text-blue-600 hover:underline">
                                                View students
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex item-center justify-center">
                                        <a href="<?php echo e(route('admin.notifications.show', $notification->id)); ?>" 
                                           class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="<?php echo e(route('admin.notifications.edit', $notification->id)); ?>" 
                                           class="w-4 mr-2 transform hover:text-yellow-500 hover:scale-110">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form action="<?php echo e(route('admin.notifications.destroy', $notification->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="w-4 mr-2 transform hover:text-red-500 hover:scale-110" 
                                                    onclick="return confirm('Are you sure?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="py-6 text-center text-gray-500">No notifications found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-4">
                    <?php echo e($notifications->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script>
$(document).ready(function() {
    $('.toggle-status-btn').click(function() {
        const form = $(this).closest('form');
        const btn = $(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: {
                _token: form.find('input[name="_token"]').val(),
                _method: form.find('input[name="_method"]').val(),
                status: form.find('input[name="status"]').val()
            },
            success: function(response) {
                if(response.success) {
                    // Update button appearance
                    btn.removeClass('btn-success btn-secondary')
                       .addClass('btn-' + response.status_class)
                       .text(response.status_text);
                    
                    // Toggle the status value for next click
                    form.find('input[name="status"]').val(response.new_status ? 0 : 1);
                    
                    // Show success message
                    toastr.success('Status updated successfully');
                }
            },
            error: function(xhr) {
                toastr.error('Failed to update status: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/notifications/index.blade.php ENDPATH**/ ?>