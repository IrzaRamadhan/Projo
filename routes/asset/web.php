<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\UnitKerjaController;

// Assets routes - Semua role (OPD, Verifikator, Auditor, Diskominfo)
Route::group(['prefix' => 'asset', 'middleware' => ['auth', 'log.action', 'check.role:opd,verifikator,auditor,diskominfo']], function () {
    // Read access untuk semua role
    Route::get('/', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/export', [AssetController::class, 'export'])->name('assets.export');
    
    // CRUD untuk OPD dan Diskominfo - Route spesifik harus di ATAS route wildcard
    Route::get('/create', [AssetController::class, 'create'])->middleware('check.role:opd,diskominfo')->name('assets.create');
    Route::post('/', [AssetController::class, 'store'])->middleware('check.role:opd,diskominfo')->name('assets.store');
    
    // Show dan Edit - Route dengan parameter harus setelah route spesifik
    Route::get('/{asset}/edit', [AssetController::class, 'edit'])->middleware('check.role:opd,diskominfo')->name('assets.edit');
    Route::get('/{asset}', [AssetController::class, 'show'])->name('assets.show');
    Route::put('/{asset}', [AssetController::class, 'update'])->middleware('check.role:opd,diskominfo')->name('assets.update');
    Route::delete('/{asset}', [AssetController::class, 'destroy'])->middleware('check.role:opd,diskominfo')->name('assets.destroy');
    
    // Verification routes - Hanya untuk Verifikator
    Route::post('/{asset}/approve', [AssetController::class, 'approve'])->middleware('check.role:verifikator')->name('assets.approve');
    Route::post('/{asset}/reject', [AssetController::class, 'reject'])->middleware('check.role:verifikator')->name('assets.reject');
    
    // Force delete route - Untuk OPD dan Diskominfo
    Route::delete('/{asset}/force', [AssetController::class, 'forceDelete'])->middleware('check.role:opd,diskominfo')->name('assets.force-delete');
});

// Unit Kerja routes
Route::middleware('auth')->group(function () {
    Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create');
    Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
});