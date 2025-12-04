<?php

use App\Http\Controllers\Admin\SubKategoriController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'sub-kategori', 'middleware' => ['auth', 'log.action']], function () {
    Route::get('/', [SubKategoriController::class, 'index'])->name('admin.sub-kategori.index');
    Route::get('/export', [SubKategoriController::class, 'export'])->name('admin.sub-kategori.export');
    Route::delete('/bulk-destroy', [SubKategoriController::class, 'bulkDestroy'])->name('admin.sub-kategori.bulk-destroy');
    Route::get('/create', [SubKategoriController::class, 'create'])->name('sub-kategori.create');
    Route::get('/{id}', [SubKategoriController::class, 'show'])->name('sub-kategori.show');
    Route::get('/{id}/edit', [SubKategoriController::class, 'edit'])->name('sub-kategori.edit');
    Route::post('/', [SubKategoriController::class, 'store'])->name('sub-kategori.store');
    Route::put('/{id}', [SubKategoriController::class, 'update'])->name('sub-kategori.update');
    Route::delete('/{id}', [SubKategoriController::class, 'destroy'])->name('sub-kategori.destroy');
});
