

<?php $__env->startSection('title', 'Leagues'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-black">Available Leagues</h2>
                    <p class="text-gray-600 mt-1">Browse and view teams in active leagues</p>
                </div>
                
                <!-- Search and Filter -->
                <div class="mb-6">
                    <form action="<?php echo e(route('student.leagues.index')); ?>" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by name or description" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                        </div>
                        <div class="w-full md:w-48">
                            <select name="sport_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-black">
                                <option value="">All Sports</option>
                                <?php $__currentLoopData = $sports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sport->id); ?>" <?php echo e(request('sport_id') == $sport->id ? 'selected' : ''); ?>><?php echo e($sport->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Leagues Grid -->
                <?php if($leagues->count() > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $leagues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $league): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-white border border-gray-200 rounded-lg shadow hover:shadow-lg transition duration-200">
                                <?php if($league->imageUrl): ?>
                                    <img src="<?php echo e($league->imageUrl); ?>" alt="<?php echo e($league->name); ?>" class="h-40 w-full object-cover rounded-t-lg">
                                <?php else: ?>
                                    <div class="h-40 w-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-t-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-lg"><?php echo e(substr($league->name, 0, 1)); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="p-6">
                                    <div class="mb-4">
                                        <h3 class="text-lg font-bold text-gray-900"><?php echo e($league->name); ?></h3>
                                        <p class="text-sm text-gray-500 mt-1"><?php echo e($league->sport->name); ?></p>
                                    </div>

                                    <?php if($league->description): ?>
                                        <p class="text-gray-600 text-sm mb-4"><?php echo e(Str::limit($league->description, 100)); ?></p>
                                    <?php endif; ?>

                                    <div class="grid grid-cols-2 gap-4 py-4 border-t border-b">
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Teams</p>
                                            <p class="text-xl font-bold text-gray-900"><?php echo e($league->teams_count); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Season</p>
                                            <p class="text-sm text-gray-900"><?php echo e($league->season ?? 'N/A'); ?></p>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <a href="<?php echo e(route('student.leagues.show', $league->id)); ?>" class="inline-block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                            View League & Teams
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        <?php echo e($leagues->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">No leagues found matching your criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/leagues/index.blade.php ENDPATH**/ ?>