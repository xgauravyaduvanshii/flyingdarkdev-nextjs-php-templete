<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FrontendContentController;
use App\Http\Controllers\Api\PublicAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/public/layout-data', [FrontendContentController::class, 'layoutData']);
Route::get('/public/page-data', [FrontendContentController::class, 'pageData']);
Route::get('/internal/oauth-settings', [FrontendContentController::class, 'oauthSettings']);
Route::post('/public/register', [PublicAuthController::class, 'register']);
