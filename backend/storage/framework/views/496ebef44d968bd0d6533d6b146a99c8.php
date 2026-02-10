<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyingDarkDev - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap');

        :root {
            --ink: #0b1220;
            --slate: #0f172a;
            --mist: #e2e8f0;
            --teal: #2dd4bf;
            --amber: #f59e0b;
            --sky: #38bdf8;
        }

        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(45, 212, 191, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 85% 10%, rgba(245, 158, 11, 0.16) 0%, transparent 45%),
                linear-gradient(135deg, rgba(8, 15, 28, 0.96) 0%, rgba(15, 23, 42, 0.96) 100%);
            color: var(--mist);
        }

        .glass {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 25px 70px rgba(8, 15, 28, 0.4);
            backdrop-filter: blur(18px);
        }

        .headline {
            font-family: 'Space Grotesk', sans-serif;
        }

        .gradient-text {
            background: linear-gradient(90deg, var(--teal) 0%, var(--sky) 40%, var(--amber) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.6rem;
            border-radius: 0.9rem;
            font-weight: 600;
            color: #0b1220;
            background: linear-gradient(135deg, var(--teal) 0%, var(--amber) 100%);
            box-shadow: 0 15px 40px rgba(45, 212, 191, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 50px rgba(8, 15, 28, 0.45);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.6rem;
            border-radius: 0.9rem;
            font-weight: 600;
            color: var(--mist);
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(15, 23, 42, 0.45);
            transition: transform 0.2s ease, border-color 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-ghost:hover {
            transform: translateY(-2px);
            border-color: rgba(45, 212, 191, 0.7);
        }
    </style>
</head>
<body>
    <div class="min-h-screen">
        <header class="px-6 py-6">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-emerald-400 to-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <span class="headline text-xl font-semibold gradient-text">Flyingdarkdev</span>
                </div>
                <nav class="hidden md:flex items-center space-x-6 text-sm text-slate-300">
                    <a href="#features" class="hover:text-white transition">Features</a>
                    <a href="#workflow" class="hover:text-white transition">Workflow</a>
                    <a href="#security" class="hover:text-white transition">Security</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn-primary">Login</a>
                </nav>
                <a href="<?php echo e(route('login')); ?>" class="md:hidden btn-primary">Login</a>
            </div>
        </header>

        <section class="px-6 py-12">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="uppercase tracking-[0.3em] text-xs text-emerald-300">Admin operations suite</p>
                    <h1 class="headline text-4xl md:text-6xl font-bold mt-4">
                        The admin panel
                        <span class="gradient-text">built for clarity</span>
                    </h1>
                    <p class="text-lg text-slate-300 mt-6 max-w-xl">
                        Visualize system health, orchestrate users, and ship faster decisions with an interface that feels
                        like a control room.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 mt-8">
                        <a href="<?php echo e(route('login')); ?>" class="btn-primary">Launch Console</a>
                        <a href="#features" class="btn-ghost">See the toolkit</a>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-10 max-w-md">
                        <div class="glass rounded-xl p-4">
                            <p class="text-xs text-slate-400">Live usage</p>
                            <p class="headline text-2xl font-semibold text-white">2.4k</p>
                            <p class="text-xs text-emerald-300">Active sessions</p>
                        </div>
                        <div class="glass rounded-xl p-4">
                            <p class="text-xs text-slate-400">Deployments</p>
                            <p class="headline text-2xl font-semibold text-white">98%</p>
                            <p class="text-xs text-amber-300">Success rate</p>
                        </div>
                    </div>
                </div>
                <div class="glass rounded-3xl p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-sm text-slate-400">Live operations</p>
                            <p class="headline text-2xl font-semibold text-white">System Overview</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-200">Stable</span>
                    </div>
                    <div class="space-y-4">
                        <div class="glass rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">API throughput</p>
                                <p class="headline text-xl text-white">1,248 rpm</p>
                            </div>
                            <div class="text-emerald-300 text-sm">+12%</div>
                        </div>
                        <div class="glass rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Average latency</p>
                                <p class="headline text-xl text-white">214 ms</p>
                            </div>
                            <div class="text-amber-300 text-sm">-8%</div>
                        </div>
                        <div class="glass rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Incidents</p>
                                <p class="headline text-xl text-white">0</p>
                            </div>
                            <div class="text-emerald-300 text-sm">Clear</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="px-6 py-16">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="headline text-3xl md:text-4xl font-bold gradient-text">Everything you need to steer ops</h2>
                    <p class="text-slate-300 mt-4">A focused stack that blends analytics, team control, and audit-ready logs.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="glass rounded-2xl p-6">
                        <h3 class="headline text-xl font-semibold text-white mb-2">Insightful dashboard</h3>
                        <p class="text-slate-300">Track KPIs, user activity, and performance from a unified cockpit.</p>
                    </div>
                    <div class="glass rounded-2xl p-6">
                        <h3 class="headline text-xl font-semibold text-white mb-2">Role management</h3>
                        <p class="text-slate-300">Assign access levels, approve changes, and control permissions at scale.</p>
                    </div>
                    <div class="glass rounded-2xl p-6">
                        <h3 class="headline text-xl font-semibold text-white mb-2">Audit-grade logs</h3>
                        <p class="text-slate-300">Stay compliant with searchable system events and export-ready reports.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="workflow" class="px-6 py-16">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="glass rounded-3xl p-8">
                    <h3 class="headline text-2xl font-semibold text-white mb-6">Operational workflow</h3>
                    <ol class="space-y-4 text-slate-300">
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-200 flex items-center justify-center">01</span>
                            <div>
                                <p class="font-semibold text-white">Connect your data</p>
                                <p class="text-sm">Link analytics and monitoring to keep one source of truth.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-200 flex items-center justify-center">02</span>
                            <div>
                                <p class="font-semibold text-white">Review trends</p>
                                <p class="text-sm">Surface anomalies and drill into live metrics in seconds.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-full bg-sky-500/20 text-sky-200 flex items-center justify-center">03</span>
                            <div>
                                <p class="font-semibold text-white">Activate actions</p>
                                <p class="text-sm">Trigger reports, notify teams, and tune access instantly.</p>
                            </div>
                        </li>
                    </ol>
                </div>
                <div>
                    <h3 class="headline text-3xl font-bold text-white">Design that feels like a cockpit</h3>
                    <p class="text-slate-300 mt-4">
                        Every surface is tuned for clarity. From the sidebar to action buttons, the UI keeps teams
                        aligned and decisions fast.
                    </p>
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="glass rounded-2xl p-4">
                            <p class="text-xs text-slate-400">Latency</p>
                            <p class="headline text-xl text-white">0.3s</p>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-xs text-slate-400">Coverage</p>
                            <p class="headline text-xl text-white">99.2%</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="security" class="px-6 py-16">
            <div class="max-w-6xl mx-auto">
                <div class="glass rounded-3xl p-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                    <div>
                        <h3 class="headline text-3xl font-bold text-white">Security baked in</h3>
                        <p class="text-slate-300 mt-3 max-w-xl">
                            Session-based auth, rate limiting, and logging are built into the stack so your admin surface
                            stays protected from day one.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <span class="px-4 py-2 rounded-full text-sm bg-emerald-500/20 text-emerald-200">2FA ready</span>
                        <span class="px-4 py-2 rounded-full text-sm bg-sky-500/20 text-sky-200">Encrypted</span>
                        <span class="px-4 py-2 rounded-full text-sm bg-amber-500/20 text-amber-200">Audit trails</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-6 py-16">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="headline text-3xl md:text-4xl font-bold text-white">Ready to launch?</h2>
                <p class="text-slate-300 mt-4">Access the admin console and start configuring your environment.</p>
                <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="<?php echo e(route('login')); ?>" class="btn-primary">Sign in now</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-ghost">Create account</a>
                </div>
            </div>
        </section>

        <footer class="px-6 py-10">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-400">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-emerald-400 to-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <span class="gradient-text headline">Flyingdarkdev</span>
                </div>
                <span>© 2026 FlyingDarkDev. All rights reserved.</span>
            </div>
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/welcome.blade.php ENDPATH**/ ?>