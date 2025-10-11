<?php

use App\Http\Controllers\Api\Admin\FaqBantuanController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:api'], function () {
    // FAQ Bantuan Routes
    Route::get('/', [FaqBantuanController::class, 'index'])->name('api.faq-bantuan.index');
    Route::get('/roles', [FaqBantuanController::class, 'getRoles'])->name('api.faq-bantuan.roles');
    Route::get('/{id}', [FaqBantuanController::class, 'show'])->name('api.faq-bantuan.show');
    Route::post('/', [FaqBantuanController::class, 'store'])->name('api.faq-bantuan.store');
    Route::put('/{id}', [FaqBantuanController::class, 'update'])->name('api.faq-bantuan.update');
    Route::delete('/{id}', [FaqBantuanController::class, 'destroy'])->name('api.faq-bantuan.destroy');
});