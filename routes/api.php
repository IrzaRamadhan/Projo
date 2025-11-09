<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
// Forgot password / OTP (public)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);

// Role routes (public - read only)
Route::group(['prefix' => 'roles'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\RoleController@index');
    Route::get('/{role}', 'App\Http\Controllers\Api\Admin\RoleController@show');
});

// Vendor routes: moved to protected section below (CRUD requires auth)

// Unit Kerja routes (public - read only)
Route::group(['prefix' => 'unit-kerja'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\UnitKerjaController@index');
    // use {id} for consistency with other show endpoints and controller implementation
    Route::get('/{id}', 'App\Http\Controllers\Api\Admin\UnitKerjaController@show');
});

// Sub Kategori routes (public - read only)
Route::group(['prefix' => 'sub-kategori'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\SubKategoriController@index');
    Route::get('/by-kategori/{kategori}', 'App\Http\Controllers\Api\Admin\SubKategoriController@getByKategori');
    Route::get('/{subKategori}', 'App\Http\Controllers\Api\Admin\SubKategoriController@show');
});

// Lokasi routes: moved to protected section below (CRUD requires auth)

// Dinas routes (public - read only)
Route::group(['prefix' => 'dinas'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\DinasController@index');
    Route::get('/{dina}', 'App\Http\Controllers\Api\Admin\DinasController@show');
});

// Protected routes
// Notification Routes (Session-based for web access)
Route::group(['prefix' => 'notifications', 'middleware' => ['web', 'auth']], function () {
    Route::get('/', 'App\Http\Controllers\NotificationController@getNotifications');
    Route::post('/{id}/read', 'App\Http\Controllers\NotificationController@markAsRead');
    Route::post('/mark-all-read', 'App\Http\Controllers\NotificationController@markAllAsRead');
});

// Notification Routes (Session-based for web access)
Route::group(['prefix' => 'notifications', 'middleware' => ['web', 'auth']], function () {
    Route::get('/', 'App\Http\Controllers\NotificationController@getNotifications');
    Route::post('/{id}/read', 'App\Http\Controllers\NotificationController@markAsRead');
    Route::post('/mark-all-read', 'App\Http\Controllers\NotificationController@markAllAsRead');
});

// Public refresh route: keep this outside the `auth:api` middleware so that an expired
// token can still be submitted in the Authorization header for refreshing.
Route::post('/refresh', [AuthController::class, 'refresh']);

Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('api.dashboard.stats');

    // Lokasi routes (Protected - CRUD)
    Route::get('/lokasi', 'App\Http\Controllers\Api\Admin\LokasiController@index');
    Route::get('/lokasi/{id}', 'App\Http\Controllers\Api\Admin\LokasiController@show');
    Route::post('/lokasi', 'App\Http\Controllers\Api\Admin\LokasiController@store');
    Route::put('/lokasi/{id}', 'App\Http\Controllers\Api\Admin\LokasiController@update');
    Route::delete('/lokasi/{id}', 'App\Http\Controllers\Api\Admin\LokasiController@destroy');

    // Notification routes
    Route::group(['prefix' => 'notifications'], function () {
        Route::get('/', 'App\Http\Controllers\NotificationController@getNotifications');
        Route::post('/{id}/read', 'App\Http\Controllers\NotificationController@markAsRead');
        Route::post('/mark-all-read', 'App\Http\Controllers\NotificationController@markAllAsRead');
    });

    // Admin routes (Account Management)
    Route::group(['prefix' => 'account-management'], function () {
        require __DIR__ . '/api/account-management.php';
    });

    // Admin routes (FAQ Bantuan)
    Route::group(['prefix' => 'faq-bantuan'], function () {
        require __DIR__ . '/api/faq-bantuan.php';
    });

    // Asset routes
    Route::group(['prefix' => 'assets', 'middleware' => ['auth:api']], function () {
        Route::get('/', 'App\Http\Controllers\Api\Admin\AssetController@index');
        Route::post('/', 'App\Http\Controllers\Api\Admin\AssetController@store');
        Route::get('/{asset}', 'App\Http\Controllers\Api\Admin\AssetController@show');
        Route::put('/{asset}', 'App\Http\Controllers\Api\Admin\AssetController@update');
        Route::delete('/{asset}', 'App\Http\Controllers\Api\Admin\AssetController@destroy');

        // Force delete (permanent deletion)
        Route::delete('/{asset}/force', 'App\Http\Controllers\Api\Admin\AssetController@forceDelete');

        // Asset approval endpoints
        Route::post('/{asset}/approve', 'App\Http\Controllers\Api\Admin\AssetController@approve');
        Route::post('/{asset}/reject', 'App\Http\Controllers\Api\Admin\AssetController@reject');

        // Asset Lifecycle Management
        require __DIR__ . '/asset/lifecycle.php';
    });

    // Vendor routes (Protected - CRUD)
    Route::get('/vendors', 'App\Http\Controllers\Api\Admin\VendorController@index');
    Route::get('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@show');
    Route::post('/vendors', 'App\Http\Controllers\Api\Admin\VendorController@store');
    Route::put('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@update');
    Route::delete('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@destroy');

    // Note: removed separate /lokasi-admin routes to avoid duplication; CRUD now under /lokasi

    // Endpoint lain yang membutuhkan autentikasi dapat ditambahkan di sini    // Role-based routes
    Route::middleware(['role:opd'])->group(function () {
        Route::get('/opd/dashboard', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Welcome to OPD Dashboard',
                'user' => auth('api')->user()
            ]);
        });
    });

    Route::middleware(['role:verificator'])->group(function () {
        Route::get('/verificator/dashboard', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Welcome to Verificator Dashboard',
                'user' => auth('api')->user()
            ]);
        });
    });

    Route::middleware(['role:diskominfo'])->group(function () {
        Route::get('/diskominfo/dashboard', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Welcome to Diskominfo Dashboard',
                'user' => auth('api')->user()
            ]);
        });
    });

    Route::middleware(['role:auditor'])->group(function () {
        Route::get('/auditor/dashboard', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Welcome to Auditor Dashboard',
                'user' => auth('api')->user()
            ]);
        });
    });

    // Routes for multiple roles
    Route::middleware(['role:diskominfo,auditor'])->group(function () {
        Route::get('/admin/reports', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Access to admin reports',
                'user' => auth('api')->user()
            ]);
        });
    });
});
