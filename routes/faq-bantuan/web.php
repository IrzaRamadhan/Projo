<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FaqBantuanController;

Route::group(['prefix' => 'faq-bantuan', 'middleware' => ['auth', 'log.action']], function () {
    Route::get('/', [FaqBantuanController::class, 'index'])->name('admin.faq-bantuan.index');
    Route::get('/export', [FaqBantuanController::class, 'export'])->name('admin.faq-bantuan.export');
    Route::get('/create', [FaqBantuanController::class, 'create'])->name('admin.faq-bantuan.create');
    Route::get('/{id}', [FaqBantuanController::class, 'show'])->name('admin.faq-bantuan.show');
    Route::get('/{id}/edit', [FaqBantuanController::class, 'edit'])->name('admin.faq-bantuan.edit');
    Route::post('/', [FaqBantuanController::class, 'store'])->name('admin.faq-bantuan.store');
    Route::put('/{id}', [FaqBantuanController::class, 'update'])->name('admin.faq-bantuan.update');
    // Bulk delete must be defined before dynamic {id} route to avoid conflicts
    Route::delete('/bulk-destroy', [FaqBantuanController::class, 'bulkDestroy'])->name('admin.faq-bantuan.bulk-destroy');
    Route::delete('/{id}', [FaqBantuanController::class, 'destroy'])->name('admin.faq-bantuan.destroy');
});