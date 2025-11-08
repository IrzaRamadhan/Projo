<?php

use App\Http\Controllers\Api\Admin\AssetLifecycleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Asset Lifecycle API Routes - SPRINT-2
|--------------------------------------------------------------------------
| Role Permissions:
| - Diskominfo: Full access to all operations
| - Admin Dinas: Full access (dinas-scoped)
| - OPD Dinas: Propose & manage (dinas-scoped)
| - Verifikator: Approve pengajuan, decommission, disposal (NO maintenance)
| - Auditor, Teknisi, Bidang, Seksi: Read-only (history view)
*/

// All lifecycle routes require authentication
Route::middleware('auth:api')->group(function () {
    
    // Maintenance operations - Diskominfo, Admin Dinas, OPD (NOT Verifikator per SPRINT-2)
    Route::middleware('role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{asset}/lifecycle/maintenance/start', [AssetLifecycleController::class, 'startMaintenance']);
        Route::post('/{asset}/lifecycle/maintenance/complete', [AssetLifecycleController::class, 'completeMaintenance']);
    });
    
    // Decommission proposal - Diskominfo, Admin Dinas, OPD
    Route::middleware('role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{asset}/lifecycle/decommission/propose', [AssetLifecycleController::class, 'proposeDecommission']);
    });
    
    // Decommission verification - Diskominfo, Admin Dinas, Verifikator
    Route::middleware('role:diskominfo,admin dinas,verifikator')->group(function () {
        Route::post('/{asset}/lifecycle/decommission/verify', [AssetLifecycleController::class, 'verifyDecommission']);
    });
    
    // Disposal proposal - Diskominfo, Admin Dinas, OPD
    Route::middleware('role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{asset}/lifecycle/disposal/propose', [AssetLifecycleController::class, 'proposeDisposal']);
        Route::post('/{asset}/lifecycle/disposal/complete', [AssetLifecycleController::class, 'completeDisposal']);
    });
    
    // Disposal verification - Diskominfo, Admin Dinas, Verifikator
    Route::middleware('role:diskominfo,admin dinas,verifikator')->group(function () {
        Route::post('/{asset}/lifecycle/disposal/verify', [AssetLifecycleController::class, 'verifyDisposal']);
    });
    
    // Reactivation - Diskominfo, Admin Dinas only
    Route::middleware('role:diskominfo,admin dinas')->group(function () {
        Route::post('/{asset}/lifecycle/reactivate', [AssetLifecycleController::class, 'reactivateAsset']);
    });
    
    // Lifecycle history - All authenticated users can view
    Route::get('/{asset}/lifecycle/history', [AssetLifecycleController::class, 'getLifecycleHistory']);
    
    // Pending verifications - Diskominfo, Admin Dinas, Verifikator
    Route::middleware('role:diskominfo,admin dinas,verifikator')->group(function () {
        Route::get('/lifecycle/pending-verifications', [AssetLifecycleController::class, 'getPendingVerifications']);
    });
});
