

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Form Container -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <!-- Page Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Edit League</h2>
                    <a href="<?php echo e(route('admin.leagues.index')); ?>" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                       Back to List
                    </a>
                </div>

                <!-- Form Content -->
                <form action="<?php echo e(route('admin.leagues.update', $league->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- League Name -->
                        <div class="col-span-1">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">League Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="<?php echo e(old('name', $league->name)); ?>"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter League Name" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Sport -->
                        <div class="col-span-1">
                            <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-1">Sport <span class="text-red-500">*</span></label>
                            <select name="sport_id" id="sport_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <?php $__currentLoopData = $sports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sport->id); ?>" <?php echo e(old('sport_id', $league->sport_id) == $sport->id ? 'selected' : ''); ?>><?php echo e($sport->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['sport_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Status -->
                        <div class="col-span-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="active" <?php echo e(old('status', $league->status) == 'active' ? 'selected' : ''); ?>>Active</option>
                                <option value="inactive" <?php echo e(old('status', $league->status) == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                            </select>
                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Season -->
                        <div class="col-span-1">
                            <label for="season" class="block text-sm font-medium text-gray-700 mb-1">Season</label>
                            <input type="text" name="season" id="season" value="<?php echo e(old('season', $league->season)); ?>"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g., Spring 2024">
                            <?php $__errorArgs = ['season'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Max Teams -->
                        <div class="col-span-1">
                            <label for="max_teams" class="block text-sm font-medium text-gray-700 mb-1">Maximum Teams</label>
                            <input type="number" name="max_teams" id="max_teams" value="<?php echo e(old('max_teams', $league->max_teams)); ?>"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Leave blank for unlimited" min="1">
                            <?php $__errorArgs = ['max_teams'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Description -->
                        <div class="col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter League Description"><?php echo e(old('description', $league->description)); ?></textarea>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Rules -->
                        <div class="col-span-2">
                            <label for="rules" class="block text-sm font-medium text-gray-700 mb-1">Rules</label>
                            <textarea name="rules" id="rules" rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Enter League Rules"><?php echo e(old('rules', $league->rules)); ?></textarea>
                            <?php $__errorArgs = ['rules'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- League Image -->
                        <div class="col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">League Image</label>
                            <?php if($league->imageUrl): ?>
                                <div class="mb-3">
                                    <img src="<?php echo e($league->imageUrl); ?>" alt="<?php echo e($league->name); ?>" class="h-32 w-32 object-cover rounded-md">
                                    <p class="text-sm text-gray-600 mt-2">Current Image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-sm text-gray-500 mt-1">Accepted formats: JPEG, PNG, JPG, GIF (Max 2MB)</p>
                            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Teams Selection -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Teams in League</label>
                            <div id="teamsContainer">
                                <?php if($availableTeams->count() > 0): ?>
                                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                                        <p class="text-sm text-gray-600 mb-4">Select a sport to update available teams</p>
                                    </div>
                                <?php else: ?>
                                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                                        <p class="text-gray-600">No approved teams available.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" 
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Update League
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sportSelect = document.getElementById('sport_id');
    const teamsContainer = document.getElementById('teamsContainer');
    const currentTeams = <?php echo json_encode($currentTeams); ?>;

    // Initial load with current sport teams
    loadTeamsForSport(sportSelect.value);

    sportSelect.addEventListener('change', function() {
        loadTeamsForSport(this.value);
    });

    function loadTeamsForSport(sportId) {
        if (!sportId) {
            teamsContainer.innerHTML = `
                <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                    <p class="text-sm text-gray-600 mb-4">Select a sport to view available teams</p>
                </div>
            `;
            return;
        }

        // Show loading state
        teamsContainer.innerHTML = `
            <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                <p class="text-gray-600">Loading teams...</p>
            </div>
        `;

        // Fetch teams for selected sport
        fetch(`/admin/leagues/teams-by-sport/${sportId}`)
            .then(response => response.json())
            .then(teams => {
                if (teams.length === 0) {
                    teamsContainer.innerHTML = `
                        <div class="border border-gray-300 rounded-md p-4 bg-gray-50 text-center">
                            <p class="text-gray-600">No approved teams available for this sport.</p>
                        </div>
                    `;
                    return;
                }

                let teamsHTML = `
                    <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                        <p class="text-sm text-gray-600 mb-4">Select approved teams for this league:</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                `;

                teams.forEach(team => {
                    const captainName = team.captain?.user?.name || 'N/A';
                    const isChecked = currentTeams.includes(team.id);
                    teamsHTML += `
                        <label class="flex items-center p-3 border border-gray-200 rounded-md hover:bg-blue-50 cursor-pointer">
                            <input type="checkbox" name="teams[]" value="${team.id}"
                                   ${isChecked ? 'checked' : ''}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <div class="ml-3">
                                <p class="font-medium text-gray-900">${team.name}</p>
                                <p class="text-sm text-gray-600">${team.sport.name} • Captain: ${captainName}</p>
                            </div>
                        </label>
                    `;
                });

                teamsHTML += `
                        </div>
                    </div>
                `;

                teamsContainer.innerHTML = teamsHTML;
            })
            .catch(error => {
                console.error('Error fetching teams:', error);
                teamsContainer.innerHTML = `
                    <div class="border border-gray-300 rounded-md p-4 bg-red-50 text-center">
                        <p class="text-red-600">Error loading teams. Please try again.</p>
                    </div>
                `;
            });
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/leagues/edit.blade.php ENDPATH**/ ?>