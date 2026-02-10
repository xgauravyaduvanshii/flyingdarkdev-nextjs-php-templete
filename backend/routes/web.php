<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Installation Routes (bypass middleware)
Route::prefix('setup')->name('setup.')->group(function () {
    Route::get('/', [App\Http\Controllers\SetupController::class, 'welcome'])->name('welcome');
    Route::get('/requirements', [App\Http\Controllers\SetupController::class, 'requirements']);
    Route::post('/application', [App\Http\Controllers\SetupController::class, 'application']);
    Route::post('/database', [App\Http\Controllers\SetupController::class, 'database']);
    Route::post('/admin', [App\Http\Controllers\SetupController::class, 'createAdmin']);
    Route::post('/finish', [App\Http\Controllers\SetupController::class, 'finish']);
});

// Protected Routes (require installation)
Route::middleware(['web', App\Http\Middleware\CheckInstallation::class])->group(function () {
    // Landing Page
    Route::get('/', function () {
        return view('welcome');
    });

    // Authentication Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
        Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
        Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
        Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');
        Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('/reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.update');
    });

    // Authenticated Routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
        
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        
        // User Management
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::post('/users/{user}/toggle-status', [App\Http\Controllers\UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        
        // Settings
        Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
        Route::put('/settings/password', [App\Http\Controllers\SettingsController::class, 'updatePassword'])->name('settings.password.update');

        // Frontend Settings
        Route::get('/frontend-settings', [App\Http\Controllers\FrontendSettingsController::class, 'index'])->name('frontend-settings.index');
        Route::put('/frontend-settings', [App\Http\Controllers\FrontendSettingsController::class, 'update'])->name('frontend-settings.update');
        
        // Reports
        Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        
        // System Logs
        Route::get('/logs', [App\Http\Controllers\LogController::class, 'index'])->name('logs.index');

        // Activity feed (notifications)
        Route::get('/notifications/feed', [App\Http\Controllers\ActivityLogController::class, 'feed'])
            ->name('notifications.feed');
    });
});
