<?php

// Simple test to check if setup routes are working
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create(
    '/setup', 
    'GET', 
    [], 
    [], 
    [], 
    $_SERVER
);

$response = $kernel->handle($request);

echo "Setup Routes Test:\n";
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . $response->getContent() . "\n";

if ($response->getStatusCode() === 302) {
    echo "Redirect to: " . $response->headers->get('Location') . "\n";
} else {
    echo "Setup wizard should be accessible at http://localhost:8000/setup\n";
}
