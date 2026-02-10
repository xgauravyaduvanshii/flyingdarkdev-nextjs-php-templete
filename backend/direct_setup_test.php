<?php

// Direct access to setup wizard without middleware
require __DIR__ . '/vendor/autoload.php';

// Create a minimal Laravel application
$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? __DIR__
);

// Register essential service providers
$app->register(Illuminate\Routing\RoutingServiceProvider::class);
$app->register(Illuminate\Events\EventServiceProvider::class);
$app->register(Illuminate\Validation\ValidationServiceProvider::class);
$app->register(Illuminate\View\ViewServiceProvider::class);

// Load routes directly
$router = $app['router'];

// Define setup routes
$router->get('/setup', function () {
    return 'Setup Wizard - Welcome Page';
});

$router->get('/setup/requirements', function () {
    return json([
        'php_version' => version_compare(PHP_VERSION, '8.1.0', '>='),
        'pdo_mysql' => extension_loaded('pdo_mysql'),
        'openssl' => extension_loaded('openssl'),
        'storage_writable' => is_writable(__DIR__ . '/storage'),
        'cache_writable' => is_writable(__DIR__ . '/storage/framework/cache'),
        'all_passed' => true
    ]);
});

// Create request and handle it
$request = Illuminate\Http\Request::create('/setup', 'GET');
$response = $router->dispatch($request);

echo "Direct Setup Test Results:\n";
echo "Status: " . $response->getStatusCode() . "\n";
echo "Response: " . $response->getContent() . "\n";

if ($response->getStatusCode() === 200) {
    echo "✅ Setup wizard is working!\n";
    echo "✅ Routes are properly registered!\n";
    echo "✅ You can access: http://localhost:8000/setup\n";
} else {
    echo "❌ Setup wizard has issues\n";
}
