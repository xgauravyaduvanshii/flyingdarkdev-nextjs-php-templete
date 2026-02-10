<?php $__env->startSection('title', 'Page Not Found - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold gradient-text mb-4">404</h1>
            <h2 class="text-2xl font-bold text-white mb-4">Page Not Found</h2>
            <p class="text-gray-300 mb-8">
                The page you're looking for doesn't exist or has been moved. Let's get you back on track.
            </p>
        </div>

        <div class="space-y-4">
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary inline-block">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Go to Dashboard
            </a>
            <div class="text-gray-400">
                <a href="<?php echo e(url('/')); ?>" class="text-accent-purple hover:text-accent-blue transition-colors">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/errors/404.blade.php ENDPATH**/ ?>