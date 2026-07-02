

<?php $__env->startSection('title', 'My Performance'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Performance</h1>
                        <p class="text-gray-600 mt-1">Track your sports achievements, statistics, and engagement level</p>
                        <p class="text-gray-400 text-sm mt-2">Reg #: <?php echo e($identity['registration_number'] ?? 'Not Assigned'); ?></p>
                    </div>
                    <div class="bg-indigo-50 px-6 py-4 rounded-lg">
                        <div class="text-sm text-gray-600 font-medium mb-1">Performance Index</div>
                        <div class="text-4xl font-bold text-indigo-600"><?php echo e(round($performanceIndex, 1)); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php if(isset($performance['error']) && $performance['error']): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded">
                <p class="font-bold">⚠️ Performance Data Processing</p>
                <p class="text-sm mt-1"><?php echo e($performance['message'] ?? 'Backend is calculating performance metrics...'); ?></p>
            </div>
        <?php endif; ?>

        <?php if(!empty($performance['warning'])): ?>
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <p class="font-bold">💡 Local Calculation Mode</p>
                <p class="text-sm mt-1"><?php echo e($performance['warning']); ?></p>
            </div>
        <?php endif; ?>

        <!-- Key Performance Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Overall Score -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-blue-700 font-semibold uppercase tracking-wide">Overall Score</div>
                        <div class="text-4xl font-bold text-blue-600 mt-2">
                            <?php echo e(isset($performance['total_score']) ? round($performance['total_score'], 1) : 'N/A'); ?>%
                        </div>
                        <div class="text-xs text-blue-600 mt-1">Out of 100</div>
                    </div>
                    <div class="text-5xl opacity-20">📈</div>
                </div>
            </div>

            <!-- Performance Rating -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-green-700 font-semibold uppercase tracking-wide">Rating</div>
                        <div class="text-3xl font-bold text-green-600 mt-2"><?php echo e($performance['performance_rating'] ?? 'N/A'); ?></div>
                        <div class="text-xs text-green-600 mt-1">Performance Level</div>
                    </div>
                    <div class="text-5xl opacity-20">⭐</div>
                </div>
            </div>

            <!-- Engagement Level -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-purple-700 font-semibold uppercase tracking-wide">Engagement</div>
                        <div class="text-3xl font-bold text-purple-600 mt-2"><?php echo e($performance['engagement_level'] ?? 'Low'); ?></div>
                        <div class="text-xs text-purple-600 mt-1">Activity Level</div>
                    </div>
                    <div class="text-5xl opacity-20">🎯</div>
                </div>
            </div>

            <!-- Consistency -->
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 p-6 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-orange-700 font-semibold uppercase tracking-wide">Consistency</div>
                        <div class="text-4xl font-bold text-orange-600 mt-2">
                            <?php echo e(isset($performance['consistency_score']) ? round($performance['consistency_score'], 1) : 0); ?>%
                        </div>
                        <div class="text-xs text-orange-600 mt-1">Stability</div>
                    </div>
                    <div class="text-5xl opacity-20">🔄</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Teams Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">🏆 My Teams</h3>
                        <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                            <?php echo e($performance['teams']['total_teams'] ?? 0); ?>

                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Teams</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['teams']['total_teams'] ?? 0); ?></span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Avg Team Rating</span>
                            <span class="font-bold text-gray-900">
                                <?php echo e(isset($performance['teams']['avg_team_rating']) ? round($performance['teams']['avg_team_rating'], 1) : 0); ?>/100
                            </span>
                        </div>
                        <?php if(!empty($performance['teams']['captain_status'])): ?>
                            <div class="flex justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                <span class="text-gray-600">👑 Captain Of</span>
                                <span class="font-bold text-yellow-700"><?php echo e(count($performance['teams']['captain_status'])); ?> team(s)</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if(!empty($performance['teams']['teams_list'])): ?>
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Team Breakdown</p>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                <?php $__currentLoopData = $performance['teams']['teams_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200 hover:shadow-sm transition-shadow">
                                        <div class="font-semibold text-gray-900"><?php echo e($team['team_name'] ?? 'Unknown'); ?></div>
                                        <div class="text-sm text-gray-600 mt-1">
                                            <?php echo e($team['sport'] ?? 'N/A'); ?> • <?php echo e($team['members_count'] ?? 0); ?> members
                                        </div>
                                        <?php if($team['is_captain']): ?>
                                            <span class="inline-block bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-1 rounded mt-2">👑 CAPTAIN</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Match Statistics Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">⚽ Match Stats</h3>
                        <span class="bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full">
                            <?php echo e($performance['matches']['total_matches'] ?? 0); ?> Matches
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-blue-600"><?php echo e($performance['matches']['total_matches'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600 mt-1">Total Matches</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-purple-600">
                                <?php echo e(isset($performance['matches']['win_rate']) ? round($performance['matches']['win_rate'], 0) : 0); ?>%
                            </div>
                            <div class="text-xs text-gray-600 mt-1">Win Rate</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center border-2 border-green-300">
                            <div class="text-3xl font-bold text-green-600"><?php echo e($performance['matches']['matches_won'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600 mt-1">Wins 🎉</div>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg text-center">
                            <div class="text-3xl font-bold text-red-600"><?php echo e($performance['matches']['matches_lost'] ?? 0); ?></div>
                            <div class="text-xs text-gray-600 mt-1">Losses</div>
                        </div>
                    </div>

                    <?php if(!empty($performance['matches']['recent_matches'])): ?>
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Recent Matches</p>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                <?php $__currentLoopData = $performance['matches']['recent_matches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                        <div class="flex-1">
                                            <div class="text-sm font-semibold text-gray-900">
                                                <?php echo e($match['team'] ?? 'Team'); ?> vs <?php echo e($match['opponent'] ?? 'Opponent'); ?>

                                            </div>
                                            <div class="text-xs text-gray-500"><?php echo e($match['date'] ?? 'N/A'); ?></div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold"><?php echo e($match['score'] ?? '0-0'); ?></div>
                                            <div class="text-xs font-semibold">
                                                <?php if(strtolower($match['result']) === 'win'): ?>
                                                    <span class="text-green-600">✓ Win</span>
                                                <?php elseif(strtolower($match['result']) === 'loss'): ?>
                                                    <span class="text-red-600">✗ Loss</span>
                                                <?php else: ?>
                                                    <span class="text-gray-600">• Draw</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Sports Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">🎽 Sports</h3>
                        <span class="bg-purple-100 text-purple-700 text-sm font-semibold px-3 py-1 rounded-full">
                            <?php echo e($performance['sports']['total_sports'] ?? 0); ?>

                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Sports</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['sports']['total_sports'] ?? 0); ?></span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Primary Sport</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['sports']['primary_sport'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Sport Diversity</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['sports']['sport_diversity'] ?? 0); ?> different</span>
                        </div>
                    </div>

                    <?php if(!empty($performance['sports']['sports_list'])): ?>
                        <div class="border-t pt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Sports You're In</p>
                            <div class="space-y-2">
                                <?php $__currentLoopData = $performance['sports']['sports_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center gap-2 p-2 bg-purple-50 rounded-lg border border-purple-200">
                                        <span class="font-medium text-gray-900"><?php echo e($sport['sport_name'] ?? 'Unknown'); ?></span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Events Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">📅 Events</h3>
                        <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-3 py-1 rounded-full">
                            <?php echo e($performance['events']['total_events'] ?? 0); ?>

                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Events</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['events']['total_events'] ?? 0); ?></span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Attended</span>
                            <span class="font-bold text-gray-900"><?php echo e($performance['events']['events_attended'] ?? 0); ?></span>
                        </div>
                        <div class="flex justify-between p-3 bg-orange-50 rounded-lg border border-orange-200">
                            <span class="text-gray-600">Participation Rate</span>
                            <span class="font-bold text-orange-700">
                                <?php echo e(isset($performance['events']['event_participation_rate']) ? round($performance['events']['event_participation_rate'], 0) : 0); ?>%
                            </span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Quick Links</p>
                        <div class="space-y-2">
                            <a href="<?php echo e(route('student.events.index')); ?>" class="block p-3 bg-orange-50 rounded-lg border border-orange-200 text-orange-700 hover:bg-orange-100 transition-colors font-medium text-center">
                                View All Events →
                            </a>
                            <a href="<?php echo e(route('student.teams.index')); ?>" class="block p-3 bg-blue-50 rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-100 transition-colors font-medium text-center">
                                View My Teams →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/performance/index.blade.php ENDPATH**/ ?>