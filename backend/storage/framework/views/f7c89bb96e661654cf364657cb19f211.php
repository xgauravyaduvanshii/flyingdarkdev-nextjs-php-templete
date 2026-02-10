<?php $__env->startSection('title', 'System Logs - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold gradient-text mb-2">System Logs</h1>
            <p class="text-gray-300">View application logs and system events</p>
        </div>
        <div class="flex space-x-4 mt-4 sm:mt-0">
            <button class="btn-glass">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh Logs
            </button>
            <button class="btn-glass">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download Logs
            </button>
        </div>
    </div>

    <!-- Log Filters -->
    <div class="glass-card p-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" placeholder="Search logs..." class="input-glass">
            </div>
            <select class="input-glass sm:w-auto">
                <option value="">All Levels</option>
                <option value="emergency">Emergency</option>
                <option value="alert">Alert</option>
                <option value="critical">Critical</option>
                <option value="error">Error</option>
                <option value="warning">Warning</option>
                <option value="notice">Notice</option>
                <option value="info">Info</option>
                <option value="debug">Debug</option>
            </select>
            <input type="date" class="input-glass sm:w-auto">
            <input type="date" class="input-glass sm:w-auto">
        </div>
    </div>

    <!-- Log Entries -->
    <div class="glass-card">
        <div class="p-6 border-b border-glass-border">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white">Recent Log Entries</h3>
                <span class="text-gray-400 text-sm">Showing latest 100 entries</span>
            </div>
        </div>
        
        <div class="max-h-96 overflow-y-auto">
            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if(!empty($log) && $log !== ''): ?>
                    <div class="border-b border-glass-border hover:bg-glass-dark transition-colors">
                        <div class="p-4">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <?php if(str_contains($log, 'ERROR')): ?>
                                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <?php elseif(str_contains($log, 'WARNING')): ?>
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                    <?php elseif(str_contains($log, 'INFO')): ?>
                                        <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                    <?php else: ?>
                                        <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-gray-400 text-xs">
                                            <?php echo e(date('Y-m-d H:i:s')); ?>

                                        </span>
                                        <span class="text-gray-400 text-xs">
                                            Entry #<?php echo e($index + 1); ?>

                                        </span>
                                    </div>
                                    <div class="text-gray-300 text-sm font-mono break-all">
                                        <?php echo e($log); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-400">No log entries found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Log Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1">0</h3>
            <p class="text-gray-400 text-sm">Errors</p>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1">0</h3>
            <p class="text-gray-400 text-sm">Warnings</p>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e(count(array_filter($logs, fn($log) => !empty($log) && str_contains($log, 'INFO')))); ?></h3>
            <p class="text-gray-400 text-sm">Info</p>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1"><?php echo e(count(array_filter($logs, fn($log) => !empty($log)))); ?></h3>
            <p class="text-gray-400 text-sm">Total Entries</p>
        </div>
    </div>

    <!-- System Information -->
    <div class="glass-card p-8">
        <h3 class="text-xl font-bold gradient-text mb-6">System Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p class="text-gray-400 text-sm mb-1">PHP Version</p>
                <p class="text-white font-medium"><?php echo e(PHP_VERSION); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Laravel Version</p>
                <p class="text-white font-medium"><?php echo e(app()->version()); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Environment</p>
                <p class="text-white font-medium"><?php echo e(config('app.env')); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Database</p>
                <p class="text-white font-medium">SQLite</p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Debug Mode</p>
                <p class="text-white font-medium"><?php echo e(config('app.debug') ? 'Enabled' : 'Disabled'); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Timezone</p>
                <p class="text-white font-medium"><?php echo e(config('app.timezone')); ?></p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/logs/index.blade.php ENDPATH**/ ?>