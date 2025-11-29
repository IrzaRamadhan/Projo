<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AssetSdmController;
use App\Http\Controllers\Admin\AssetBarangController;
use App\Http\Controllers\Admin\UnitKerjaController;

// ==================================================================================
// ASSET SDM ROUTES - SPRINT-2 Role-based Access
// ==================================================================================
// Business Flow: Pengajuan → Approval/Reject → Pemeliharaan → Decommission → Disposal
// Status: pending → ditolak/aktif → pemeliharaan → non_aktif → dihapus
// ==================================================================================

Route::group(['prefix' => 'asset-sdm', 'middleware' => ['auth', 'log.action']], function () {
    
    // 1. PENGAJUAN ASSET (CREATE) - Diskominfo, Admin OPD, OPD Dinas
    // Diskominfo: dapat mengajukan untuk dinas manapun (perlu verifikasi dari verifikator dinas terkait)
    // Admin OPD: dapat mengajukan untuk dinas terkait (perlu verifikasi dari verifikator dinas terkait)
    // OPD Dinas: dapat mengajukan untuk dinas terkait (perlu verifikasi dari verifikator dinas terkait)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::get('/create', [AssetSdmController::class, 'create'])->name('asset-sdm.create');
        Route::post('/', [AssetSdmController::class, 'store'])->name('asset-sdm.store'); // Status: pending
    });

    // 2. APPROVAL/REJECTION - Verifikator Dinas (Terima/Tolak Pengajuan)
    // Verifikator: dapat approve/reject pengajuan asset pada dinas terkait
    Route::middleware('check.role:verifikator')->group(function () {
        Route::post('/{assetSdm}/approve', [AssetSdmController::class, 'approve'])->name('asset-sdm.approve'); // Status: pending → aktif
        Route::post('/{assetSdm}/reject', [AssetSdmController::class, 'reject'])->name('asset-sdm.reject'); // Status: pending → ditolak
    });

    // 3. PEMELIHARAAN (UPDATE/MAINTENANCE) - Diskominfo, Admin OPD, OPD Dinas
    // Tidak melibatkan Verifikator
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::get('/{assetSdm}/edit', [AssetSdmController::class, 'edit'])->name('asset-sdm.edit');
        Route::put('/{assetSdm}', [AssetSdmController::class, 'update'])->name('asset-sdm.update');
        Route::post('/{assetSdm}/maintenance/start', [AssetSdmController::class, 'startMaintenance'])->name('asset-sdm.maintenance.start'); // Status: aktif → pemeliharaan
        Route::post('/{assetSdm}/maintenance/complete', [AssetSdmController::class, 'completeMaintenance'])->name('asset-sdm.maintenance.complete'); // Status: pemeliharaan → aktif
    });

    // 4. DECOMMISSION (Pengajuan & Approval)
    // Pengajuan: Diskominfo (all dinas), Admin OPD & OPD Dinas (dinas terkait)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{assetSdm}/decommission/propose', [AssetSdmController::class, 'proposeDecommission'])->name('asset-sdm.decommission.propose'); // Status: aktif → pending decommission
    });
    
    // Approval Decommission: Diskominfo (tanpa verifikator) atau Verifikator Dinas (dinas terkait)
    Route::middleware('check.role:diskominfo,verifikator')->group(function () {
        Route::post('/{assetSdm}/decommission/approve', [AssetSdmController::class, 'approveDecommission'])->name('asset-sdm.decommission.approve'); // Status: pending decommission → non_aktif
        Route::post('/{assetSdm}/decommission/reject', [AssetSdmController::class, 'rejectDecommission'])->name('asset-sdm.decommission.reject'); // Status: pending decommission → aktif
    });

    // 5. DISPOSAL (Pengajuan & Approval)
    // Pengajuan: Diskominfo (all dinas), Admin OPD & OPD Dinas (dinas terkait)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{assetSdm}/disposal/propose', [AssetSdmController::class, 'proposeDisposal'])->name('asset-sdm.disposal.propose'); // Status: non_aktif → pending disposal
    });
    
    // Approval Disposal: Diskominfo (tanpa verifikator) atau Verifikator Dinas (dinas terkait)
    Route::middleware('check.role:diskominfo,verifikator')->group(function () {
        Route::post('/{assetSdm}/disposal/approve', [AssetSdmController::class, 'approveDisposal'])->name('asset-sdm.disposal.approve'); // Status: pending disposal → dihapus
        Route::post('/{assetSdm}/disposal/reject', [AssetSdmController::class, 'rejectDisposal'])->name('asset-sdm.disposal.reject'); // Status: pending disposal → non_aktif
    });

    // 6. READ ACCESS - All roles can view
    // Diskominfo & Auditor: dapat melihat semua asset dari dinas manapun
    // Admin OPD, OPD Dinas, Verifikator: dapat melihat asset dinas terkait saja
    Route::middleware('check.role:diskominfo,admin dinas,opd,verifikator,auditor')->group(function () {
        Route::get('/', [AssetSdmController::class, 'index'])->name('asset-sdm.index');
        Route::get('/export', [AssetSdmController::class, 'export'])->name('asset-sdm.export');
        Route::get('/{assetSdm}', [AssetSdmController::class, 'show'])->name('asset-sdm.show');
        
        // Upload, delete, dan download sertifikat kompetensi
        Route::post('/{assetSdm}/sertifikat', [AssetSdmController::class, 'uploadSertifikat'])->name('asset-sdm.upload-sertifikat');
        Route::delete('/{assetSdm}/sertifikat/{sertifikat}', [AssetSdmController::class, 'deleteSertifikat'])->name('asset-sdm.delete-sertifikat');
        Route::get('/{assetSdm}/sertifikat/{sertifikat}/download', [AssetSdmController::class, 'downloadSertifikat'])->name('asset-sdm.download-sertifikat');
    });

    // 7. DELETE (Hard Delete - Only for specific cases)
    // Hanya Diskominfo yang dapat melakukan hard delete
    Route::middleware('check.role:diskominfo')->group(function () {
        Route::delete('/{assetSdm}', [AssetSdmController::class, 'destroy'])->name('asset-sdm.destroy');
    });
});

