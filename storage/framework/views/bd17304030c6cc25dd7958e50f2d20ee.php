<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-vh-100 d-flex flex-column flex-sm-row justify-content-center align-items-center pt-6 sm:pt-0" 
             style="background-image: url('<?php echo e(asset('images/background for login and register.jpeg')); ?>'); 
                    background-size: cover; 
                    background-position: center; 
                    background-repeat: no-repeat;">
            <div class="w-100" style="max-width: 500px;">
                <div class="mt-6 px-6 py-4 bg-white shadow-lg overflow-hidden rounded-4">
                    <?php echo e($slot); ?>

                </div>
            </div>
        </div>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html><?php /**PATH D:\university-sports\resources\views/layouts/guest.blade.php ENDPATH**/ ?>