

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Team Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold"><?php echo e($team->name); ?></h2>
                        <p class="text-gray-600 flex items-center mt-1">
                            <?php echo e($team->sport->name ?? 'N/A'); ?>

                            <?php if($team->team_type): ?>
                                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo e($team->team_type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'); ?>">
                                    <?php echo e(ucfirst($team->team_type)); ?> Sport
                                </span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            <?php echo e($team->status === 'approved' ? 'bg-green-100 text-green-800' : 
                               ($team->status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                'bg-yellow-100 text-yellow-800')); ?>">
                            <?php echo e(ucfirst($team->status)); ?>

                        </span>
                        <a href="<?php echo e(route('student.teams.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Teams
                        </a>
                    </div>
                </div>

                <!-- Team Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Event</h4>
                        <p class="text-gray-600"><?php echo e($team->event->title ?? 'No Event'); ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Captain</h4>
                        <p class="text-gray-600"><?php echo e($team->captain->full_name ?? 'Not Assigned'); ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Vice Captain</h4>
                        <p class="text-gray-600"><?php echo e($team->viceCaptain->full_name ?? 'Not Assigned'); ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700">Members</h4>
                        <p class="text-gray-600"><?php echo e($team->getCurrentPlayerCount()); ?>/<?php echo e($team->max_players); ?></p>
                    </div>
                </div>

                <?php if($team->notes): ?>
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-2">Notes</h4>
                        <p class="text-gray-600 bg-gray-50 p-4 rounded-lg"><?php echo e($team->notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Team Members -->
            <div class="lg:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold">Team Members</h3>
                            <?php if($canManage && !$team->isFull()): ?>
                                <button onclick="toggleAddPlayerForm()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Add Player
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Add Player Form (Hidden by default) -->
                        <?php if($canManage): ?>
                            <div id="addPlayerForm" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                                <form action="<?php echo e(route('student.teams.add-player', $team)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <div class="flex items-end space-x-4">
                                        <div class="flex-1">
                                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Select Student</label>
                                            <select name="student_id" id="student_id" required
                                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                <option value="">Choose a student...</option>                                <?php $__currentLoopData = $eligibleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($student->id); ?>">
                                                        <?php echo e($student->user->name); ?> (<?php echo e($student->user->email); ?>)
                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                Add
                                            </button>
                                            <button type="button" onclick="toggleAddPlayerForm()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>

                        <!-- Members List -->
                        <div class="space-y-4">
                            <?php $__empty_1 = true; $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                            <span class="text-gray-600 font-semibold"><?php echo e(substr($member->user->name, 0, 1)); ?></span>
                                        </div>                                        <div>
                                            <h4 class="font-semibold"><?php echo e($member->user->name); ?></h4>
                                            <p class="text-sm text-gray-600"><?php echo e($member->user->email); ?></p>
                                            <?php if($member->department): ?>
                                                <p class="text-xs text-gray-500"><?php echo e($member->department->name); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <?php if($team->captain_id == $member->id): ?>
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">Captain</span>
                                        <?php endif; ?>
                                        <?php if($team->vice_captain_id == $member->id): ?>
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Vice Captain</span>
                                        <?php endif; ?>
                                        <?php if($canManage && $team->captain_id != $member->id): ?>
                                            <form action="<?php echo e(route('student.teams.remove-player', [$team, $member])); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" onclick="return confirm('Are you sure you want to remove this player?')" 
                                                        class="text-red-600 hover:text-red-800 text-sm">
                                                    Remove
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center p-6 bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">No team members yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Management -->
            <?php if($canManage): ?>
                <div class="space-y-6">
                    <!-- Assign Captain -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Assign Captain</h3>
                            <form action="<?php echo e(route('student.teams.assign-captain', $team)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="mb-4">
                                    <select name="captain_id" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Select Captain</option>                                        <?php $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($member->id); ?>" <?php echo e($team->captain_id == $member->id ? 'selected' : ''); ?>>
                                                <?php echo e($member->user->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Assign Captain
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Assign Vice Captain -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Assign Vice Captain</h3>
                            <form action="<?php echo e(route('student.teams.assign-vice-captain', $team)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="mb-4">
                                    <select name="vice_captain_id" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Select Vice Captain</option>                                        <?php $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($team->captain_id != $member->id): ?>
                                                <option value="<?php echo e($member->id); ?>" <?php echo e($team->vice_captain_id == $member->id ? 'selected' : ''); ?>>
                                                    <?php echo e($member->user->name); ?>

                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Assign Vice Captain
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Team Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Team Actions</h3>
                            <div class="space-y-3">
                                <a href="<?php echo e(route('student.teams.edit', $team)); ?>" 
                                   class="w-full bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded block text-center">
                                    Edit Team
                                </a>
                                <form action="<?php echo e(route('student.teams.destroy', $team)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this team? This action cannot be undone.')" 
                                            class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Delete Team
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleAddPlayerForm() {
    const form = document.getElementById('addPlayerForm');
    form.classList.toggle('hidden');
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/teams/show.blade.php ENDPATH**/ ?>