<?php

use App\Http\Controllers\Api\Admin\AccountManagementController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:api'], function () {
    // Account Management Routes
    Route::get('/', [AccountManagementController::class, 'index'])->name('api.account-management.index');
    Route::get('/roles', [AccountManagementController::class, 'getRoles'])->name('api.account-management.roles');
    Route::get('/penanggung-jawab', [AccountManagementController::class, 'getPenanggungJawab'])->name('api.account-management.penanggung-jawab');
    Route::get('/{id}', [AccountManagementController::class, 'show'])->name('api.account-management.show');
    Route::post('/', [AccountManagementController::class, 'store'])->name('api.account-management.store');
    Route::put('/{id}', [AccountManagementController::class, 'update'])->name('api.account-management.update');
    Route::delete('/{id}', [AccountManagementController::class, 'destroy'])->name('api.account-management.destroy');
});