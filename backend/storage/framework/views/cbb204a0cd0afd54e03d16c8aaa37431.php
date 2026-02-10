<?php $__env->startSection('title', 'Reports - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold gradient-text mb-2">Reports</h1>
        <p class="text-gray-300">View analytics and system reports</p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e($userStats['total']); ?></h3>
            <p class="text-gray-400 text-sm">Total Users</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e($userStats['active']); ?></h3>
            <p class="text-gray-400 text-sm">Active Users</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e($userStats['inactive']); ?></h3>
            <p class="text-gray-400 text-sm">Inactive Users</p>
        </div>

        <div class="glass-card p-6 glass-card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e($userStats['admins']); ?></h3>
            <p class="text-gray-400 text-sm">Admin Users</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Growth Chart -->
        <div class="glass-card p-8">
            <h3 class="text-xl font-bold gradient-text mb-6">User Growth (Last 12 Months)</h3>
            <div class="h-64">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>

        <!-- User Distribution Chart -->
        <div class="glass-card p-8">
            <h3 class="text-xl font-bold gradient-text mb-6">User Distribution</h3>
            <div class="h-64">
                <canvas id="userDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Reports -->
    <div class="glass-card p-8">
        <h3 class="text-xl font-bold gradient-text mb-6">Monthly User Statistics</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-glass-border">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-300 font-semibold">Month</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-semibold">New Users</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-semibold">Growth</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $monthlyGrowth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-glass-border hover:bg-glass-dark transition-colors">
                            <td class="py-3 px-4 text-white"><?php echo e($data->month); ?></td>
                            <td class="py-3 px-4 text-white"><?php echo e($data->count); ?></td>
                            <td class="py-3 px-4">
                                <span class="text-green-400">+<?php echo e($data->count); ?></span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Growing
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="py-8 text-center">
                                <p class="text-gray-400">No data available.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Export Options -->
    <div class="glass-card p-8">
        <h3 class="text-xl font-bold gradient-text mb-6">Export Reports</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button class="btn-glass">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export as PDF
            </button>
            <button class="btn-glass">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v6m0 0V9a2 2 0 012-2h6a2 2 0 012 2v6m-3 2h.01"></path>
                </svg>
                Export as Excel
            </button>
            <button class="btn-glass">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Export as CSV
            </button>
        </div>
    </div>
</div>

<script>
    // User Growth Chart
    const growthCtx = document.getElementById('userGrowthChart').getContext('2d');
    const userGrowthChart = new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthlyGrowth->pluck('month')->reverse()->values(), 15, 512) ?>,
            datasets: [{
                label: 'New Users',
                data: <?php echo json_encode($monthlyGrowth->pluck('count')->reverse()->values(), 15, 512) ?>,
                borderColor: 'rgb(168, 85, 247)',
                backgroundColor: 'rgba(168, 85, 247, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#fff'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#9ca3af'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                },
                y: {
                    ticks: {
                        color: '#9ca3af'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                }
            }
        }
    });

    // User Distribution Chart
    const distCtx = document.getElementById('userDistributionChart').getContext('2d');
    const userDistributionChart = new Chart(distCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active Users', 'Inactive Users', 'Admin Users', 'Regular Users'],
            datasets: [{
                data: [
                    <?php echo e($userStats['active']); ?>,
                    <?php echo e($userStats['inactive']); ?>,
                    <?php echo e($userStats['admins']); ?>,
                    <?php echo e($userStats['regular']); ?>

                ],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(59, 130, 246, 0.8)'
                ],
                borderColor: [
                    'rgb(34, 197, 94)',
                    'rgb(239, 68, 68)',
                    'rgb(168, 85, 247)',
                    'rgb(59, 130, 246)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#fff',
                        padding: 20
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/reports/index.blade.php ENDPATH**/ ?>