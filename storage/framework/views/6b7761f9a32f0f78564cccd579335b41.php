

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-black"><?php echo e($league->name); ?></h2>
                        <p class="text-gray-600 mt-1"><?php echo e($league->sport->name); ?> • <?php echo e($league->season ?? 'No Season'); ?></p>
                    </div>
                    <a href="<?php echo e(route('student.leagues.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Leagues
                    </a>
                </div>

                <div class="border-t pt-6">
                    <?php if($league->imageUrl): ?>
                        <div class="mb-6">
                            <img src="<?php echo e($league->imageUrl); ?>" alt="<?php echo e($league->name); ?>" class="h-24 w-48 object-cover rounded-lg">
                        </div>
                    <?php endif; ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Status -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Status</h3>
                            <p class="text-lg">
                                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-sm font-semibold">
                                    Active
                                </span>
                            </p>
                        </div>

                        <!-- Total Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Teams</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->teams->count()); ?></p>
                        </div>

                        <!-- Max Teams -->
                        <div>
                            <h3 class="text-gray-600 text-sm font-semibold uppercase">Max Teams</h3>
                            <p class="text-lg text-gray-900"><?php echo e($league->max_teams ?? 'Unlimited'); ?></p>
                        </div>
                    </div>

                    <?php if($league->start_date && $league->end_date): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-gray-600 text-sm font-semibold uppercase mb-2">Duration</h3>
                            <p class="text-gray-900"><?php echo e($league->start_date->format('M d, Y')); ?> to <?php echo e($league->end_date->format('M d, Y')); ?></p>
                        </div>
                    <?php endif; ?>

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
                            <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($league->rules); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Teams Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-2xl font-bold mb-6 text-black">Teams in This League</h3>
                
                <?php if($league->teams->count() > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $league->teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-200">
                                <div class="mb-4">
                                    <h4 class="text-lg font-bold text-gray-900"><?php echo e($team->name); ?></h4>
                                    <p class="text-sm text-gray-500"><?php echo e($team->sport->name); ?></p>
                                </div>

                                <div class="grid grid-cols-2 gap-4 py-4 border-t border-b">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase">Members</p>
                                        <p class="text-lg font-bold text-gray-900"><?php echo e($team->members->count()); ?>/<?php echo e($team->max_players); ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase">Captain</p>
                                        <p class="text-sm text-gray-900"><?php echo e($team->captain?->full_name ?? 'TBA'); ?></p>
                                    </div>
                                </div>

                                <?php if($team->notes): ?>
                                    <p class="text-sm text-gray-600 py-4"><?php echo e(Str::limit($team->notes, 80)); ?></p>
                                <?php endif; ?>

                                <div class="mt-4">
                                    <a href="<?php echo e(route('student.teams.show', $team->id)); ?>" class="inline-block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                        View Team Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">No teams in this league yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/leagues/show.blade.php ENDPATH**/ ?>