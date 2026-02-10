<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class LogController extends controller
{
    /**
     * Display the system logs page.
     */
    public function index(): View
    {
        $logFile = storage_path('logs/laravel.log');
        $logs = [];

        if (File::exists($logFile)) {
            $content = File::get($logFile);
            $lines = explode("\n", $content);
            $logs = array_slice(array_reverse($lines), 0, 100);
        }

        return view('logs.index', compact('logs'));
    }
}
