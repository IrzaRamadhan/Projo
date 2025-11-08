<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\UnitKerjaController;

// Assets routes - SPRINT-2 Role-based Access
// All roles: diskominfo, admin dinas, opd, verifikator, auditor, teknisi, bidang, seksi
Route::group(['prefix' => 'asset', 'middleware' => ['auth', 'log.action', 'check.role:diskominfo,admin dinas,opd,verifikator,auditor,teknisi,bidang,seksi']], function () {
    
    // Read access untuk semua role (all can view list and details)
    Route::get('/', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/{asset}', [AssetController::class, 'show'])->name('assets.show');
    Route::get('/export', [AssetController::class, 'export'])->name('assets.export');
    
    // CRUD routes - Diskominfo, Admin Dinas, OPD Dinas can create/edit/delete
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::get('/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    });
    
    // Verification/Approval routes - Diskominfo, Admin Dinas, Verifikator
    Route::middleware('check.role:diskominfo,admin dinas,verifikator')->group(function () {
        // Pengajuan approval (submit proposal)
        Route::post('/{asset}/approve', [AssetController::class, 'approve'])->name('assets.approve');
        Route::post('/{asset}/reject', [AssetController::class, 'reject'])->name('assets.reject');
        
        // Decommission approval
        Route::post('/{asset}/decommission/approve', [AssetController::class, 'approveDecommission'])->name('assets.decommission.approve');
        Route::post('/{asset}/decommission/reject', [AssetController::class, 'rejectDecommission'])->name('assets.decommission.reject');
        
        // Disposal approval
        Route::post('/{asset}/disposal/approve', [AssetController::class, 'approveDisposal'])->name('assets.disposal.approve');
        Route::post('/{asset}/disposal/reject', [AssetController::class, 'rejectDisposal'])->name('assets.disposal.reject');
    });
    
    // Pemeliharaan routes - Diskominfo, Admin Dinas, OPD (NOT Verifikator per requirements)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{asset}/maintenance/start', [AssetController::class, 'startMaintenance'])->name('assets.maintenance.start');
        Route::post('/{asset}/maintenance/complete', [AssetController::class, 'completeMaintenance'])->name('assets.maintenance.complete');
    });
    
    // Decommission & Disposal proposal - Diskominfo, Admin Dinas, OPD
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{asset}/decommission/propose', [AssetController::class, 'proposeDecommission'])->name('assets.decommission.propose');
        Route::post('/{asset}/disposal/propose', [AssetController::class, 'proposeDisposal'])->name('assets.disposal.propose');
    });
});

// Unit Kerja routes - Authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create');
    Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
});