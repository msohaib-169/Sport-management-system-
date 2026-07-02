

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">Match Schedule Details</h2>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('admin.schedules.edit', $schedule)); ?>" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="<?php echo e(route('admin.schedules.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Back
                        </a>
                    </div>
                </div>

                <?php if($errors->any()): ?>
                    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <!-- Schedule Details -->
                <div class="mb-8 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-black mb-4">Match Details</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Sport</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->event?->sport?->name ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Teams</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->event?->team1?->name ?? 'Team 1'); ?> vs <?php echo e($schedule->event?->team2?->name ?? 'Team 2'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Venue & Timing -->
                <div class="mb-8 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-black mb-4">Venue & Timing</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Venue</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->venue->name ?? 'N/A'); ?></p>
                            <p class="text-gray-700 text-sm"><?php echo e($schedule->venue->location ?? ''); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Date</p>
                            <p class="text-black font-semibold"><?php echo e(\Carbon\Carbon::parse($schedule->scheduled_date)->format('l, F d, Y')); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Time</p>
                            <p class="text-black font-semibold">
                                <?php echo e($schedule->scheduled_time ? \Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->format('h:i A') : 'TBD'); ?> - 
                                <?php echo e($schedule->scheduled_time ? \Carbon\Carbon::parse('2000-01-01 ' . $schedule->scheduled_time)->addMinutes($schedule->duration_minutes)->format('h:i A') : 'TBD'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Duration</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->duration_minutes); ?> minutes</p>
                        </div>
                    </div>
                </div>

                <!-- Status & Metadata -->
                <div class="mb-8 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-black mb-4">Status & Information</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Status</p>
                            <?php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-blue-100 text-blue-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                ];
                            ?>
                            <span class="px-3 py-1 rounded <?php echo e($statusColors[$schedule->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                                <?php echo e(ucfirst($schedule->status)); ?>

                            </span>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Confidence Score</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->confidence_score * 100); ?>%</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Created</p>
                            <p class="text-black font-semibold"><?php echo e($schedule->created_at->format('M d, Y H:i')); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Notes</p>
                            <p class="text-black"><?php echo e($schedule->notes ?? 'No notes'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Match Result Section -->
                <?php if($schedule->matchResult): ?>
                    <div class="mb-8 border-2 border-green-200 bg-green-50 p-6 rounded-lg mb-8">
                        <h3 class="text-lg font-bold text-black mb-4">✓ Match Result</h3>
                        <?php $result = $schedule->matchResult; ?>
                        
                        <div class="text-center mb-6 py-4 bg-white rounded border border-gray-300">
                            <h4 class="text-2xl font-bold text-black mb-3">
                                <?php echo e($schedule->event->team1->name ?? 'Team 1'); ?> 
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded"><?php echo e($result->team1_score); ?></span>
                                <span class="text-gray-500">VS</span>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded"><?php echo e($result->team2_score); ?></span>
                                <?php echo e($schedule->event->team2->name ?? 'Team 2'); ?>

                            </h4>
                            <?php if($result->result_status === 'draw'): ?>
                                <span class="inline-block px-3 py-1 rounded bg-yellow-100 text-yellow-800 font-semibold">DRAW</span>
                            <?php else: ?>
                                <?php if($result->winning_team === 1): ?>
                                    <span class="inline-block px-3 py-1 rounded bg-green-100 text-green-800 font-semibold"><?php echo e($schedule->event->team1->name ?? 'Team 1'); ?> WON</span>
                                <?php else: ?>
                                    <span class="inline-block px-3 py-1 rounded bg-green-100 text-green-800 font-semibold"><?php echo e($schedule->event->team2->name ?? 'Team 2'); ?> WON</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <div class="grid grid-cols-2 gap-6 mb-4 bg-white p-4 rounded border border-gray-300">
                            <div>
                                <p class="text-sm text-gray-600">Recorded By: <span class="font-semibold text-black"><?php echo e($result->recorder->name ?? 'Admin'); ?></span></p>
                                <p class="text-sm text-gray-600">Recorded At: <span class="font-semibold text-black"><?php echo e($result->recorded_at ? $result->recorded_at->format('M d, Y H:i') : 'N/A'); ?></span></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">ML Training Status:</p>
                                <?php if($result->sent_to_ml_model): ?>
                                    <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-800 text-sm font-semibold">Sent to ML Model</span>
                                    <br><small class="text-gray-600"><?php echo e($result->ml_processed_at ? $result->ml_processed_at->format('M d, Y H:i') : 'Processing...'); ?></small>
                                <?php else: ?>
                                    <span class="inline-block px-2 py-1 rounded bg-gray-100 text-gray-800 text-sm font-semibold">Not Sent</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <a href="<?php echo e(route('admin.schedules.showResultForm', $schedule)); ?>" class="inline-block bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit Result
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Result Form Button -->
                    <div class="mb-8 border-2 border-blue-200 bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-black mb-4">Match Result</h3>
                        <?php if($schedule->status === 'completed' || $schedule->status === 'pending'): ?>
                            <p class="mb-4 text-gray-700">Record the match result and prediction inputs. This data will be used for future match outcome predictions.</p>
                            <a href="<?php echo e(route('admin.schedules.showResultForm', $schedule)); ?>" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                + Record Match Result
                            </a>
                        <?php else: ?>
                            <div class="p-4 bg-blue-100 text-blue-800 rounded">
                                Results can only be recorded for pending or completed schedules.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="flex gap-3">
                    <?php
                        $showCollectDataButton = false;
                        if (
                            in_array($schedule->status, ['pending', 'confirmed'], true)
                            && !$schedule->matchResult
                            && $schedule->scheduled_time
                        ) {
                            $showCollectDataButton = \Carbon\Carbon::parse($schedule->scheduled_date->format('Y-m-d') . ' ' . $schedule->scheduled_time)
                                ->addMinutes((int) $schedule->duration_minutes)
                                ->isPast();
                        }
                    ?>

                    <?php if($showCollectDataButton): ?>
                        <form action="<?php echo e(route('admin.schedules.collectCompletedData', $schedule)); ?>" method="POST" class="inline" onsubmit="return confirm('Collect match and team data now?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2 px-4 rounded">
                                Collect Match Data
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($schedule->status === 'pending'): ?>
                        <form action="<?php echo e(route('admin.schedules.confirm', $schedule)); ?>" method="POST" class="inline" onsubmit="return confirm('Confirm this schedule?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                ✓ Confirm Schedule
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($schedule->status !== 'cancelled'): ?>
                        <button onclick="openCancelModal()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            × Cancel Schedule
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50" onclick="if(event.target === this) closeCancelModal()">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm">
        <h3 class="text-lg font-bold text-black mb-4">Cancel Schedule</h3>
        <p class="text-gray-700 mb-6">Are you sure you want to cancel this schedule? This action cannot be undone.</p>
        <div class="flex gap-3 justify-end">
            <button onclick="closeCancelModal()" class="px-4 py-2 bg-gray-500 hover:bg-gray-700 text-white rounded font-semibold">
                Keep It
            </button>
            <form action="<?php echo e(route('admin.schedules.cancel', $schedule)); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-700 text-white rounded font-semibold">
                    Yes, Cancel It
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openCancelModal() {
    document.getElementById('cancelModal').classList.remove('hidden');
}

function closeCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/admin/schedules/show.blade.php ENDPATH**/ ?>