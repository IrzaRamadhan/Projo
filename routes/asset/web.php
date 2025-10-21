<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\UnitKerjaController;

// Assets routes with auth and logging middleware
Route::group(['prefix' => 'asset', 'middleware' => ['auth', 'log.action']], function () {
    Route::get('/', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/create', [AssetController::class, 'create'])->name('assets.create');
    Route::get('/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::get('/{asset}', [AssetController::class, 'show'])->name('assets.show');
    Route::put('/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    
    // Force delete route (permanent deletion) - optional for admin
    Route::delete('/{asset}/force', [AssetController::class, 'forceDelete'])->name('assets.force-delete');
});

// Unit Kerja routes
Route::middleware('auth')->group(function () {
    Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create');
    Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
});