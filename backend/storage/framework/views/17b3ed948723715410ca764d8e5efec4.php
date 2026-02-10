<?php $__env->startSection('title', 'Forgot Password - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-r from-accent-purple to-accent-blue rounded-xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold gradient-text mb-2">Reset Password</h2>
            <p class="text-gray-300">Enter your email to receive a password reset link</p>
        </div>

        <div class="glass-card p-8">
            <form class="space-y-6" action="<?php echo e(route('password.email')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                
                <?php if(session('status')): ?>
                    <div class="p-4 glass-card border border-green-500 rounded-lg text-green-400">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="input-glass <?php echo e($errors->has('email') ? 'border-red-500' : ''); ?>"
                           value="<?php echo e(old('email')); ?>"
                           placeholder="Enter your email">
                    <?php if($errors->has('email')): ?>
                        <p class="mt-1 text-sm text-red-400"><?php echo e($errors->first('email')); ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <button type="submit" class="btn-primary w-full">
                        Send Reset Link
                    </button>
                </div>

                <div class="text-center">
                    <a href="<?php echo e(route('login')); ?>" class="text-accent-purple hover:text-accent-blue transition-colors">
                        Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>