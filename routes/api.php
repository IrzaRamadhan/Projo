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

// Role routes (public)
Route::group(['prefix' => 'roles'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\RoleController@index');
    Route::get('/{role}', 'App\Http\Controllers\Api\Admin\RoleController@show');
});

// Vendor routes (public)
Route::group(['prefix' => 'vendors'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\VendorController@index');
    Route::get('/{vendor}', 'App\Http\Controllers\Api\Admin\VendorController@show');
});

// Unit Kerja routes (public)
Route::group(['prefix' => 'unit-kerja'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\UnitKerjaController@index');
    Route::get('/{unitKerja}', 'App\Http\Controllers\Api\Admin\UnitKerjaController@show');
});

// Sub Kategori routes (public)
Route::group(['prefix' => 'sub-kategori'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\SubKategoriController@index');
    Route::get('/by-kategori/{kategori}', 'App\Http\Controllers\Api\Admin\SubKategoriController@getByKategori');
    Route::get('/{subKategori}', 'App\Http\Controllers\Api\Admin\SubKategoriController@show');
});

// Lokasi routes (public)
Route::group(['prefix' => 'lokasi'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\LokasiController@index');
    Route::get('/{lokasi}', 'App\Http\Controllers\Api\Admin\LokasiController@show');
});

// Dinas routes (public)
Route::group(['prefix' => 'dinas'], function () {
    Route::get('/', 'App\Http\Controllers\Api\Admin\DinasController@index');
    Route::get('/{dina}', 'App\Http\Controllers\Api\Admin\DinasController@show');
});

// Protected routes
Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('api.dashboard.stats');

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
    });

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
