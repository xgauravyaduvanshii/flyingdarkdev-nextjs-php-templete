<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Setup Wizard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': {
                            '500': '#3b82f6',
                            '600': '#2563eb',
                            '700': '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-4xl w-full">
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-white mb-4">Application Setup Wizard</h1>
                <p class="text-gray-400 text-lg">Let's get your application configured and ready to use</p>
            </div>

            <!-- Setup Steps -->
            <div class="bg-gray-800 rounded-2xl p-8">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
                    <div class="text-center">
                        <div id="step1" class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">System Requirements</h3>
                        <p class="text-gray-400 text-sm">Check server compatibility</p>
                    </div>
                    <div class="text-center">
                        <div id="step2" class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">2</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Application Setup</h3>
                        <p class="text-gray-400 text-sm">Configure basic settings</p>
                    </div>
                    <div class="text-center">
                        <div id="step3" class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Database Setup</h3>
                        <p class="text-gray-400 text-sm">Connect and migrate database</p>
                    </div>
                    <div class="text-center">
                        <div id="step4" class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Admin Account</h3>
                        <p class="text-gray-400 text-sm">Create administrator user</p>
                    </div>
                    <div class="text-center">
                        <div id="step5" class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">5</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Installation Complete</h3>
                        <p class="text-gray-400 text-sm">Ready to start using</p>
                    </div>
                </div>

                <!-- Content Area -->
                <div id="setupContent">
                    <!-- Step 1: Requirements -->
                    <div id="requirementsStep" class="space-y-6">
                        <h2 class="text-2xl font-bold text-white mb-6">System Requirements Check</h2>
                        <div id="requirementsList" class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">PHP Version >= 8.1</span>
                                <span id="phpVersion" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">Database Support</span>
                                <span id="dbSupport" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">PDO MySQL Extension</span>
                                <span id="pdoMysql" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">PDO SQLite Extension</span>
                                <span id="pdoSqlite" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">OpenSSL Extension</span>
                                <span id="openssl" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">Storage Writable</span>
                                <span id="storageWritable" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">Cache Writable</span>
                                <span id="cacheWritable" class="text-yellow-400">Checking...</span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                                <span class="text-white">Config Writable</span>
                                <span id="configWritable" class="text-yellow-400">Checking...</span>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button id="checkRequirements" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                Check Requirements
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Application Setup -->
                    <div id="applicationStep" class="space-y-6 hidden">
                        <h2 class="text-2xl font-bold text-white mb-6">Application Configuration</h2>
                        <form id="applicationForm" class="space-y-4">
                            <div>
                                <label class="block text-white font-medium mb-2">Application Name</label>
                                <input type="text" name="app_name" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="My Application">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Application URL</label>
                                <input type="url" name="app_url" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="http://localhost">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Timezone</label>
                                <select name="timezone" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    <option value="UTC">UTC</option>
                                    <option value="America/New_York">America/New_York</option>
                                    <option value="Europe/London">Europe/London</option>
                                    <option value="Asia/Tokyo">Asia/Tokyo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Mail From Name</label>
                                <input type="text" name="mail_from_name" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Application Name">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Mail From Email</label>
                                <input type="email" name="mail_from_email" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="noreply@example.com">
                            </div>
                            <div class="flex justify-between">
                                <button type="button" onclick="showStep(1)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Back
                                </button>
                                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Continue
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 3: Database Setup -->
                    <div id="databaseStep" class="space-y-6 hidden">
                        <h2 class="text-2xl font-bold text-white mb-6">Database Configuration</h2>
                        <form id="databaseForm" class="space-y-4">
                            <div class="mb-4">
                                <label class="block text-white font-medium mb-2">Database Type</label>
                                <select name="db_type" id="dbType" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" onchange="toggleDatabaseFields()">
                                    <option value="sqlite">SQLite (Recommended)</option>
                                    <option value="mysql">MySQL</option>
                                </select>
                            </div>
                            <!-- SQLite Fields -->
                            <div id="sqliteFields" class="space-y-4">
                                <input type="hidden" id="sqlitePathHidden" name="sqlite_path" value="database/database.sqlite">
                                <div class="visible-db-path">
                                    <label class="block text-white font-medium mb-2">Database Path</label>
                                    <input type="text" id="sqlitePathVisible" name="sqlite_path_visible" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="database/database.sqlite">
                                </div>
                            </div>
                            <!-- MySQL Fields -->
                            <div id="mysqlFields" class="space-y-4 hidden">
                                <div>
                                    <label class="block text-white font-medium mb-2">Database Host</label>
                                    <input type="text" name="db_host" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="localhost">
                                </div>
                                <div>
                                    <label class="block text-white font-medium mb-2">Database Port</label>
                                    <input type="number" name="db_port" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="3306">
                                </div>
                                <div>
                                    <label class="block text-white font-medium mb-2">Database Name</label>
                                    <input type="text" name="db_name" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="myapp">
                                </div>
                                <div>
                                    <label class="block text-white font-medium mb-2">Database Username</label>
                                    <input type="text" name="db_user" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="root">
                                </div>
                                <div>
                                    <label class="block text-white font-medium mb-2">Database Password</label>
                                    <input type="password" name="db_password" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="">
                                </div>
                            </div>
                            <div class="flex justify-between">
                                <button type="button" onclick="showStep(2)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Back
                                </button>
                                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Test & Continue
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 4: Admin Account -->
                    <div id="adminStep" class="space-y-6 hidden">
                        <h2 class="text-2xl font-bold text-white mb-6">Create Administrator Account</h2>
                        <form id="adminForm" class="space-y-4">
                            <div>
                                <label class="block text-white font-medium mb-2">Full Name</label>
                                <input type="text" name="name" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Admin User">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Email Address</label>
                                <input type="email" name="email" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="admin@example.com">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Password</label>
                                <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="•••••••••">
                            </div>
                            <div>
                                <label class="block text-white font-medium mb-2">Confirm Password</label>
                                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="•••••••••">
                            </div>
                            <div class="flex justify-between">
                                <button type="button" onclick="showStep(3)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Back
                                </button>
                                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                                    Create Admin
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 5: Complete -->
                    <div id="completeStep" class="space-y-6 hidden">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-4">Installation Complete!</h2>
                            <p class="text-gray-400 text-lg mb-8">Your application has been successfully configured and is ready to use.</p>
                            <button onclick="finishInstallation()" class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-colors">
                                Go to Login
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Error Messages -->
                <div id="errorMessages" class="hidden mt-4 p-4 bg-red-900 border border-red-700 rounded-lg">
                    <div id="errorContent" class="text-red-300"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;

        function showStep(step) {
            // Hide all steps
            document.getElementById('requirementsStep').classList.add('hidden');
            document.getElementById('applicationStep').classList.add('hidden');
            document.getElementById('databaseStep').classList.add('hidden');
            document.getElementById('adminStep').classList.add('hidden');
            document.getElementById('completeStep').classList.add('hidden');

            // Reset step indicators
            for (let i = 1; i <= 5; i++) {
                document.getElementById('step' + i).classList.remove('bg-green-500');
                document.getElementById('step' + i).classList.add('bg-gray-600');
            }

            // Show current step
            currentStep = step;
            const stepMap = {
                1: 'requirementsStep',
                2: 'applicationStep',
                3: 'databaseStep',
                4: 'adminStep',
                5: 'completeStep'
            };

            document.getElementById(stepMap[step]).classList.remove('hidden');
            document.getElementById('step' + step).classList.remove('bg-gray-600');
            document.getElementById('step' + step).classList.add('bg-green-500');

            // Hide errors
            document.getElementById('errorMessages').classList.add('hidden');
        }

        function showError(message) {
            document.getElementById('errorContent').textContent = message;
            document.getElementById('errorMessages').classList.remove('hidden');
        }

        function hideError() {
            document.getElementById('errorMessages').classList.add('hidden');
        }

        // Check requirements
        document.getElementById('checkRequirements').addEventListener('click', async function() {
            try {
                const response = await fetch('/setup/requirements');
                const data = await response.json();

                // Update UI with results
                document.getElementById('phpVersion').textContent = data.requirements.php_version ? '✓ Pass' : '✗ Fail';
                document.getElementById('phpVersion').className = data.requirements.php_version ? 'text-green-400' : 'text-red-400';

                document.getElementById('pdoMysql').textContent = data.requirements.pdo_mysql ? '✓ Pass' : '✗ Fail';
                document.getElementById('pdoMysql').className = data.requirements.pdo_mysql ? 'text-green-400' : 'text-red-400';

                document.getElementById('pdoSqlite').textContent = data.requirements.pdo_sqlite ? '✓ Pass' : '✗ Fail';
                document.getElementById('pdoSqlite').className = data.requirements.pdo_sqlite ? 'text-green-400' : 'text-red-400';

                document.getElementById('openssl').textContent = data.requirements.openssl ? '✓ Pass' : '✗ Fail';
                document.getElementById('openssl').className = data.requirements.openssl ? 'text-green-400' : 'text-red-400';

                document.getElementById('storageWritable').textContent = data.requirements.storage_writable ? '✓ Pass' : '✗ Fail';
                document.getElementById('storageWritable').className = data.requirements.storage_writable ? 'text-green-400' : 'text-red-400';

                document.getElementById('cacheWritable').textContent = data.requirements.cache_writable ? '✓ Pass' : '✗ Fail';
                document.getElementById('cacheWritable').className = data.requirements.cache_writable ? 'text-green-400' : 'text-red-400';

                document.getElementById('configWritable').textContent = data.requirements.config_writable ? '✓ Pass' : '✗ Fail';
                document.getElementById('configWritable').className = data.requirements.config_writable ? 'text-green-400' : 'text-red-400';

                // Show database support status
                const dbSupportText = data.requirements.pdo_mysql || data.requirements.pdo_sqlite ? '✓ Pass' : '✗ Fail';
                document.getElementById('dbSupport').textContent = dbSupportText;
                document.getElementById('dbSupport').className = data.requirements.pdo_mysql || data.requirements.pdo_sqlite ? 'text-green-400' : 'text-red-400';

                if (data.all_passed) {
                    setTimeout(() => showStep(2), 1500);
                } else {
                    showError('Please fix all failed requirements before continuing.');
                }
            } catch (error) {
                showError('Failed to check requirements: ' + error.message);
            }
        });

        // Application form submission
        document.getElementById('applicationForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            hideError();

            const formData = new FormData(this);
            
            try {
                const response = await fetch('/setup/application', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showStep(3);
                } else {
                    showError(data.errors ? Object.values(data.errors).join(', ') : 'Application setup failed.');
                }
            } catch (error) {
                showError('Application setup failed: ' + error.message);
            }
        });

        // Database form submission
        document.getElementById('databaseForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            hideError();

            const formData = new FormData(this);
            
            try {
                const response = await fetch('/setup/database', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showStep(4);
                } else {
                    showError(data.error || 'Database setup failed.');
                }
            } catch (error) {
                showError('Database setup failed: ' + error.message);
            }
        });

        // Admin form submission
        document.getElementById('adminForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            hideError();

            const formData = new FormData(this);
            
            try {
                const response = await fetch('/setup/admin', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showStep(5);
                } else {
                    showError(data.errors ? Object.values(data.errors).join(', ') : 'Admin creation failed.');
                }
            } catch (error) {
                showError('Admin creation failed: ' + error.message);
            }
        });

        // Finish installation
        async function finishInstallation() {
            try {
                const response = await fetch('/setup/finish', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = '/login';
                } else {
                    showError('Failed to complete installation.');
                }
            } catch (error) {
                showError('Failed to complete installation: ' + error.message);
            }
        }

        function toggleDatabaseFields() {
            const dbType = document.getElementById('dbType').value;
            const sqliteFields = document.getElementById('sqliteFields');
            const mysqlFields = document.getElementById('mysqlFields');
            const sqliteHidden = document.getElementById('sqlitePathHidden');
            const sqliteVisibleWrapper = document.querySelector('#sqliteFields .visible-db-path');
            const defaultPath = 'database/database.sqlite';

            const mysqlControls = mysqlFields ? mysqlFields.querySelectorAll('input, select, textarea') : [];

            if (dbType === 'sqlite') {
                // Do not ask the user for the path; use the default sqlite file inside /database
                sqliteHidden.value = defaultPath;
                // hide the visible path input to avoid confusion
                if (sqliteVisibleWrapper) sqliteVisibleWrapper.classList.add('hidden');
                if (mysqlFields) mysqlFields.classList.add('hidden');

                // Disable MySQL controls so they don't submit
                mysqlControls.forEach((el) => { el.disabled = true; el.value = ''; });
            } else {
                // show manual mysql fields and the visible sqlite input if needed
                if (sqliteVisibleWrapper) sqliteVisibleWrapper.classList.remove('hidden');
                sqliteHidden.value = '';
                if (mysqlFields) mysqlFields.classList.remove('hidden');

                // Enable MySQL controls
                mysqlControls.forEach((el) => { el.disabled = false; });
            }
        }

        // Auto-check requirements on load
        window.addEventListener('load', function() {
            // Set initial state for database fields
            toggleDatabaseFields();
            setTimeout(() => {
                document.getElementById('checkRequirements').click();
            }, 1000);
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/setup/welcome.blade.php ENDPATH**/ ?>