<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/check-token', [AuthController::class, 'checkToken'])->name('check.token');

// Dashboard route (protected)
Route::group(['middleware' => 'auth'], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});

// Debug route (remove after testing)
Route::get('/debug-auth', function () {
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => Auth::user(),
        'guard' => config('auth.defaults.guard'),
    ]);
})->middleware('web');

// Include account-management routes before catch-all
require __DIR__.'/account-management/web.php';

// Include faq-bantuan routes before catch-all
require __DIR__.'/faq-bantuan/web.php';

// API Documentation routes
Route::get('/api-docs', function () {
    return view('api-documentation');
})->name('api.docs');

Route::get('/swagger', function () {
    return view('l5-swagger::index');
})->name('api.swagger');

// Catch-all route for SPA routing (must be last)
Route::get('{any}', [DashboardController::class, 'spa'])->where('any', '.*');