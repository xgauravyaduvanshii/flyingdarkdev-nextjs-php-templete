<?php $__env->startSection('title', 'User Details - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold gradient-text mb-2">User Details</h1>
            <p class="text-gray-300">View user information and activity</p>
        </div>
        <div class="flex space-x-4 mt-4 sm:mt-0">
            <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn-primary">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit User
            </a>
            <a href="<?php echo e(route('users.index')); ?>" class="btn-glass">
                Back to Users
            </a>
        </div>
    </div>

    <!-- User Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="glass-card p-8 text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-accent-purple to-accent-blue rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-white font-bold text-3xl"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2"><?php echo e($user->name); ?></h2>
                <p class="text-gray-300 mb-6"><?php echo e($user->email); ?></p>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3 glass-card rounded-lg">
                        <span class="text-gray-300">Role</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>">
                            <?php echo e(ucfirst($user->role)); ?>

                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 glass-card rounded-lg">
                        <span class="text-gray-300">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                            <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Account Information -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Account Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Full Name</p>
                        <p class="text-white font-medium"><?php echo e($user->name); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Email Address</p>
                        <p class="text-white font-medium"><?php echo e($user->email); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">User ID</p>
                        <p class="text-white font-medium">#<?php echo e($user->id); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Account Status</p>
                        <p class="text-white font-medium"><?php echo e($user->is_active ? 'Active' : 'Inactive'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Account Timeline</h3>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-white font-medium">Account Created</p>
                            <p class="text-gray-400 text-sm"><?php echo e($user->created_at->format('M d, Y \a\t h:i A')); ?></p>
                        </div>
                    </div>
                    <?php if($user->updated_at != $user->created_at): ?>
                        <div class="flex items-start space-x-3">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mt-2"></div>
                            <div>
                                <p class="text-white font-medium">Last Updated</p>
                                <p class="text-gray-400 text-sm"><?php echo e($user->updated_at->format('M d, Y \a\t h:i A')); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-white font-medium">Email Verified</p>
                            <p class="text-gray-400 text-sm"><?php echo e($user->email_verified_at ? $user->email_verified_at->format('M d, Y \a\t h:i A') : 'Not verified'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Quick Actions</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <form action="<?php echo e(route('users.toggle-status', $user)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-glass w-full">
                            <?php echo e($user->is_active ? 'Deactivate User' : 'Activate User'); ?>

                        </button>
                    </form>
                    <form action="<?php echo e(route('users.destroy', $user)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-glass w-full text-red-400 hover:text-red-300">
                            Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/users/show.blade.php ENDPATH**/ ?>