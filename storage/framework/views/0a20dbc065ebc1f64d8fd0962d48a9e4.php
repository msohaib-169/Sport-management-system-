<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Events | USMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Figtree', sans-serif; 
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="bg-blue-600 text-white p-2 rounded-lg h-10 w-10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900">USMS</span>
                </a>
                <div class="flex items-center gap-4">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-gray-600 hover:text-gray-900">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="text-sm font-medium px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900">University Sports Events</h1>
                <p class="text-gray-600 mt-2">Explore all upcoming events and schedules.</p>
            </div>

            <?php if($events->isEmpty()): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <p class="text-gray-700 font-medium text-lg">No events available right now.</p>
                    <p class="text-gray-500 mt-2">Check back soon for updates.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-xl bg-white shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-blue-600 bg-blue-50 px-3 py-1 rounded-full"><?php echo e(optional($event->sport)->name ?? 'Event'); ?></span>
                                    <span class="text-xs font-semibold uppercase tracking-wide <?php echo e($event->status === 'completed' ? 'text-gray-600 bg-gray-100' : 'text-green-600 bg-green-100'); ?> px-3 py-1 rounded-full"><?php echo e(ucfirst($event->status)); ?></span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo e($event->title); ?></h3>                                
                                <div class="space-y-2 text-sm text-gray-600 border-t pt-4">
                                    <div class="flex justify-between">
                                        <span class="font-medium text-gray-900">Date:</span>
                                        <span><?php echo e(optional($event->schedule)->scheduled_date ? optional($event->schedule->scheduled_date)->format('M d, Y') : $event->created_at->format('M d, Y')); ?></span>
                                    </div>
                                    <?php if(optional($event->schedule)->scheduled_time): ?>
                                        <div class="flex justify-between">
                                            <span class="font-medium text-gray-900">Time:</span>
                                            <span><?php echo e(\Carbon\Carbon::parse($event->schedule->scheduled_time)->format('h:i A')); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if(optional($event->schedule)->venue): ?>
                                        <div class="flex justify-between">
                                            <span class="font-medium text-gray-900">Venue:</span>
                                            <span><?php echo e($event->schedule->venue->name); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH D:\university-sports\resources\views/events.blade.php ENDPATH**/ ?>