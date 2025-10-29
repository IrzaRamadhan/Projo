<?php

use App\Http\Controllers\Api\Admin\AssetLifecycleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Asset Lifecycle API Routes
|--------------------------------------------------------------------------
*/

// All lifecycle routes require authentication
Route::middleware('auth:api')->group(function () {
    
    // Maintenance operations (OPD/Dinas can manage)
    Route::post('/{asset}/lifecycle/maintenance/start', [AssetLifecycleController::class, 'startMaintenance']);
    Route::post('/{asset}/lifecycle/maintenance/complete', [AssetLifecycleController::class, 'completeMaintenance']);
    
    // Decommission operations
    Route::post('/{asset}/lifecycle/decommission/propose', [AssetLifecycleController::class, 'proposeDecommission']);
    Route::post('/{asset}/lifecycle/decommission/verify', [AssetLifecycleController::class, 'verifyDecommission'])
        ->middleware('role:verificator');
    
    // Disposal operations
    Route::post('/{asset}/lifecycle/disposal/propose', [AssetLifecycleController::class, 'proposeDisposal']);
    Route::post('/{asset}/lifecycle/disposal/verify', [AssetLifecycleController::class, 'verifyDisposal'])
        ->middleware('role:verificator');
    Route::post('/{asset}/lifecycle/disposal/complete', [AssetLifecycleController::class, 'completeDisposal']);
    
    // Reactivation
    Route::post('/{asset}/lifecycle/reactivate', [AssetLifecycleController::class, 'reactivateAsset']);
    
    // Lifecycle history
    Route::get('/{asset}/lifecycle/history', [AssetLifecycleController::class, 'getLifecycleHistory']);
    
    // Pending verifications (Verificator only)
    Route::get('/lifecycle/pending-verifications', [AssetLifecycleController::class, 'getPendingVerifications'])
        ->middleware('role:verificator');
});
