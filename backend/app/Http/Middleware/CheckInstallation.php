<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckInstallation
{
    public function handle(Request $request, Closure $next)
    {
        if (file_exists(storage_path('installed.lock'))) {
            return $next($request);
        }

        if ($request->is('setup*') || $request->is('api/setup*')) {
            return $next($request);
        }

        return redirect()->route('setup.welcome');
    }
}
