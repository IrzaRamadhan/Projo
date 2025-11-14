<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SdmController;

// SDM routes - Semua role (OPD, Verifikator, Auditor, Diskominfo)
Route::group(['prefix' => 'sdm', 'middleware' => ['auth', 'log.action', 'check.role:opd,verifikator,auditor,diskominfo']], function () {
    // Read access untuk semua role
    Route::get('/', [SdmController::class, 'index'])->name('sdm.index');
    Route::get('/export', [SdmController::class, 'export'])->name('sdm.export');
    
    // CRUD untuk OPD dan Diskominfo - Route spesifik harus di ATAS route wildcard
    Route::get('/create', [SdmController::class, 'create'])->middleware('check.role:opd,diskominfo')->name('sdm.create');
    Route::post('/', [SdmController::class, 'store'])->middleware('check.role:opd,diskominfo')->name('sdm.store');
    
    // Show dan Edit - Route dengan parameter harus setelah route spesifik
    Route::get('/{sdm}/edit', [SdmController::class, 'edit'])->middleware('check.role:opd,diskominfo')->name('sdm.edit');
    Route::get('/{sdm}', [SdmController::class, 'show'])->name('sdm.show');
    Route::put('/{sdm}', [SdmController::class, 'update'])->middleware('check.role:opd,diskominfo')->name('sdm.update');
    Route::delete('/{sdm}', [SdmController::class, 'destroy'])->middleware('check.role:opd,diskominfo')->name('sdm.destroy');
});
