

<?php $__env->startSection('title', 'Student Performance - ' . (optional($student->user)->name ?? 'Unknown Student')); ?>

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- DEBUG: Verify correct student data is being displayed -->
        <?php
            $displayStudentId = $student->id ?? null;
            $validationId = $_student_id_validation ?? null;
            if ($displayStudentId && $validationId && $displayStudentId != $validationId) {
                \Illuminate\Support\Facades\Log::warning('Student ID mismatch in view', [
                    'display_id' => $displayStudentId,
                    'validation_id' => $validationId
                ]);
            }
        ?>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold"><?php echo e($identity['name'] ?? ('Student ' . ($student->id ?? ''))); ?></h2>
                        <p class="text-gray-500 text-sm mt-1">Reg #: <?php echo e($identity['registration_number'] ?? 'Not Assigned'); ?></p>
                        <!-- DEBUG: Display student ID for verification -->
                        <p class="text-gray-400 text-xs mt-2">Student ID: <code><?php echo e($student->id); ?></code></p>
                    </div>
                    <a href="<?php echo e(route('admin.performance.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        ← Back to Performance
                    </a>
                </div>

                <?php if(isset($performance['error']) && $performance['error']): ?>
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6">
                        <p class="font-bold">Performance Data Processing</p>
                        <p class="text-sm"><?php echo e($performance['message'] ?? 'Backend is calculating performance metrics...'); ?></p>
                    </div>
                <?php endif; ?>
                <?php if(!empty($performance['warning'])): ?>
                    <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6">
                        <p class="font-bold">Local Dataset Calculation</p>
                        <p class="text-sm"><?php echo e($performance['warning']); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Performance Metrics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium">Overall Score</div>
                        <div class="text-3xl font-bold text-blue-600"><?php echo e(isset($performance['total_score']) ? round($performance['total_score'], 1) : 'N/A'); ?>%</div>
                        <div class="text-xs text-gray-500 mt-1">Out of 100</div>
                    </div>

                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium">Rating</div>
                        <div class="text-2xl font-bold text-green-600"><?php echo e($performance['performance_rating'] ?? 'N/A'); ?></div>
                        <div class="text-xs text-gray-500 mt-1">Performance Level</div>
                    </div>

                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium">Consistency</div>
                        <div class="text-3xl font-bold text-purple-600"><?php echo e(isset($performance['consistency_score']) ? round($performance['consistency_score'], 1) : 0); ?>%</div>
                        <div class="text-xs text-gray-500 mt-1">Performance Stability</div>
                    </div>

                    <div class="bg-orange-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium">Engagement</div>
                        <div class="text-2xl font-bold text-orange-600"><?php echo e($performance['engagement_level'] ?? 'Low'); ?></div>
                        <div class="text-xs text-gray-500 mt-1">Activity Level</div>
                    </div>
                </div>

                <!-- Teams Section -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <h3 class="text-lg font-semibold mb-4">Teams</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Teams:</span>
                                <span class="font-semibold"><?php echo e($performance['teams']['total_teams'] ?? 0); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Avg Team Rating:</span>
                                <span class="font-semibold"><?php echo e(isset($performance['teams']['avg_team_rating']) ? round($performance['teams']['avg_team_rating'], 1) : 0); ?>/100</span>
                            </div>
                            <?php if(!empty($performance['teams']['captain_status'])): ?>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Captain Of:</span>
                                    <span class="font-semibold text-blue-600"><?php echo e(count($performance['teams']['captain_status'])); ?> team(s)</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if(!empty($performance['teams']['teams_list'])): ?>
                            <div class="space-y-2">
                                <?php $__currentLoopData = $performance['teams']['teams_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="bg-white p-2 rounded border border-gray-200">
                                        <div class="font-medium"><?php echo e($team['team_name']); ?></div>
                                        <div class="text-xs text-gray-600"><?php echo e($team['sport']); ?> - <?php echo e($team['members_count']); ?> members</div>
                                        <?php if($team['is_captain']): ?>
                                            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded mt-1">👑 Captain</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Matches Section -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <h3 class="text-lg font-semibold mb-4">Match Performance</h3>
                    <div class="grid grid-cols-3 md:grid-cols-4 gap-4 mb-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600"><?php echo e($performance['matches']['total_matches'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Total Matches</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600"><?php echo e($performance['matches']['matches_won'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Wins</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-red-600"><?php echo e($performance['matches']['matches_lost'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Losses</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600"><?php echo e(isset($performance['matches']['win_rate']) ? round($performance['matches']['win_rate'], 1) : 0); ?>%</div>
                            <div class="text-xs text-gray-600">Win Rate</div>
                        </div>
                    </div>
                </div>

                <!-- Sports Section -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <h3 class="text-lg font-semibold mb-4">Sports</h3>
                    <div class="flex justify-between items-start">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Sports:</span>
                                <span class="font-semibold"><?php echo e($performance['sports']['total_sports'] ?? 0); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Primary Sport:</span>
                                <span class="font-semibold"><?php echo e($performance['sports']['primary_sport'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <?php if(!empty($performance['sports']['sports_list'])): ?>
                            <div>
                                <?php $__currentLoopData = $performance['sports']['sports_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-2"><?php echo e($sport['sport_name']); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Events Section -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mb-6">
                    <h3 class="text-lg font-semibold mb-4">Events & Participation</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600"><?php echo e($performance['events']['total_events'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Total Events</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600"><?php echo e($performance['events']['events_attended'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Attended</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600"><?php echo e(isset($performance['events']['event_participation_rate']) ? round($performance['events']['event_participation_rate'], 1) : 0); ?>%</div>
                            <div class="text-xs text-gray-600">Participation Rate</div>
                        </div>
                    </div>
                </div>

                <!-- Achievements -->
                <?php if(!empty($performance['achievements']['badges'])): ?>
                    <div class="bg-gray-50 p-6 rounded-lg shadow-inner">
                        <h3 class="text-lg font-semibold mb-4">Achievements</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $performance['achievements']['badges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white p-4 rounded-lg border border-yellow-200 text-center">
                                    <div class="text-3xl mb-2"><?php echo e($badge['icon']); ?></div>
                                    <div class="font-semibold text-gray-900"><?php echo e($badge['name']); ?></div>
                                    <div class="text-xs text-gray-600 mt-1"><?php echo e($badge['description']); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Dataset Features Used -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mt-6">
                    <h3 class="text-lg font-semibold mb-4">Dataset Features (Used for Model)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded border border-gray-200">
                            <div class="text-xs text-gray-500">Recent Form</div>
                            <div class="text-xl font-bold text-blue-600"><?php echo e($datasetFeatures['recent_form_score'] ?? 0); ?></div>
                        </div>
                        <div class="bg-white p-4 rounded border border-gray-200">
                            <div class="text-xs text-gray-500">Career Rating</div>
                            <div class="text-xl font-bold text-green-600"><?php echo e($datasetFeatures['career_rating'] ?? 0); ?></div>
                        </div>
                        <div class="bg-white p-4 rounded border border-gray-200">
                            <div class="text-xs text-gray-500">Fitness Score</div>
                            <div class="text-xl font-bold text-orange-600"><?php echo e($datasetFeatures['fitness_score'] ?? 0); ?></div>
                        </div>
                        <div class="bg-white p-4 rounded border border-gray-200">
                            <div class="text-xs text-gray-500">Consistency Score</div>
                            <div class="text-xl font-bold text-purple-600"><?php echo e($datasetFeatures['consistency_score'] ?? 0); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Team Participation -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mt-6">
                    <h3 class="text-lg font-semibold mb-4">Team Participation Details</h3>
                    <?php if(!empty($teamDetails)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-white border-b">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Team</th>
                                        <th class="px-4 py-2 text-left">Sport</th>
                                        <th class="px-4 py-2 text-center">Members</th>
                                        <th class="px-4 py-2 text-center">Role</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php $__currentLoopData = $teamDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4 py-2"><?php echo e($detail['team']->name ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2"><?php echo e($detail['sport']->name ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2 text-center"><?php echo e($detail['members_count'] ?? 0); ?></td>
                                            <td class="px-4 py-2 text-center">
                                                <?php if($detail['is_captain']): ?>
                                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Captain</span>
                                                <?php elseif($detail['is_vice_captain']): ?>
                                                    <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-xs font-semibold">Vice Captain</span>
                                                <?php else: ?>
                                                    <span class="text-gray-500 text-xs">Member</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">No team participation found for this student.</p>
                    <?php endif; ?>
                </div>

                <!-- Event Participation -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-inner mt-6">
                    <h3 class="text-lg font-semibold mb-4">Event Participation Details</h3>
                    <?php if(!empty($eventDetails)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-white border-b">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Event</th>
                                        <th class="px-4 py-2 text-left">Team</th>
                                        <th class="px-4 py-2 text-left">Sport</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Date</th>
                                        <th class="px-4 py-2 text-left">Registered At</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php $__currentLoopData = $eventDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4 py-2"><?php echo e($detail['event']->title ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2"><?php echo e($detail['team']->name ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2"><?php echo e($detail['sport']->name ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2"><?php echo e(ucfirst($detail['registration_status'] ?? 'N/A')); ?></td>
                                            <td class="px-4 py-2">
                                                <?php echo e(optional($detail['scheduled_date'])->format('M d, Y')
                                                    ?? optional($detail['event']->created_at)->format('M d, Y')
                                                    ?? 'N/A'); ?>

                                            </td>
                                            <td class="px-4 py-2"><?php echo e(optional($detail['registration_date'])->format('M d, Y H:i') ?? 'N/A'); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-500">No event participation found for this student.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/performance/show.blade.php ENDPATH**/ ?>