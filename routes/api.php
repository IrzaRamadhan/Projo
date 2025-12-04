<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SsoController;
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

// Unit Kerja API routes
Route::get('/unit-kerja/by-dinas/{dinasId}', function ($dinasId) {
    return \App\Models\UnitKerja::where('dinas_id', $dinasId)
        ->select('id', 'nama')
        ->orderBy('nama')
        ->get();
});
Route::post('/register', [AuthController::class, 'register']);
// Forgot password / OTP (public)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
Route::get('/sso/callback', [SsoController::class, 'callback']);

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

// Risk Matrix routes (public - read only)
Route::get('/risk-matrix/{possibility}/{impact}', function ($possibility, $impact) {
    $besaranRisiko = \App\Models\RiskMatrixConfig::getBesaranRisiko((int)$possibility, (int)$impact);
    $kategori = \App\Models\RiskMatrixConfig::getRiskCategory($besaranRisiko);
    $color = \App\Models\RiskMatrixConfig::getColorCode($besaranRisiko);

    return response()->json([
        'besaran_risiko' => $besaranRisiko,
        'kategori' => $kategori,
        'color' => $color,
    ]);
});

// Likelihood calculation route (public)
Route::post('/calculate-likelihood', 'App\Http\Controllers\API\LikelihoodController@calculateLikelihood');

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
    Route::patch('/profile', [AuthController::class, 'updateProfile']);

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

    // Asset Barang routes
    Route::group(['prefix' => 'asset-barang', 'middleware' => ['auth:api']], function () {
        Route::get('/', 'App\Http\Controllers\Api\Admin\AssetBarangController@index');
        Route::post('/', 'App\Http\Controllers\Api\Admin\AssetBarangController@store');
        Route::get('/{id}', 'App\Http\Controllers\Api\Admin\AssetBarangController@show');
        Route::put('/{id}', 'App\Http\Controllers\Api\Admin\AssetBarangController@update');
        Route::delete('/{id}', 'App\Http\Controllers\Api\Admin\AssetBarangController@destroy');

        // Asset approval endpoints
        Route::post('/{id}/approve', 'App\Http\Controllers\Api\Admin\AssetBarangController@approve');
        Route::post('/{id}/reject', 'App\Http\Controllers\Api\Admin\AssetBarangController@reject');

        // Maintenance endpoints
        Route::post('/{id}/maintenance/start', 'App\Http\Controllers\Api\Admin\AssetBarangController@startMaintenance');
        Route::post('/{id}/maintenance/complete', 'App\Http\Controllers\Api\Admin\AssetBarangController@completeMaintenance');

        // Decommission endpoints
        Route::post('/{id}/decommission/propose', 'App\Http\Controllers\Api\Admin\AssetBarangController@proposeDecommission');
        Route::post('/{id}/decommission/approve', 'App\Http\Controllers\Api\Admin\AssetBarangController@approveDecommission');
        Route::post('/{id}/decommission/reject', 'App\Http\Controllers\Api\Admin\AssetBarangController@rejectDecommission');

        // Disposal endpoints
        Route::post('/{id}/disposal/propose', 'App\Http\Controllers\Api\Admin\AssetBarangController@proposeDisposal');
        Route::post('/{id}/disposal/approve', 'App\Http\Controllers\Api\Admin\AssetBarangController@approveDisposal');
        Route::post('/{id}/disposal/reject', 'App\Http\Controllers\Api\Admin\AssetBarangController@rejectDisposal');
    });

    // Asset SDM routes
    Route::group(['prefix' => 'asset-sdm', 'middleware' => ['auth:api']], function () {
        Route::get('/', 'App\Http\Controllers\Api\Admin\AssetSdmController@index');
        Route::post('/', 'App\Http\Controllers\Api\Admin\AssetSdmController@store');
        Route::get('/{id}', 'App\Http\Controllers\Api\Admin\AssetSdmController@show');
        Route::put('/{id}', 'App\Http\Controllers\Api\Admin\AssetSdmController@update');
        Route::delete('/{id}', 'App\Http\Controllers\Api\Admin\AssetSdmController@destroy');

        // Asset approval endpoints
        Route::post('/{id}/approve', 'App\Http\Controllers\Api\Admin\AssetSdmController@approve');
        Route::post('/{id}/reject', 'App\Http\Controllers\Api\Admin\AssetSdmController@reject');

        // Maintenance endpoints
        Route::post('/{id}/maintenance/start', 'App\Http\Controllers\Api\Admin\AssetSdmController@startMaintenance');
        Route::post('/{id}/maintenance/complete', 'App\Http\Controllers\Api\Admin\AssetSdmController@completeMaintenance');

        // Decommission endpoints
        Route::post('/{id}/decommission/propose', 'App\Http\Controllers\Api\Admin\AssetSdmController@proposeDecommission');
        Route::post('/{id}/decommission/approve', 'App\Http\Controllers\Api\Admin\AssetSdmController@approveDecommission');
        Route::post('/{id}/decommission/reject', 'App\Http\Controllers\Api\Admin\AssetSdmController@rejectDecommission');

        // Disposal endpoints
        Route::post('/{id}/disposal/propose', 'App\Http\Controllers\Api\Admin\AssetSdmController@proposeDisposal');
        Route::post('/{id}/disposal/approve', 'App\Http\Controllers\Api\Admin\AssetSdmController@approveDisposal');
        Route::post('/{id}/disposal/reject', 'App\Http\Controllers\Api\Admin\AssetSdmController@rejectDisposal');
    });

    // Vendor routes (Protected - CRUD)
    Route::get('/vendors', 'App\Http\Controllers\Api\Admin\VendorController@index');
    Route::get('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@show');
    Route::post('/vendors', 'App\Http\Controllers\Api\Admin\VendorController@store');
    Route::put('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@update');
    Route::delete('/vendors/{id}', 'App\Http\Controllers\Api\Admin\VendorController@destroy');

    // Note: removed separate /lokasi-admin routes to avoid duplication; CRUD now under /lokasi

    // Risk Settings API routes
    Route::group(['prefix' => 'risk-settings'], function () {
        Route::get('/', 'App\Http\Controllers\Api\Admin\RiskSettingController@index');

        // Kategori Risiko routes
        Route::get('/kategori', 'App\Http\Controllers\Api\Admin\RiskSettingController@getKategoriRisiko');
        Route::post('/kategori', 'App\Http\Controllers\Api\Admin\RiskSettingController@storeKategoriRisiko');
        Route::get('/kategori/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@showKategoriRisiko');
        Route::put('/kategori/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@updateKategoriRisiko');
        Route::delete('/kategori/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@destroyKategoriRisiko');

        // Area Dampak routes
        Route::get('/area-dampak', 'App\Http\Controllers\Api\Admin\RiskSettingController@getAreaDampak');
        Route::post('/area-dampak', 'App\Http\Controllers\Api\Admin\RiskSettingController@storeAreaDampak');
        Route::get('/area-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@showAreaDampak');
        Route::put('/area-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@updateAreaDampak');
        Route::delete('/area-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@destroyAreaDampak');

        // Level Kemungkinan routes
        Route::get('/level-kemungkinan', 'App\Http\Controllers\Api\Admin\RiskSettingController@getLevelKemungkinan');
        Route::post('/level-kemungkinan', 'App\Http\Controllers\Api\Admin\RiskSettingController@storeLevelKemungkinan');
        Route::get('/level-kemungkinan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@showLevelKemungkinan');
        Route::put('/level-kemungkinan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@updateLevelKemungkinan');
        Route::delete('/level-kemungkinan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@destroyLevelKemungkinan');

        // Level Dampak routes
        Route::get('/level-dampak', 'App\Http\Controllers\Api\Admin\RiskSettingController@getLevelDampak');
        Route::post('/level-dampak', 'App\Http\Controllers\Api\Admin\RiskSettingController@storeLevelDampak');
        Route::get('/level-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@showLevelDampak');
        Route::put('/level-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@updateLevelDampak');
        Route::delete('/level-dampak/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@destroyLevelDampak');

        // Risk Matrix routes
        Route::get('/matrix', 'App\Http\Controllers\Api\Admin\RiskSettingController@getMatrix');
        Route::put('/matrix', 'App\Http\Controllers\Api\Admin\RiskSettingController@updateMatrix');

        // Peraturan Risiko routes
        Route::get('/peraturan', 'App\Http\Controllers\Api\Admin\RiskSettingController@getPeraturanRisiko');
        Route::post('/peraturan', 'App\Http\Controllers\Api\Admin\RiskSettingController@storePeraturanRisiko');
        Route::get('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@showPeraturanRisiko');
        Route::put('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@updatePeraturanRisiko');
        Route::delete('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskSettingController@destroyPeraturanRisiko');
    });

    // Risk Information API routes
    Route::group(['prefix' => 'risk-information'], function () {
        Route::get('/', 'App\Http\Controllers\Api\Admin\RiskInformationController@index');

        // Peraturan Risiko routes
        Route::get('/peraturan', 'App\Http\Controllers\Api\Admin\RiskInformationController@getPeraturan');
        Route::post('/peraturan', 'App\Http\Controllers\Api\Admin\RiskInformationController@storePeraturan');
        Route::get('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@showPeraturan');
        Route::put('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@updatePeraturan');
        Route::delete('/peraturan/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@destroyPeraturan');

        // Stakeholder routes
        Route::get('/stakeholders', 'App\Http\Controllers\Api\Admin\RiskInformationController@getStakeholders');
        Route::post('/stakeholders', 'App\Http\Controllers\Api\Admin\RiskInformationController@storeStakeholder');
        Route::get('/stakeholders/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@showStakeholder');
        Route::put('/stakeholders/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@updateStakeholder');
        Route::delete('/stakeholders/{id}', 'App\Http\Controllers\Api\Admin\RiskInformationController@destroyStakeholder');

        // Helper routes
        Route::get('/stakeholder-roles', 'App\Http\Controllers\Api\Admin\RiskInformationController@getStakeholderRoles');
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
