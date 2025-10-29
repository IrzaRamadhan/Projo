<?php

use App\Http\Controllers\Admin\LokasiController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth', 'log.action']], function () {
    Route::get('lokasi', [LokasiController::class, 'index'])->name('admin.lokasi.index');
    Route::get('lokasi/export', [LokasiController::class, 'export'])->name('admin.lokasi.export');
    Route::delete('lokasi/bulk-destroy', [LokasiController::class, 'bulkDestroy'])->name('admin.lokasi.bulk-destroy');
    Route::get('lokasi/create', [LokasiController::class, 'create'])->name('lokasi.create');
    Route::post('lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
    Route::get('lokasi/{lokasi}', [LokasiController::class, 'show'])->name('lokasi.show');
    Route::get('lokasi/{lokasi}/edit', [LokasiController::class, 'edit'])->name('lokasi.edit');
    Route::put('lokasi/{lokasi}', [LokasiController::class, 'update'])->name('lokasi.update');
    Route::delete('lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');
});