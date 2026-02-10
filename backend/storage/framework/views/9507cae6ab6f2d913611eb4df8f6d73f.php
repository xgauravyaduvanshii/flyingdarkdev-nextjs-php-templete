<?php $__env->startSection('title', 'Dashboard - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold gradient-text">Operations Dashboard</h1>
            <p class="text-gray-300 mt-2">Welcome back, <?php echo e(auth()->user()->name); ?>. Here's the live pulse of your platform.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo e(route('users.create')); ?>" class="btn-primary">Invite User</a>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn-glass">View Reports</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Total users</p>
                    <p class="text-3xl font-semibold text-white"><?php echo e($stats['total_users']); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-emerald-300 mt-4">+12% this month</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Active users</p>
                    <p class="text-3xl font-semibold text-white"><?php echo e($stats['active_users']); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-500/20 flex items-center justify-center text-sky-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-sky-300 mt-4">Live engagement steady</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">New today</p>
                    <p class="text-3xl font-semibold text-white"><?php echo e($stats['new_users_today']); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 flex items-center justify-center text-amber-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-amber-300 mt-4">Highest since Friday</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Admins</p>
                    <p class="text-3xl font-semibold text-white"><?php echo e($stats['admin_users']); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-4">Coverage healthy</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="glass-card p-8 xl:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold gradient-text">User growth</h2>
                    <p class="text-sm text-gray-400">Last 6 months</p>
                </div>
                <span class="text-xs px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-200">Stable</span>
            </div>
            <div class="h-72">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>

        <div class="glass-card p-8">
            <h2 class="text-2xl font-bold gradient-text mb-6">Recent users</h2>
            <div class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                            </div>
                            <div>
                                <p class="text-white font-medium"><?php echo e($user->name); ?></p>
                                <p class="text-gray-400 text-sm"><?php echo e($user->email); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($user->is_active ? 'bg-emerald-500/20 text-emerald-200' : 'bg-red-500/20 text-red-200'); ?>">
                                <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                            <p class="text-gray-400 text-xs mt-1"><?php echo e($user->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-8">
                        <p class="text-gray-400">No users found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="glass-card p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold gradient-text">Quick actions</h2>
            <span class="text-xs text-gray-400">Fast admin moves</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="<?php echo e(route('users.create')); ?>" class="btn-primary text-center">Add user</a>
            <a href="<?php echo e(route('users.index')); ?>" class="btn-glass text-center">View users</a>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn-glass text-center">Generate report</a>
            <a href="<?php echo e(route('settings.index')); ?>" class="btn-glass text-center">Settings</a>
        </div>
    </div>
</div>

<script>
    // User Growth Chart
    const ctx = document.getElementById('userGrowthChart').getContext('2d');
    const userGrowthChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'New Users',
                data: [12, 19, 8, 14, 10, 18],
                borderColor: '#2dd4bf',
                backgroundColor: 'rgba(45, 212, 191, 0.15)',
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: '#0b1220',
                tension: 0.35,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#e2e8f0'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#94a3b8'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.15)'
                    }
                },
                y: {
                    ticks: {
                        color: '#94a3b8'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.15)'
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/dashboard/index.blade.php ENDPATH**/ ?>