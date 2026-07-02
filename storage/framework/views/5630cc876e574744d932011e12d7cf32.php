<?php
    // Get the logo path from config, or use a default if not set
    $logoPath = config('app.logo_path', 'images/logo.png');
?>

<img src="<?php echo e(asset('images/university logo.avif')); ?>" <?php echo e($attributes); ?> alt="Logo" />
<?php /**PATH D:\university-sports\resources\views/components/application-logo.blade.php ENDPATH**/ ?>