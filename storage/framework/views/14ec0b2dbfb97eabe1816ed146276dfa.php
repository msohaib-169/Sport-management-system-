<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Edit Team: <?php echo e($team->name); ?></h2>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('admin.teams.show', $team)); ?>" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            View Team
                        </a>
                        <a href="<?php echo e(route('admin.teams.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Teams
                        </a>
                    </div>
                </div>

                <?php if($errors->any()): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('admin.teams.update', $team)); ?>" method="POST" id="teamForm">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <!-- Athletics Team Indicator -->
                    <?php
                        $isAthleticsTeam = false;
                        $athleticsData = null;
                        if ($team->notes) {
                            try {
                                $decoded = json_decode($team->notes, true);
                                if (isset($decoded['type']) && $decoded['type'] === 'athletics') {
                                    $isAthleticsTeam = true;
                                    $athleticsData = $decoded;
                                }
                            } catch (\Exception $e) {
                                // Not an athletics team
                            }
                        }
                    ?>
                    
                    <?php if($isAthleticsTeam): ?>
                        <div class="mb-6 p-4 bg-amber-100 border-l-4 border-amber-600 rounded">
                            <p class="text-amber-900 font-bold text-lg">🏃 Athletics Team</p>
                            <p class="text-sm text-amber-800 mt-2">This team covers multiple athletics events. View the configuration below.</p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Sport Selection -->
                        <div>
                            <label for="sport_id" class="block text-sm font-medium text-gray-700 mb-2">Sport *</label>
                            <select name="sport_id" id="sport_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <?php $__currentLoopData = $sports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sport->id); ?>" 
                                            data-max-players="<?php echo e($sport->max_players); ?>"
                                            <?php echo e($team->sport_id == $sport->id ? 'selected' : ''); ?>>
                                        <?php echo e($sport->name); ?> (Default Max: <?php echo e($sport->max_players); ?> players)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Team Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Team Name *</label>
                            <input type="text" name="name" id="name" value="<?php echo e(old('name', $team->name)); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="Enter unique team name" required>
                        </div>

                    </div>

                    <!-- Max Players and Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Max Players -->
                        <div>
                            <label for="max_players" class="block text-sm font-medium text-gray-700 mb-2">Maximum Players *</label>
                            <input type="number" name="max_players" id="max_players" value="<?php echo e(old('max_players', $team->max_players)); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   min="1" required>
                            <p class="text-sm text-gray-500 mt-1">Current: <?php echo e($team->members->count()); ?>/<?php echo e($team->max_players); ?> players</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Team Status *</label>
                            <select name="status" id="status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="pending" <?php echo e($team->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="approved" <?php echo e($team->status == 'approved' ? 'selected' : ''); ?>>Approved</option>
                                <option value="rejected" <?php echo e($team->status == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                            </select>
                        </div>
                    </div>

                    <!-- Athletics Sports Configuration Display -->
                    <?php if($isAthleticsTeam && $athleticsData): ?>
                        <div class="mb-6 p-4 bg-amber-50 border-2 border-amber-300 rounded-lg">
                            <h3 class="font-bold text-amber-900 mb-4">🏃 Athletics Sports Configuration</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php $__currentLoopData = $athleticsData['sports']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport_config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $sport = \App\Models\Sport::find($sport_config['sport_id']);
                                    ?>
                                    <?php if($sport): ?>
                                        <div class="bg-white p-4 rounded border-l-4 border-amber-500">
                                            <div class="font-semibold text-amber-900 text-lg"><?php echo e($sport->name); ?></div>
                                            <div class="text-sm text-gray-600 mt-2">
                                                <div>👥 Athletes: <strong><?php echo e($sport_config['member_count']); ?></strong></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Team Leadership -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 p-4 bg-gray-50 rounded-lg">
                        <!-- Captain Selection - Sport Players Only -->
                        <div>
                            <label for="captain_id" class="block text-sm font-medium text-gray-700 mb-2">Team Captain</label>
                            <select name="captain_id" id="captain_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select captain...</option>
                                <?php $__empty_1 = true; $__currentLoopData = $sportPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($player->id); ?>" <?php echo e($team->captain_id == $player->id ? 'selected' : ''); ?>>
                                        <?php echo e($player->full_name); ?> (<?php echo e($player->registration_number ?? 'N/A'); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option value="" disabled>No players available for this sport</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Vice Captain Selection - Sport Players Only -->
                        <div>
                            <label for="vice_captain_id" class="block text-sm font-medium text-gray-700 mb-2">Vice Captain</label>
                            <select name="vice_captain_id" id="vice_captain_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select vice captain...</option>
                                <?php $__empty_1 = true; $__currentLoopData = $sportPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($player->id); ?>" <?php echo e($team->vice_captain_id == $player->id ? 'selected' : ''); ?>>
                                        <?php echo e($player->full_name); ?> (<?php echo e($player->registration_number ?? 'N/A'); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option value="" disabled>No players available for this sport</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Current Team Members Section -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Current Team Members (<?php echo e($team->members->count()); ?>/<?php echo e($team->max_players); ?>)</h3>
                        
                        <?php if($team->members->count() > 0): ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                                <?php $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="border-2 rounded-lg p-4 transition-all <?php echo e($team->captain_id == $member->id ? 'border-yellow-400 bg-yellow-50' : 
                                        ($team->vice_captain_id == $member->id ? 'border-purple-400 bg-purple-50' : 'border-blue-300 bg-blue-50')); ?>">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="font-bold text-gray-900"><?php echo e($member->full_name); ?></h4>
                                                <p class="text-sm text-gray-600 mt-1"><?php echo e($member->registration_number ?? 'N/A'); ?></p>
                                                <p class="text-sm text-gray-500"><?php echo e($member->user->email ?? 'N/A'); ?></p>
                                                <?php if($member->department): ?>
                                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($member->department->name); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Role Badge -->
                                        <div class="mt-3 flex items-center gap-2">
                                            <?php if($team->captain_id == $member->id): ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-yellow-200 text-yellow-800">
                                                    👑 Captain
                                                </span>
                                            <?php elseif($team->vice_captain_id == $member->id): ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-purple-200 text-purple-800">
                                                    ⭐ Vice Captain
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-200 text-blue-800">
                                                    👤 Member
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="mt-3 flex gap-2">
                                            <?php if($team->captain_id != $member->id): ?>
                                                <button type="button" 
                                                        onclick="submitActionForm('<?php echo e(route('admin.teams.make-captain', [$team, $member])); ?>', 'PATCH')"
                                                        class="w-full text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded font-semibold transition">
                                                    👑 Captain
                                                </button>
                                            <?php endif; ?>
                                            <?php if($team->vice_captain_id != $member->id): ?>
                                                <button type="button" 
                                                        onclick="submitActionForm('<?php echo e(route('admin.teams.make-vice-captain', [$team, $member])); ?>', 'PATCH')"
                                                        class="w-full text-xs bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded font-semibold transition">
                                                    ⭐ V.Captain
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" 
                                                    onclick="if(confirm('Remove this member?')) { submitActionForm('<?php echo e(route('admin.teams.remove-member', [$team, $member])); ?>', 'DELETE'); }"
                                                    class="w-full text-xs bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded font-semibold transition">
                                                ✕ Remove
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Team Capacity Bar -->
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <div class="flex items-center gap-4">
                                    <div class="flex-1">
                                        <div class="w-full bg-gray-300 rounded-full h-4">
                                            <div class="h-4 rounded-full <?php echo e($team->members->count() >= $team->max_players ? 'bg-red-600' : ($team->members->count() >= $team->max_players * 0.8 ? 'bg-yellow-500' : 'bg-green-500')); ?>" 
                                                 style="width: <?php echo e(($team->members->count() / $team->max_players) * 100); ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="text-sm font-bold text-gray-700 min-w-max">
                                        <?php echo e($team->members->count()); ?>/<?php echo e($team->max_players); ?>

                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-6 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800">
                                <p class="font-semibold">No team members added yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Add New Players Section -->
                    <?php if($team->members->count() < $team->max_players): ?>
                        <div class="mb-8">
                            <h3 class="text-lg font-bold mb-4 text-gray-800">Add New Players</h3>
                            <div class="bg-blue-50 border border-blue-300 p-4 rounded-lg mb-4">
                                <p class="text-sm text-blue-900">
                                    Select eligible students who have approved registrations for <strong><?php echo e($team->sport->name); ?></strong>. 
                                    You can add <strong><?php echo e($team->max_players - $team->members->count()); ?></strong> more player(s).
                                </p>
                            </div>
                            
                            <?php if($eligibleStudents->count() > 0): ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <?php $__currentLoopData = $eligibleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="border-2 rounded-lg p-4 cursor-pointer transition-all <?php echo e($student->registration_status == 'pending' ? 'border-orange-300 bg-orange-50 hover:border-orange-400' : 'border-gray-200 hover:border-blue-400 hover:bg-blue-50'); ?>">
                                            <input type="checkbox" name="new_members[]" value="<?php echo e($student->id); ?>" 
                                                   class="mr-3 student-checkbox">
                                            <div class="inline-block align-top">
                                                <div class="font-semibold text-gray-900"><?php echo e($student->full_name); ?></div>
                                                <div class="text-sm text-gray-600"><?php echo e($student->registration_number); ?></div>
                                                <div class="text-xs text-gray-500"><?php echo e($student->department->name ?? 'N/A'); ?></div>
                                                
                                                <!-- Registration Status Badge -->
                                                <?php if($student->registration_status == 'pending'): ?>
                                                    <div class="mt-2">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-orange-200 text-orange-800">
                                                            ⏳ Pending Approval
                                                        </span>
                                                        <p class="text-xs text-orange-700 mt-1">Will be approved when added to team</p>
                                                    </div>
                                                <?php elseif($student->registration_status == 'approved'): ?>
                                                    <div class="mt-2">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-200 text-green-800">
                                                            ✓ Approved
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="p-4 bg-gray-100 border border-gray-300 rounded-lg text-gray-700">
                                    No eligible students available to add.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Form Actions -->
                    <div class="flex justify-end gap-3 pt-6 border-t">
                        <a href="<?php echo e(route('admin.teams.index')); ?>" 
                           class="px-6 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 font-semibold hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Update Team
                        </button>
                    </div>
                </form>

                <!-- Hidden form for action submissions -->
                <form id="actionForm" method="POST" style="display: none;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" id="actionMethod" name="_method" value="">
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .student-checkbox {
        accent-color: #3b82f6;
    }
</style>

<script>
    // Helper function to submit action forms
    function submitActionForm(url, method = 'POST') {
        const form = document.getElementById('actionForm');
        form.action = url;
        document.getElementById('actionMethod').value = method;
        form.submit();
    }

    // Update captain and vice captain dropdowns when sport changes
    document.getElementById('sport_id').addEventListener('change', function() {
        const sportId = this.value;
        
        if (!sportId) {
            // Reset dropdowns if no sport selected
            document.getElementById('captain_id').innerHTML = '<option value="">Select captain...</option>';
            document.getElementById('vice_captain_id').innerHTML = '<option value="">Select vice captain...</option>';
            return;
        }
        
        // Fetch eligible students for the selected sport
        fetch(`<?php echo e(url('admin/teams/eligible-students')); ?>/${sportId}`)
            .then(response => response.json())
            .then(data => {
                // Update captain dropdown
                let captainOptions = '<option value="">Select captain...</option>';
                data.students.forEach(student => {
                    captainOptions += `<option value="${student.id}">${student.name}</option>`;
                });
                document.getElementById('captain_id').innerHTML = captainOptions;
                
                // Update vice captain dropdown
                let viceCaptainOptions = '<option value="">Select vice captain...</option>';
                data.students.forEach(student => {
                    viceCaptainOptions += `<option value="${student.id}">${student.name}</option>`;
                });
                document.getElementById('vice_captain_id').innerHTML = viceCaptainOptions;
            })
            .catch(error => console.error('Error fetching students:', error));
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/teams/edit.blade.php ENDPATH**/ ?>