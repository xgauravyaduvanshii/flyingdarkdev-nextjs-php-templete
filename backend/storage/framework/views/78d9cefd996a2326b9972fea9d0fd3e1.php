<?php $__env->startSection('title', 'Login - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 opacity-70">
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-emerald-500/20 blur-3xl rounded-full"></div>
        <div class="absolute top-1/3 -right-24 w-96 h-96 bg-amber-500/20 blur-3xl rounded-full"></div>
        <div class="absolute bottom-0 left-1/3 w-72 h-72 bg-sky-500/10 blur-3xl rounded-full"></div>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen px-6 py-16">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="flex flex-col justify-center space-y-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-lg font-semibold gradient-text">Flyingdarkdev</span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    Command your system
                    <span class="gradient-text">with confidence</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-md">
                    Secure access to your admin dashboard, analytics, and operator tools.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-md">
                    <div class="glass-card p-4">
                        <p class="text-sm text-gray-400">Realtime monitoring</p>
                        <p class="text-white font-semibold">Live insights</p>
                    </div>
                    <div class="glass-card p-4">
                        <p class="text-sm text-gray-400">Team-ready</p>
                        <p class="text-white font-semibold">Role-based access</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full max-w-md glass-card p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold">Welcome back</h2>
                        <p class="text-gray-300">Sign in to continue</p>
                    </div>

                    <?php if($errors->any()): ?>
                        <div class="mb-4 p-3 rounded-lg border border-red-500/40 bg-red-500/10 text-red-300 text-sm">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <form class="space-y-5" action="<?php echo e(route('login')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   class="input-glass"
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="you@example.com">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   class="input-glass"
                                   placeholder="Your password">
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center text-sm text-gray-300">
                                <input id="remember" name="remember" type="checkbox"
                                       class="h-4 w-4 text-emerald-400 focus:ring-emerald-400 border-gray-300 rounded">
                                <span class="ml-2">Remember me</span>
                            </label>

                            <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-emerald-300 hover:text-amber-300 transition-colors">
                                Forgot your password?
                            </a>
                        </div>

                        <button type="submit"
                                class="btn-primary w-full">
                            Sign In
                        </button>

                        <p class="text-center text-sm text-gray-300">
                            Don't have an account?
                            <a href="<?php echo e(route('register')); ?>" class="text-emerald-300 hover:text-amber-300 transition-colors">Sign up</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/auth/login.blade.php ENDPATH**/ ?>