<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GlobalSearchController;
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

// Google OAuth routes (Session-based untuk web traditional)
Route::get('/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/google/logout', [\App\Http\Controllers\Auth\GoogleController::class, 'logout'])->name('google.logout');

// Dashboard routes (protected)
Route::group(['middleware' => 'auth'], function () {
    // Main dashboard page
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Global search
    Route::get('/search', [GlobalSearchController::class, 'search'])->name('search.global');

    // Keep root redirecting to dashboard for convenience
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
});

// Include account-management routes before catch-all
require __DIR__.'/account-management/web.php';

// Include faq-bantuan routes before catch-all
require __DIR__.'/faq-bantuan/web.php';

// Include assets routes before catch-all
require __DIR__.'/asset/web.php';

require __DIR__.'/lokasi/web.php';

require __DIR__.'/vendor/web.php';

// API Documentation routes
Route::get('/api-docs', function () {
    return view('api-documentation');
})->name('api.docs');

Route::get('/swagger', function () {
    return view('l5-swagger::index');
})->name('api.swagger');

// Catch-all route for SPA routing (must be last)
Route::get('{any}', [DashboardController::class, 'spa'])->where('any', '.*');