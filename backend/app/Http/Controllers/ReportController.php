<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the reports page.
     */
    public function index(): View
    {
        $userStats = [
            'total' => User::count(),
            'active' => User::active()->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'regular' => User::where('role', 'user')->count(),
        ];

        $monthlyGrowth = User::selectRaw('COUNT(*) as count, strftime("%Y-%m", created_at) as month')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        return view('reports.index', compact('userStats', 'monthlyGrowth'));
    }
}
