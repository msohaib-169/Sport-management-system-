

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-black"><?php echo e($league->name); ?></h2>
                        <p class="text-gray-600 mt-1">League ID: <?php echo e($league->id); ?></p>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('admin.leagues.edit', $league->id)); ?>" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="<?php echo e(route('admin.leagues.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <?php if($league->imageUrl): ?>
                        <div class="mb-6">
                            <img src="<?php echo e($league->imageUrl); ?>" alt="<?php echo e($league->name); ?>" class="h-48 w-full object-cover rounded-lg">
                        </div>
                    <?php endif; ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Sport -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Sport</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->sport->name); ?></p>
                        </div>

                        <!-- Status -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Status</h3>
                            <p class="text-lg">
                                <span class="<?php echo e($league->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?> py-1 px-3 rounded-full text-sm font-semibold">
                                    <?php echo e(ucfirst($league->status)); ?>

                                </span>
                            </p>
                        </div>

                        <!-- Season -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Season</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->season ?? 'N/A'); ?></p>
                        </div>

                        <!-- Max Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Max Teams</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->max_teams ?? 'Unlimited'); ?></p>
                        </div>

                        <!-- Start Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Start Date</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->start_date?->format('M d, Y') ?? 'N/A'); ?></p>
                        </div>

                        <!-- End Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">End Date</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->end_date?->format('M d, Y') ?? 'N/A'); ?></p>
                        </div>

                        <!-- Teams Count -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Teams</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->teams->count()); ?></p>
                        </div>

                        <!-- Created Date -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Created On</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->created_at->format('M d, Y')); ?></p>
                        </div>
                    </div>

                    <!-- Description -->
                    <?php if($league->description): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Description</h3>
                            <p class="text-gray-900"><?php echo e($league->description); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Rules -->
                    <?php if($league->rules): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Rules</h3>
                            <p class="text-gray-900"><?php echo e($league->rules); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Teams Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-xl font-bold mb-4 text-black">Teams in This League</h3>
                
                <?php if($league->teams->count() > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-100 text-black uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Team Name</th>
                                    <th class="py-3 px-6 text-left">Sport</th>
                                    <th class="py-3 px-6 text-center">Members</th>
                                    <th class="py-3 px-6 text-center">Captain</th>
                                    <th class="py-3 px-6 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-black text-sm">
                                <?php $__currentLoopData = $league->teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-3 px-6 text-left font-medium"><?php echo e($team->name); ?></td>
                                        <td class="py-3 px-6 text-left"><?php echo e($team->sport->name); ?></td>
                                        <td class="py-3 px-6 text-center"><?php echo e($team->members->count()); ?>/<?php echo e($team->max_players); ?></td>
                                        <td class="py-3 px-6 text-center"><?php echo e($team->captain?->first_name ?? 'N/A'); ?></td>
                                        <td class="py-3 px-6 text-center">
                                            <span class="<?php echo e($team->status == 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'); ?> py-1 px-3 rounded-full text-xs font-semibold">
                                                <?php echo e(ucfirst($team->status)); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6">
                        <p class="text-gray-500">No teams in this league yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/leagues/show.blade.php ENDPATH**/ ?>