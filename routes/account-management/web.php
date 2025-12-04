<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AccountManagement;

// Account Management
// - Diskominfo: full CRUD across all dinas
// - Admin Dinas: CRUD but only within their own dinas
// - Auditor: view-only across all dinas
Route::group(['prefix' => 'account-management', 'middleware' => ['auth', 'log.action', 'check.role:diskominfo,admin dinas,auditor']], function () {
    Route::get('/', [AccountManagement::class, 'index'])->name('admin.account-management.index');
    Route::get('/create', [AccountManagement::class, 'create'])->name('admin.account-management.create');
    Route::get('/export', [AccountManagement::class, 'export'])->name('admin.account-management.export');
    // Bulk delete must be placed before dynamic {id} route
    Route::delete('/bulk-destroy', [AccountManagement::class, 'bulkDestroy'])->name('admin.account-management.bulk-destroy');

    // Verification routes - approve/reject oleh Diskominfo
    Route::post('/{id}/approve', [AccountManagement::class, 'approve'])->name('admin.account-management.approve');
    Route::post('/{id}/reject', [AccountManagement::class, 'reject'])->name('admin.account-management.reject');

    Route::get('/{id}', [AccountManagement::class, 'show'])->name('admin.account-management.show');
    Route::post('/', [AccountManagement::class, 'store'])->name('admin.account-management.store');
    Route::put('/{id}', [AccountManagement::class, 'update'])->name('admin.account-management.update');
    Route::delete('/{id}', [AccountManagement::class, 'destroy'])->name('admin.account-management.destroy');
});

// Request Reset Akses - Untuk OPD (User Dinas) mengajukan ke Admin
Route::middleware(['auth', 'log.action', 'check.role:opd'])->group(function () {
    Route::post('/account-management/{id}/request-reset-akses', [AccountManagement::class, 'requestResetAkses'])->name('admin.account-management.request-reset-akses');
});
