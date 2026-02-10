<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'admin_users' => User::where('role', 'admin')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recentUsers'));
    }
}
