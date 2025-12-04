<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Diskominfo\RiskSettingController;
use App\Http\Controllers\Diskominfo\RiskPeraturanController;
use App\Http\Controllers\Diskominfo\RiskStakeholderController;
use App\Http\Controllers\RiskAssessmentController;
use App\Http\Controllers\RiskMasterDataController;
use App\Http\Controllers\RiskInformationController;

/*
|--------------------------------------------------------------------------
| Risk Management Routes
|--------------------------------------------------------------------------
|
| Routes untuk manajemen risiko SPBE sesuai PermenPANRB No. 5/2020
|
*/

// Data Master Risiko - Read-only untuk semua role (hasil Penetapan Konteks)
Route::middleware(['auth'])->group(function () {
    Route::get('/risk-master-data', [RiskMasterDataController::class, 'index'])->name('risk-master-data.index');

    // Informasi Umum Manajemen Risiko - Read untuk semua, Edit untuk Diskominfo
    Route::get('/risk-information', [RiskInformationController::class, 'index'])->name('risk-information.index');
});

// Informasi Umum - CRUD hanya untuk Diskominfo
Route::middleware(['auth', 'role:diskominfo'])->prefix('risk-information')->name('risk-information.')->group(function () {
    // Peraturan
    Route::get('/peraturan/create', [RiskInformationController::class, 'createPeraturan'])->name('peraturan.create');
    Route::post('/peraturan', [RiskInformationController::class, 'storePeraturan'])->name('peraturan.store');
    Route::get('/peraturan/{peraturan}/edit', [RiskInformationController::class, 'editPeraturan'])->name('peraturan.edit');
    Route::put('/peraturan/{peraturan}', [RiskInformationController::class, 'updatePeraturan'])->name('peraturan.update');
    Route::delete('/peraturan/{peraturan}', [RiskInformationController::class, 'destroyPeraturan'])->name('peraturan.destroy');

    // Stakeholder
    Route::get('/stakeholder/create', [RiskInformationController::class, 'createStakeholder'])->name('stakeholder.create');
    Route::post('/stakeholder', [RiskInformationController::class, 'storeStakeholder'])->name('stakeholder.store');
    Route::get('/stakeholder/{stakeholder}/edit', [RiskInformationController::class, 'editStakeholder'])->name('stakeholder.edit');
    Route::put('/stakeholder/{stakeholder}', [RiskInformationController::class, 'updateStakeholder'])->name('stakeholder.update');
    Route::delete('/stakeholder/{stakeholder}', [RiskInformationController::class, 'destroyStakeholder'])->name('stakeholder.destroy');
});

// Diskominfo - Full access untuk konfigurasi risiko
Route::middleware(['auth', 'role:diskominfo'])->prefix('diskominfo')->name('diskominfo.')->group(function () {
    // Peraturan Risiko CRUD
    Route::resource('risk-peraturan', RiskPeraturanController::class)->except(['show']);

    // Stakeholder CRUD
    Route::resource('risk-stakeholder', RiskStakeholderController::class)->except(['show']);

    // Risk Settings
    Route::prefix('risk-settings')->name('risk-settings.')->group(function () {
        // Main CRUD for risk settings
        Route::get('/', [RiskSettingController::class, 'index'])->name('index');
        Route::get('/create', [RiskSettingController::class, 'create'])->name('create');
        Route::post('/', [RiskSettingController::class, 'store'])->name('store');
        Route::get('/{riskSetting}/edit', [RiskSettingController::class, 'edit'])->name('edit');
        Route::put('/{riskSetting}', [RiskSettingController::class, 'update'])->name('update');
        Route::delete('/{riskSetting}', [RiskSettingController::class, 'destroy'])->name('destroy');

        // Kategori Risiko CRUD
        Route::get('/kategori/create', [RiskSettingController::class, 'createKategori'])->name('kategori.create');
        Route::post('/kategori', [RiskSettingController::class, 'storeKategori'])->name('kategori.store');
        Route::get('/kategori/{kategori}/edit', [RiskSettingController::class, 'editKategori'])->name('kategori.edit');
        Route::put('/kategori/{kategori}', [RiskSettingController::class, 'updateKategori'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [RiskSettingController::class, 'destroyKategori'])->name('kategori.destroy');

        // Area Dampak CRUD
        Route::get('/area-dampak/create', [RiskSettingController::class, 'createAreaDampak'])->name('area-dampak.create');
        Route::post('/area-dampak', [RiskSettingController::class, 'storeAreaDampak'])->name('area-dampak.store');
        Route::get('/area-dampak/{areaDampak}/edit', [RiskSettingController::class, 'editAreaDampak'])->name('area-dampak.edit');
        Route::put('/area-dampak/{areaDampak}', [RiskSettingController::class, 'updateAreaDampak'])->name('area-dampak.update');
        Route::delete('/area-dampak/{areaDampak}', [RiskSettingController::class, 'destroyAreaDampak'])->name('area-dampak.destroy');

        // Level Kemungkinan CRUD
        Route::get('/level-kemungkinan/create', [RiskSettingController::class, 'createLevelKemungkinan'])->name('level-kemungkinan.create');
        Route::post('/level-kemungkinan', [RiskSettingController::class, 'storeLevelKemungkinan'])->name('level-kemungkinan.store');
        Route::get('/level-kemungkinan/{levelKemungkinan}/edit', [RiskSettingController::class, 'editLevelKemungkinan'])->name('level-kemungkinan.edit');
        Route::put('/level-kemungkinan/{levelKemungkinan}', [RiskSettingController::class, 'updateLevelKemungkinan'])->name('level-kemungkinan.update');
        Route::delete('/level-kemungkinan/{levelKemungkinan}', [RiskSettingController::class, 'destroyLevelKemungkinan'])->name('level-kemungkinan.destroy');

        // Level Dampak CRUD
        Route::get('/level-dampak/create', [RiskSettingController::class, 'createLevelDampak'])->name('level-dampak.create');
        Route::post('/level-dampak', [RiskSettingController::class, 'storeLevelDampak'])->name('level-dampak.store');
        Route::get('/level-dampak/{levelDampak}/edit', [RiskSettingController::class, 'editLevelDampak'])->name('level-dampak.edit');
        Route::put('/level-dampak/{levelDampak}', [RiskSettingController::class, 'updateLevelDampak'])->name('level-dampak.update');
        Route::delete('/level-dampak/{levelDampak}', [RiskSettingController::class, 'destroyLevelDampak'])->name('level-dampak.destroy');        // Risk Matrix Management
        Route::get('/matrix', [RiskSettingController::class, 'matrix'])->name('matrix');
        Route::put('/matrix', [RiskSettingController::class, 'updateMatrix'])->name('update-matrix');

        // Initialize default data
        Route::get('/initialize', [RiskSettingController::class, 'initialize'])->name('initialize');
    });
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
    Route::get('/{riskAssessment}/edit', [RiskAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{riskAssessment}', [RiskAssessmentController::class, 'update'])->name('update');

    // AJAX endpoint untuk kalkulasi real-time
    Route::post('/calculate', [RiskAssessmentController::class, 'calculateRisk'])->name('calculate');

    // Delete only for Diskominfo
    Route::delete('/{riskAssessment}', [RiskAssessmentController::class, 'destroy'])
        ->name('destroy')
        ->middleware('role:diskominfo');
});
