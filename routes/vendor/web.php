<?php

use App\Http\Controllers\Admin\VendorController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'vendor', 'middleware' => ['auth', 'log.action']], function () {
    Route::get('/', [VendorController::class, 'index'])->name('admin.vendor.index');
    Route::get('/export', [VendorController::class, 'export'])->name('admin.vendor.export');
    Route::delete('/bulk-destroy', [VendorController::class, 'bulkDestroy'])->name('admin.vendor.bulk-destroy');
    Route::get('/create', [VendorController::class, 'create'])->name('vendor.create');
    Route::get('/{id}', [VendorController::class, 'show'])->name('vendor.show');
    Route::get('/{id}/edit', [VendorController::class, 'edit'])->name('vendor.edit');
    Route::post('/', [VendorController::class, 'store'])->name('vendor.store');
    Route::put('/{id}', [VendorController::class, 'update'])->name('vendor.update');
    Route::delete('/{id}', [VendorController::class, 'destroy'])->name('vendor.destroy');
});