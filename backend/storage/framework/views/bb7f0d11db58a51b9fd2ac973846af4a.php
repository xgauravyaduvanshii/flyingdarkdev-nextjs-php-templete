<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'FlyingDarkDev Admin'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            ink: '#0b1220',
                            mist: '#101828',
                            teal: '#14b8a6',
                            mint: '#2dd4bf',
                            amber: '#f59e0b',
                            sand: '#f5f1e8',
                        }
                    }
                },
            },
            plugins: [],
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap');

        * {
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background-color: #0b1220;
            background-image:
                radial-gradient(circle at 10% 10%, rgba(20, 184, 166, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 90% 20%, rgba(245, 158, 11, 0.18) 0%, transparent 45%),
                linear-gradient(135deg, rgba(17, 24, 39, 0.95) 0%, rgba(8, 15, 28, 0.95) 100%);
        }

        .dotted-bg {
            background-image:
                radial-gradient(circle, rgba(148, 163, 184, 0.15) 1px, transparent 1px);
            background-size: 30px 30px;
            background-position: 0 0, 15px 15px;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(8, 15, 28, 0.45);
        }

        .glass-card-hover {
            transition: all 0.3s ease;
        }

        .glass-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 70px rgba(8, 15, 28, 0.55);
        }

        .gradient-text {
            font-family: 'Space Grotesk', sans-serif;
            background: linear-gradient(90deg, #2dd4bf 0%, #38bdf8 35%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.5rem;
            border-radius: 0.9rem;
            font-weight: 600;
            color: #0b1220;
            background: linear-gradient(135deg, #2dd4bf 0%, #f59e0b 100%);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 12px 30px rgba(45, 212, 191, 0.25);
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.5rem;
            border-radius: 0.9rem;
            font-weight: 600;
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148, 163, 184, 0.25);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-primary:hover,
        .btn-glass:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(8, 15, 28, 0.35);
        }

        .input-glass {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 0.85rem;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(2, 6, 23, 0.6);
            color: #e2e8f0;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-glass:focus {
            border-color: rgba(45, 212, 191, 0.9);
            box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.2);
        }

        .navbar-glass {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(9, 14, 26, 0.85);
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
            backdrop-filter: blur(18px);
        }

        .sidebar-glass {
            position: fixed;
            left: 0;
            top: 0;
            height: 100%;
            background: rgba(9, 14, 26, 0.85);
            border-right: 1px solid rgba(148, 163, 184, 0.12);
            backdrop-filter: blur(18px);
        }

        .hero-gradient {
            background: linear-gradient(130deg, rgba(20, 184, 166, 0.12) 0%, rgba(56, 189, 248, 0.08) 40%, rgba(245, 158, 11, 0.15) 100%);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-closed {
            transform: translateX(-100%);
        }

        @media (min-width: 768px) {
            .sidebar-closed {
                transform: translateX(-16rem);
            }
        }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen dotted-bg">
    <?php if(auth()->guard()->check()): ?>
        <!-- Top Navigation -->
        <nav class="navbar-glass">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebarToggle" class="text-gray-300 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </div>
                            <span class="text-lg font-semibold gradient-text">Flyingdarkdev</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button id="notificationsToggle" class="text-gray-300 hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                            </button>
                            <span id="notificationsBadge" class="absolute -top-1 -right-1 min-w-[0.75rem] h-3 px-1 text-[10px] leading-3 bg-red-500 rounded-full text-white text-center hidden"></span>

                            <div id="notificationsMenu" class="hidden absolute right-0 mt-2 w-96 glass-card rounded-xl shadow-lg overflow-hidden">
                                <div class="flex items-center justify-between px-4 py-3 border-b border-white/10">
                                    <span class="text-sm font-semibold text-white">Activity</span>
                                    <button id="notificationsMarkAll" class="text-xs text-gray-300 hover:text-white">Mark all read</button>
                                </div>
                                <div id="notificationsList" class="max-h-96 overflow-y-auto">
                                    <div class="px-4 py-3 text-sm text-gray-300">No activity yet.</div>
                                </div>
                                <div class="px-4 py-2 text-xs text-gray-400 border-t border-white/10">
                                    Auto-refreshing every 5 seconds
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <button id="profileDropdown" class="flex items-center space-x-2 text-gray-300 hover:text-white transition-colors">
                                <div class="w-8 h-8 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
                                </div>
                                <span class="hidden md:block"><?php echo e(auth()->user()->name); ?></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 glass-card rounded-xl shadow-lg">
                                <a href="<?php echo e(route('settings.index')); ?>" class="block px-4 py-2 text-gray-300 hover:text-white hover:bg-glass-dark transition-colors">
                                    Settings
                                </a>
                                <form action="<?php echo e(route('logout')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-300 hover:text-white hover:bg-glass-dark transition-colors">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-glass w-64 sidebar-transition">
            <div class="p-6 pt-20">
                <nav class="space-y-2">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('dashboard') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="<?php echo e(route('users.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('users.*') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>Users</span>
                    </a>
                    
                    <a href="<?php echo e(route('reports.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('reports.*') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v6m0 0V9a2 2 0 012-2h6a2 2 0 012 2v6m-3 2h.01"></path>
                        </svg>
                        <span>Reports</span>
                    </a>
                    
                    <a href="<?php echo e(route('logs.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('logs.*') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>System Logs</span>
                    </a>
                    
                    <a href="<?php echo e(route('settings.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('settings.*') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Settings</span>
                    </a>

                    <a href="<?php echo e(route('frontend-settings.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:text-white hover:bg-glass-dark rounded-lg transition-colors <?php echo e(request()->routeIs('frontend-settings.*') ? 'bg-glass-dark text-white' : ''); ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <span>Frontend</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-0 md:ml-64 pt-20 transition-all duration-300" id="mainContent">
            <div class="p-6">
                <?php if(session('success')): ?>
                    <div class="mb-4 p-4 glass-card border border-green-500 rounded-lg text-green-400">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="mb-4 p-4 glass-card border border-red-500 rounded-lg text-red-400">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="mb-4 p-4 glass-card border border-red-500 rounded-lg text-red-400">
                        <ul class="list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    <?php else: ?>
        <?php echo $__env->yieldContent('content'); ?>
    <?php endif; ?>

    <script>
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('sidebar-closed');
                if (sidebar.classList.contains('sidebar-closed')) {
                    mainContent.classList.remove('md:ml-64');
                    mainContent.classList.add('md:ml-0');
                } else {
                    mainContent.classList.remove('md:ml-0');
                    mainContent.classList.add('md:ml-64');
                }
            });
        }

        // Profile dropdown
        const profileDropdown = document.getElementById('profileDropdown');
        const profileMenu = document.getElementById('profileMenu');
        
        if (profileDropdown && profileMenu) {
            profileDropdown.addEventListener('click', () => {
                profileMenu.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!profileDropdown.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });
        }

        // Notifications polling
        const notificationsToggle = document.getElementById('notificationsToggle');
        const notificationsMenu = document.getElementById('notificationsMenu');
        const notificationsList = document.getElementById('notificationsList');
        const notificationsBadge = document.getElementById('notificationsBadge');
        const notificationsMarkAll = document.getElementById('notificationsMarkAll');

        const getLastSeenId = () => {
            const val = localStorage.getItem('notifications_last_seen');
            return val ? parseInt(val, 10) : 0;
        };

        const setLastSeenId = (id) => {
            localStorage.setItem('notifications_last_seen', String(id));
        };

        const renderNotifications = (logs) => {
            if (!notificationsList) return;
            if (!logs.length) {
                notificationsList.innerHTML = '<div class="px-4 py-3 text-sm text-gray-300">No activity yet.</div>';
                return;
            }

            notificationsList.innerHTML = logs.map((log) => {
                const time = log.created_at ? new Date(log.created_at).toLocaleString() : '';
                return `
                    <div class="px-4 py-3 border-b border-white/5" data-id="${log.id}">
                        <div class="text-sm text-white">${log.message}</div>
                        <div class="text-xs text-gray-400 mt-1">${time} · ${log.type}</div>
                    </div>
                `;
            }).join('');
        };

        const updateBadge = (logs) => {
            if (!notificationsBadge) return;
            const lastSeen = getLastSeenId();
            const unread = logs.filter((log) => log.id > lastSeen).length;
            if (unread > 0) {
                notificationsBadge.textContent = unread > 9 ? '9+' : String(unread);
                notificationsBadge.classList.remove('hidden');
            } else {
                notificationsBadge.classList.add('hidden');
            }
        };

        const fetchNotifications = async () => {
            try {
                const res = await fetch('/notifications/feed');
                if (!res.ok) return;
                const data = await res.json();
                const logs = data.logs || [];
                renderNotifications(logs);
                updateBadge(logs);
            } catch (e) {
                // ignore
            }
        };

        if (notificationsToggle && notificationsMenu) {
            notificationsToggle.addEventListener('click', () => {
                notificationsMenu.classList.toggle('hidden');
                if (!notificationsMenu.classList.contains('hidden')) {
                    fetchNotifications();
                }
            });

            document.addEventListener('click', (e) => {
                if (!notificationsToggle.contains(e.target) && !notificationsMenu.contains(e.target)) {
                    notificationsMenu.classList.add('hidden');
                }
            });
        }

        if (notificationsMarkAll) {
            notificationsMarkAll.addEventListener('click', () => {
                const items = notificationsList?.querySelectorAll('[data-id]') || [];
                let maxId = 0;
                items.forEach((item) => {
                    const id = parseInt(item.getAttribute('data-id'), 10);
                    if (id > maxId) maxId = id;
                });
                if (maxId) {
                    setLastSeenId(maxId);
                }
                fetchNotifications();
            });
        }

        if (notificationsToggle && notificationsMenu) {
            fetchNotifications();
            setInterval(fetchNotifications, 5000);
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/layouts/app.blade.php ENDPATH**/ ?>