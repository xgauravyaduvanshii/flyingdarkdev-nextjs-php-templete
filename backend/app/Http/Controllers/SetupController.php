<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use App\Models\User;

class SetupController extends Controller
{
    public function welcome()
    {
        return view('setup.welcome');
    }

    public function requirements()
    {
        $requirements = [
            'php_version' => version_compare(PHP_VERSION, '8.1.0', '>='),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'pdo_sqlite' => extension_loaded('pdo_sqlite'),
            'openssl' => extension_loaded('openssl'),
            'storage_writable' => is_writable(storage_path()),
            'cache_writable' => is_writable(storage_path('framework/cache')),
            'config_writable' => is_writable(config_path()),
        ];

        // Determine if database requirements are met
        $dbRequirementsMet = $requirements['pdo_mysql'] || $requirements['pdo_sqlite'];
        $allPassed = collect($requirements)->every(fn($req) => $req) && $dbRequirementsMet;

        return response()->json([
            'requirements' => $requirements,
            'all_passed' => $allPassed
        ]);
    }

    public function application(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
            'timezone' => 'required|string',
            'mail_from_name' => 'required|string|max:255',
            'mail_from_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $this->updateEnv([
            'APP_NAME' => $request->app_name,
            'APP_URL' => $request->app_url,
            'APP_TIMEZONE' => $request->timezone,
            'MAIL_FROM_NAME' => $request->mail_from_name,
            'MAIL_FROM_ADDRESS' => $request->mail_from_email,
        ]);

        return response()->json(['success' => true]);
    }

    public function database(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'db_type' => 'required|in:sqlite,mysql',
                'sqlite_path' => 'required_if:db_type,sqlite|string',
                'db_host' => 'required_if:db_type,mysql|string',
                'db_port' => 'required_if:db_type,mysql|integer',
                'db_name' => 'required_if:db_type,mysql|string',
                'db_user' => 'required_if:db_type,mysql|string',
                'db_password' => 'required_if:db_type,mysql|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $fullPath = null;

            // Update .env based on database type
            if ($request->db_type === 'sqlite') {
                // Prepare sqlite database file path. If a relative path is provided,
                // place the database inside the project's `database` directory.
                $sqlitePath = $request->input('sqlite_path', 'database/database.sqlite');
                if (!str_starts_with($sqlitePath, DIRECTORY_SEPARATOR) && !preg_match('#^[A-Za-z]:\\\\#', $sqlitePath)) {
                    $fullPath = database_path(basename($sqlitePath));
                } else {
                    $fullPath = $sqlitePath;
                }

                // Ensure directory exists
                $dir = dirname($fullPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                // Create the sqlite file if it doesn't exist
                if (!file_exists($fullPath)) {
                    touch($fullPath);
                }

                // Persist env and ensure Laravel uses the full path for the connection
                // Use forward slashes in path (works on Windows in PHP)
                $dbPath = str_replace('\\', '/', $fullPath);
                // Quote the path if it contains spaces
                if (strpos($dbPath, ' ') !== false) {
                    $dbPath = '"' . $dbPath . '"';
                }
                
                $this->updateEnv([
                    'DB_CONNECTION' => 'sqlite',
                    'DB_DATABASE' => $dbPath,
                ]);

                Config::set('database.connections.sqlite.database', $fullPath);
            } else {
                $this->updateEnv([
                    'DB_CONNECTION' => 'mysql',
                    'DB_HOST' => $request->db_host,
                    'DB_PORT' => $request->db_port,
                    'DB_DATABASE' => $request->db_name,
                    'DB_USERNAME' => $request->db_user,
                    'DB_PASSWORD' => $request->db_password,
                ]);
            }

            // Test database connection
            try {
                if ($request->db_type === 'sqlite') {
                    // Test SQLite connection (use the path that was just set in env)
                    DB::purge('sqlite');
                    Config::set('database.connections.sqlite.database', $fullPath);
                    DB::reconnect('sqlite');
                    $connection = DB::connection('sqlite');
                    $connection->getPdo();
                } else {
                    // Test MySQL connection
                    $config = [
                        'driver' => 'mysql',
                        'host' => $request->db_host,
                        'port' => $request->db_port,
                        'database' => $request->db_name,
                        'username' => $request->db_user,
                        'password' => $request->db_password,
                    ];
                    Config::set('database.connections.setup', $config);
                    DB::purge('setup');
                    DB::reconnect('setup');
                    $connection = DB::connection('setup');
                    $connection->getPdo();
                }
            } catch (\Throwable $e) {
                return response()->json(['error' => 'Database connection failed: ' . $e->getMessage()], 422);
            }

            // Run migrations
            try {
                // Reload environment from .env file to pick up changes
                $dotenv = \Dotenv\Dotenv::createImmutable(base_path());
                $dotenv->load();
                
                // Set up the default database connection
                if ($request->db_type === 'sqlite') {
                    Config::set('database.default', 'sqlite');
                    Config::set('database.connections.sqlite.database', $fullPath);
                } else {
                    Config::set('database.default', 'mysql');
                    Config::set('database.connections.mysql.host', $request->db_host);
                    Config::set('database.connections.mysql.port', $request->db_port);
                    Config::set('database.connections.mysql.database', $request->db_name);
                    Config::set('database.connections.mysql.username', $request->db_user);
                    Config::set('database.connections.mysql.password', $request->db_password);
                }
                
                // Clear all database connections to force reconnect
                DB::purge();
                
                // Run migrations
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {
                return response()->json(['error' => 'Migration failed: ' . $e->getMessage()], 422);
            }

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Database setup failed: ' . $e->getMessage()], 500);
        }
    }

    public function createAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function finish()
    {
        file_put_contents(storage_path('installed.lock'), 'Installed at ' . now());
        return response()->json(['success' => true]);
    }

    private function updateEnv(array $data)
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            // Escape any special regex characters in the key
            $escapedKey = preg_quote($key, '/');
            
            // Check if key exists
            if (preg_match("/^{$escapedKey}=/m", $envContent)) {
                // Replace existing value (handle cases where value has spaces/special chars)
                $envContent = preg_replace(
                    "/^{$escapedKey}=.*/m",
                    "{$key}={$value}",
                    $envContent
                );
            } else {
                // Add new line if key doesn't exist
                $envContent .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envFile, $envContent);
    }
}
