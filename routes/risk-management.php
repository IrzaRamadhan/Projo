<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Diskominfo\RiskSettingController;
use App\Http\Controllers\Diskominfo\RiskAssessmentController;

/*
|--------------------------------------------------------------------------
| Risk Management Routes
|--------------------------------------------------------------------------
|
| Routes untuk manajemen risiko SPBE sesuai PermenPANRB No. 5/2020
|
*/

// Diskominfo - Full access untuk konfigurasi risiko
Route::middleware(['auth', 'role:diskominfo'])->prefix('diskominfo/risk-settings')->name('diskominfo.risk-settings.')->group(function () {
    // Main CRUD for risk settings
    Route::get('/', [RiskSettingController::class, 'index'])->name('index');
    Route::get('/create', [RiskSettingController::class, 'create'])->name('create');
    Route::post('/', [RiskSettingController::class, 'store'])->name('store');
    Route::get('/{riskSetting}/edit', [RiskSettingController::class, 'edit'])->name('edit');
    Route::put('/{riskSetting}', [RiskSettingController::class, 'update'])->name('update');
    Route::delete('/{riskSetting}', [RiskSettingController::class, 'destroy'])->name('destroy');
    
    // Risk Matrix Management
    Route::get('/matrix', [RiskSettingController::class, 'matrix'])->name('matrix');
    Route::put('/matrix', [RiskSettingController::class, 'updateMatrix'])->name('update-matrix');
    
    // Initialize default data
    Route::get('/initialize', [RiskSettingController::class, 'initialize'])->name('initialize');
});

// Admin Dinas, OPD, Auditor - Read-only access untuk melihat konfigurasi risiko
Route::middleware(['auth', 'check.role:admin dinas,opd,auditor'])->prefix('risk-settings')->name('risk-settings.')->group(function () {
    Route::get('/', [RiskSettingController::class, 'index'])->name('index');
    Route::get('/matrix', [RiskSettingController::class, 'matrix'])->name('matrix');
});

// Risk Assessments - Pengisian Penilaian Risiko
Route::middleware(['auth', 'check.role:diskominfo,opd,admin dinas'])->prefix('risk-assessments')->name('risk-assessments.')->group(function () {
    Route::get('/', [RiskAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [RiskAssessmentController::class, 'create'])->name('create');
    Route::post('/', [RiskAssessmentController::class, 'store'])->name('store');
    Route::get('/{riskAssessment}', [RiskAssessmentController::class, 'show'])->name('show');
    
    // Delete only for Diskominfo
    Route::delete('/{riskAssessment}', [RiskAssessmentController::class, 'destroy'])
        ->name('destroy')
        ->middleware('role:diskominfo');
});

