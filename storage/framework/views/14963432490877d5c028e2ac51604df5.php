<?php $__env->startSection('content'); ?>
<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Welcome Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="flex flex-col md:flex-row items-center p-6">
                <!-- Left side image -->
                <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center shadow-md">
                        <svg class="w-10 h-10 md:w-12 md:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <!-- Right side content -->
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-xl md:text-2xl font-bold mb-2 text-gray-900">Welcome to Admin Panel</h2>
                    <p class="text-gray-600 text-base">Sport Management System Dashboard</p>
                    <div class="mt-2 flex items-center text-sm text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Last updated: <?php echo e(now()->format('F j, Y g:i A')); ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- ML Features Info Banner -->
        <div class="bg-gradient-to-r from-purple-50 to-blue-50 border border-purple-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="text-2xl">🤖</span>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-gray-900">Smart Sport Management</h3>
                    <p class="mt-1 text-sm text-gray-700">
                        Events and schedules are now created automatically by AI algorithms! Click <strong>"Generate Matches (ML)"</strong> to let our system analyze team performance and create optimal matchups. Then use <strong>"Suggest Best Players"</strong> for create team and member assignments.
                    </p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            <!-- Total Students Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Students</h3>
                            <p class="text-3xl font-bold mt-1 text-gray-900"><?php echo e(number_format($totalStudents)); ?></p>
                            <p class="text-xs text-gray-500 mt-1">Registered in system</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Events Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Active Events</h3>
                            <p class="text-3xl font-bold mt-1 text-gray-900"><?php echo e(number_format($activeEvents)); ?></p>
                            <p class="text-xs text-gray-500 mt-1">Upcoming or ongoing</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Events Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Completed Events</h3>
                            <p class="text-3xl font-bold mt-1 text-gray-900"><?php echo e(number_format($completedEvents)); ?></p>
                            <p class="text-xs text-gray-500 mt-1">Successfully concluded</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pending Approvals</h3>
                            <p class="text-3xl font-bold mt-1 text-gray-900"><?php echo e(number_format($pendingApprovals)); ?></p>
                            <p class="text-xs text-gray-500 mt-1">Awaiting review</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Student Event Participation Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Student Event Participation</h3>
                            <p class="text-sm text-gray-500">Overall participation rate</p>
                        </div>
                        <span class="text-xs font-medium text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Live Data</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="participationChart"></canvas>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="text-sm text-gray-600">Total Students: <span class="font-semibold"><?php echo e(number_format($chartData['studentEventParticipation']['total'] ?? 0)); ?></span></p>
                        <p class="text-xs text-gray-500 mt-1">
                            Participating: <?php echo e(number_format($chartData['studentEventParticipation']['data'][0] ?? 0)); ?> | 
                            Not Participating: <?php echo e(number_format($chartData['studentEventParticipation']['data'][1] ?? 0)); ?>

                        </p>
                    </div>
                </div>
            </div>

            <!-- Sports Popularity Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Sports Popularity</h3>
                            <p class="text-sm text-gray-500">Based on event registrations</p>
                        </div>
                        <span class="text-xs font-medium text-green-600 bg-green-50 px-3 py-1 rounded-full">Top 6 Sports</span>
                    </div>
                        <div class="relative h-64">
                            <canvas id="sportsChart"></canvas>
                        </div>
                    <div class="mt-4 text-center">
                        <p class="text-xs text-gray-500">Most popular: <?php echo e($chartData['sportsPopularity']['labels'][0] ?? 'No data'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Analytics Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Event Timeline Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Event Timeline</h3>
                            <p class="text-sm text-gray-500">Events per month (last 6 months)</p>
                        </div>
                        <span class="text-xs font-medium text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Monthly View</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="eventTimelineChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Registration Trends Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Registration Trends</h3>
                            <p class="text-sm text-gray-500">Daily registrations (last 30 days)</p>
                        </div>
                        <span class="text-xs font-medium text-cyan-600 bg-cyan-50 px-3 py-1 rounded-full">Daily Activity</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="registrationTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- More Analytics Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Team Formation Statistics -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Team Formation Status</h3>
                            <p class="text-sm text-gray-500">Team approval breakdown</p>
                        </div>
                        <span class="text-xs font-medium text-orange-600 bg-orange-50 px-3 py-1 rounded-full">Status Overview</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="teamFormationChart"></canvas>
                    </div>
                    <div class="mt-4 text-center">
                        <?php
                            $teamData = $chartData['teamFormationStats']['data'] ?? [0, 0, 0];
                            $totalTeams = array_sum($teamData);
                        ?>
                        <p class="text-xs text-gray-500">Total Teams: <?php echo e($totalTeams); ?></p>
                    </div>
                </div>
            </div>

            <!-- Department Comparison Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Department Comparison</h3>
                            <p class="text-sm text-gray-500">Student participation by department</p>
                        </div>
                        <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Participation Rate</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="departmentComparisonChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Department Participation -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Department Participation</h3>
                        <span class="text-xs text-gray-500">Ranked by participation rate</span>
                    </div>
                    
                    <?php if(count($departmentParticipation) > 0): ?>
                        <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                            <?php $__currentLoopData = $departmentParticipation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition-shadow bg-white">
                                <div class="flex justify-between items-center mb-2">
                                    <div class="flex-1">
                                        <div class="flex justify-between items-center">
                                            <h4 class="text-sm font-semibold text-gray-900 truncate"><?php echo e($dept['name']); ?></h4>
                                            <span class="text-xs font-medium px-2 py-1 rounded-full
                                                <?php if($dept['participation_rate'] >= 50): ?> bg-green-100 text-green-800
                                                <?php elseif($dept['participation_rate'] >= 25): ?> bg-yellow-100 text-yellow-800
                                                <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                                                <?php echo e(number_format($dept['participation_rate'], 1)); ?>%
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-4 text-xs text-gray-600 mt-2">
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                                </svg>
                                                <span><?php echo e($dept['total_students']); ?> students</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span><?php echo e($dept['teams_count']); ?> teams</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="mt-3">
                                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                                        <span>Participation Progress</span>
                                        <span><?php echo e($dept['participating_students']); ?> / <?php echo e($dept['total_students']); ?> students</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: <?php echo e(min(100, max(0, $dept['participation_rate']))); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <div class="text-gray-400 mb-3">
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">No Department Data Available</h3>
                            <p class="text-xs text-gray-500">Data will appear once departments and students are added.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions & Upcoming Events -->
            <div class="space-y-6">
                <!-- AI-Powered Features -->
                <div class="bg-gradient-to-r from-purple-50 to-blue-50 overflow-hidden shadow-sm sm:rounded-lg border border-purple-200">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">🤖 AI-Powered Features</h3>
                                <p class="text-xs text-gray-600 mt-1">Automated event & schedule generation</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <a href="<?php echo e(route('admin.events.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-purple-100 to-purple-150 rounded-lg hover:from-purple-200 hover:to-purple-250 transition-all duration-200 border border-purple-300">
                                <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center mb-3 group-hover:bg-purple-300 transition-colors">
                                    <span class="text-lg">⚡</span>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Generate Matches</span>
                                <span class="text-xs text-gray-600 mt-1">Auto create matchups</span>
                            </a>
                            
                            <a href="<?php echo e(route('admin.schedules.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-blue-100 to-blue-150 rounded-lg hover:from-blue-200 hover:to-blue-250 transition-all duration-200 border border-blue-300">
                                <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center mb-3 group-hover:bg-blue-300 transition-colors">
                                    <span class="text-lg">📅</span>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Auto-Schedule</span>
                                <span class="text-xs text-gray-600 mt-1">Optimal scheduling</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                            <span class="text-xs text-gray-500">Manage your system</span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <a href="<?php echo e(route('admin.users.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg hover:from-blue-100 hover:to-blue-200 transition-all duration-200 border border-blue-200">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-blue-200 transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Manage Users</span>
                                <span class="text-xs text-gray-500 mt-1">Students & Admins</span>
                            </a>
                            
                            <a href="<?php echo e(route('admin.events.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-green-50 to-green-100 rounded-lg hover:from-green-100 hover:to-green-200 transition-all duration-200 border border-green-200">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-green-200 transition-colors">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Manage Events</span>
                                <span class="text-xs text-gray-500 mt-1">Schedule & Results</span>
                            </a>
                            
                            <a href="<?php echo e(route('admin.teams.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg hover:from-purple-100 hover:to-purple-200 transition-all duration-200 border border-purple-200">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-purple-200 transition-colors">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Manage Teams</span>
                                <span class="text-xs text-gray-500 mt-1">Team approvals</span>
                            </a>
                            
                            <a href="<?php echo e(route('admin.notifications.index')); ?>" class="group flex flex-col items-center justify-center p-5 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg hover:from-yellow-100 hover:to-yellow-200 transition-all duration-200 border border-yellow-200">
                                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-yellow-200 transition-colors">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 text-sm">Notifications</span>
                                <span class="text-xs text-gray-500 mt-1">System alerts</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <?php if(count($upcomingEvents) > 0): ?>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Upcoming Events</h3>
                            <a href="<?php echo e(route('admin.events.index')); ?>" class="text-xs text-blue-600 hover:text-blue-800">View All</a>
                        </div>
                        
                        <div class="space-y-4">
                            <?php $__currentLoopData = $upcomingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-gray-900 mb-1"><?php echo e($event->name); ?></h4>
                                        <div class="flex items-center space-x-3 text-xs text-gray-600">
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span><?php echo e(optional($event->start_date)->format('M d, Y') ?? 'Date TBD'); ?></span>
                                            </div>
                                            <?php if($event->sport): ?>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                                                </svg>
                                                <span><?php echo e($event->sport->name); ?></span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span class="text-xs font-medium px-2 py-1 rounded-full
                                        <?php if(($event->status ?? null) == 'upcoming'): ?> bg-blue-100 text-blue-800
                                        <?php elseif(($event->status ?? null) == 'ongoing'): ?> bg-green-100 text-green-800
                                        <?php elseif(($event->status ?? null) == 'confirmed'): ?> bg-indigo-100 text-indigo-800
                                        <?php elseif(($event->status ?? null) == 'pending'): ?> bg-yellow-100 text-yellow-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e(ucfirst($event->status ?? 'N/A')); ?>

                                    </span>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let participationChartInstance = null;
    let sportsChartInstance = null;
    let eventTimelineChartInstance = null;
    let registrationTrendsChartInstance = null;
    let teamFormationChartInstance = null;
    let departmentComparisonChartInstance = null;

    // Student Event Participation Pie Chart
    const participationCtx = document.getElementById('participationChart');
    if (participationCtx) {
        participationChartInstance = new Chart(participationCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($chartData['studentEventParticipation']['labels'] ?? ['Participating', 'Not Participating'], 512) ?>,
                datasets: [{
                    data: <?php echo json_encode($chartData['studentEventParticipation']['data'] ?? [0, 0], 512) ?>,
                    backgroundColor: ['#10B981', '#EF4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.toLocaleString();
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }

    // Sports Popularity Doughnut Chart
    const sportsCtx = document.getElementById('sportsChart');
    if (sportsCtx) {
        sportsChartInstance = new Chart(sportsCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($chartData['sportsPopularity']['labels'] ?? [], 15, 512) ?>,
                datasets: [{
                    data: <?php echo json_encode($chartData['sportsPopularity']['data'] ?? [], 15, 512) ?>,
                    backgroundColor: ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }

    // Event Timeline Line Chart
    const eventTimelineCtx = document.getElementById('eventTimelineChart');
    if (eventTimelineCtx) {
        eventTimelineChartInstance = new Chart(eventTimelineCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartData['eventTimeline']['labels'] ?? [], 15, 512) ?>,
                datasets: [{
                    label: 'Events',
                    data: <?php echo json_encode($chartData['eventTimeline']['data'] ?? [], 15, 512) ?>,
                    borderColor: '#8B5CF6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#8B5CF6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });
    }

    // Registration Trends Area Chart
    const registrationTrendsCtx = document.getElementById('registrationTrendsChart');
    if (registrationTrendsCtx) {
        registrationTrendsChartInstance = new Chart(registrationTrendsCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartData['registrationTrends']['labels'] ?? [], 15, 512) ?>,
                datasets: [{
                    label: 'Registrations',
                    data: <?php echo json_encode($chartData['registrationTrends']['data'] ?? [], 15, 512) ?>,
                    borderColor: '#06B6D4',
                    backgroundColor: 'rgba(6, 182, 212, 0.2)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#06B6D4',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            maxTicksLimit: 7
                        }
                    }
                }
            }
        });
    }

    // Team Formation Statistics Pie Chart
    const teamFormationCtx = document.getElementById('teamFormationChart');
    if (teamFormationCtx) {
        teamFormationChartInstance = new Chart(teamFormationCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($chartData['teamFormationStats']['labels'] ?? ['Approved', 'Pending', 'Rejected']) ?>,
                datasets: [{
                    data: <?php echo json_encode($chartData['teamFormationStats']['data'] ?? [0, 0, 0]) ?>,
                    backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }

    // Department Comparison Bar Chart
    const departmentComparisonCtx = document.getElementById('departmentComparisonChart');
    if (departmentComparisonCtx) {
        const deptData = <?php echo json_encode($chartData['departmentComparison'], 15, 512) ?>;
        departmentComparisonChartInstance = new Chart(departmentComparisonCtx, {
            type: 'bar',
            data: {
                labels: deptData.labels || [],
                datasets: deptData.datasets || []
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    }

    function updateChartInstance(chart, nextLabels, nextDataOrDatasets) {
        if (!chart) return;
        if (Array.isArray(nextLabels)) {
            chart.data.labels = nextLabels;
        }

        // For pie/doughnut/line with single dataset
        if (Array.isArray(nextDataOrDatasets)) {
            if (chart.data.datasets && chart.data.datasets[0]) {
                chart.data.datasets[0].data = nextDataOrDatasets;
            }
        } else if (nextDataOrDatasets && typeof nextDataOrDatasets === 'object') {
            // For bar chart with datasets
            chart.data.datasets = nextDataOrDatasets.datasets || chart.data.datasets;
        }

        chart.update('none');
    }

    async function refreshDashboardCharts() {
        try {
            const response = await fetch(`<?php echo e(route('admin.dashboard.data')); ?>`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) return;
            const payload = await response.json();
            const cd = payload.chartData || {};

            // Participation
            updateChartInstance(
                participationChartInstance,
                cd.studentEventParticipation?.labels,
                cd.studentEventParticipation?.data
            );

            // Sports popularity
            updateChartInstance(
                sportsChartInstance,
                cd.sportsPopularity?.labels,
                cd.sportsPopularity?.data
            );

            // Event timeline
            if (eventTimelineChartInstance && cd.eventTimeline) {
                eventTimelineChartInstance.data.labels = cd.eventTimeline.labels || [];
                if (eventTimelineChartInstance.data.datasets?.[0]) {
                    eventTimelineChartInstance.data.datasets[0].data = cd.eventTimeline.data || [];
                }
                eventTimelineChartInstance.update('none');
            }

            // Registration trends
            if (registrationTrendsChartInstance && cd.registrationTrends) {
                registrationTrendsChartInstance.data.labels = cd.registrationTrends.labels || [];
                if (registrationTrendsChartInstance.data.datasets?.[0]) {
                    registrationTrendsChartInstance.data.datasets[0].data = cd.registrationTrends.data || [];
                }
                registrationTrendsChartInstance.update('none');
            }

            // Team formation
            updateChartInstance(
                teamFormationChartInstance,
                cd.teamFormationStats?.labels,
                cd.teamFormationStats?.data
            );

            // Department comparison
            if (departmentComparisonChartInstance && cd.departmentComparison) {
                departmentComparisonChartInstance.data.labels = cd.departmentComparison.labels || [];
                departmentComparisonChartInstance.data.datasets = cd.departmentComparison.datasets || [];
                departmentComparisonChartInstance.update('none');
            }
        } catch (e) {
            // ignore; next poll will retry
        }
    }

    // "Live Data" refresh: poll every 10 seconds
    setInterval(refreshDashboardCharts, 10000);
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>