// ==================================================================================
// ASSET BARANG ROUTES - SPRINT-2 Role-based Access
// ==================================================================================
// Business Flow: Pengajuan → Approval/Reject → Pemeliharaan → Decommission → Disposal
// Status: pending → ditolak/aktif → pemeliharaan → non_aktif → dihapus
// ==================================================================================

Route::group(['prefix' => 'asset-barang', 'middleware' => ['auth', 'log.action']], function () {
    
    // 1. PENGAJUAN ASSET (CREATE) - Diskominfo, Admin OPD, OPD Dinas
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::get('/create', [AssetBarangController::class, 'create'])->name('asset-barang.create');
        Route::post('/', [AssetBarangController::class, 'store'])->name('asset-barang.store'); // Status: pending
    });

    // 2. APPROVAL/REJECTION - Verifikator Dinas
    Route::middleware('check.role:verifikator')->group(function () {
        // Halaman verifikasi (daftar permohonan yang butuh verifikasi)
        Route::get('/verification-queue', [AssetBarangController::class, 'verificationQueue'])->name('asset-barang.verification-queue');
        
        Route::post('/{assetBarang}/approve', [AssetBarangController::class, 'approve'])->name('asset-barang.approve'); // Status: pending → aktif
        Route::post('/{assetBarang}/reject', [AssetBarangController::class, 'reject'])->name('asset-barang.reject'); // Status: pending → ditolak
    });

    // 3. PEMELIHARAAN (UPDATE/MAINTENANCE) - Diskominfo, Admin OPD, OPD Dinas
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::get('/{assetBarang}/edit', [AssetBarangController::class, 'edit'])->name('asset-barang.edit');
        Route::put('/{assetBarang}', [AssetBarangController::class, 'update'])->name('asset-barang.update');
        Route::post('/{assetBarang}/maintenance/start', [AssetBarangController::class, 'startMaintenance'])->name('asset-barang.maintenance.start'); // Status: aktif → pemeliharaan
        Route::post('/{assetBarang}/maintenance/complete', [AssetBarangController::class, 'completeMaintenance'])->name('asset-barang.maintenance.complete'); // Status: pemeliharaan → aktif
    });

    // 4. DECOMMISSION (Pengajuan & Approval)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{assetBarang}/decommission/propose', [AssetBarangController::class, 'proposeDecommission'])->name('asset-barang.decommission.propose');
    });
    
    Route::middleware('check.role:diskominfo,admin dinas,verifikator')->group(function () {
        Route::post('/{assetBarang}/decommission/verify', [AssetBarangController::class, 'verifyDecommission'])->name('asset-barang.decommission.verify');
        Route::post('/{assetBarang}/decommission/approve', [AssetBarangController::class, 'approveDecommission'])->name('asset-barang.decommission.approve');
        Route::post('/{assetBarang}/decommission/reject', [AssetBarangController::class, 'rejectDecommission'])->name('asset-barang.decommission.reject');
    });

    // 5. DISPOSAL (Pengajuan & Approval)
    Route::middleware('check.role:diskominfo,admin dinas,opd')->group(function () {
        Route::post('/{assetBarang}/disposal/propose', [AssetBarangController::class, 'proposeDisposal'])->name('asset-barang.disposal.propose');
    });
    
    Route::middleware('check.role:diskominfo,admin dinas,verifikator')->group(function () {
        Route::post('/{assetBarang}/disposal/verify', [AssetBarangController::class, 'verifyDisposal'])->name('asset-barang.disposal.verify');
        Route::post('/{assetBarang}/disposal/approve', [AssetBarangController::class, 'approveDisposal'])->name('asset-barang.disposal.approve');
        Route::post('/{assetBarang}/disposal/reject', [AssetBarangController::class, 'rejectDisposal'])->name('asset-barang.disposal.reject');
    });

    // 6. READ ACCESS - All roles can view
    Route::middleware('check.role:diskominfo,admin dinas,opd,verifikator,auditor')->group(function () {
        Route::get('/', [AssetBarangController::class, 'index'])->name('asset-barang.index');
        Route::get('/export', [AssetBarangController::class, 'export'])->name('asset-barang.export');
        Route::get('/{assetBarang}', [AssetBarangController::class, 'show'])->name('asset-barang.show');
        Route::get('/{assetBarang}/lifecycle-history', [AssetBarangController::class, 'lifecycleHistory'])->name('asset-barang.lifecycle-history');
    });

    // 7. DELETE (Hard Delete - Only Diskominfo)
    Route::middleware('check.role:diskominfo')->group(function () {
        Route::delete('/{assetBarang}', [AssetBarangController::class, 'destroy'])->name('asset-barang.destroy');
    });
});

// ==================================================================================
// UNIT KERJA ROUTES
// ==================================================================================
Route::middleware('auth')->group(function () {
    Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create');
    Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
});