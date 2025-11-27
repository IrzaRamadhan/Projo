@extends('partials.layouts.master')

@section('title', 'Asset Details | Arise Digital App')
@section('css')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>
@endsection
@section('title-sub', 'Asset Management')
@section('pagetitle', 'Asset Details')
@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Asset Details</h6>
                    <div class="d-flex gap-2">
                        @php
                            $userRole = auth()->user()->role->nama ?? null;
                            $userDinasId = auth()->user()->dinas_id;
                            $canEdit = in_array($userRole, ['diskominfo', 'admin dinas', 'opd']) && 
                                      ($userRole === 'diskominfo' || $asset->dinas_id === $userDinasId);
                            $canApprove = in_array($userRole, ['diskominfo', 'admin dinas', 'verifikator']) && 
                                         ($userRole === 'diskominfo' || $userRole === 'verifikator' || $asset->dinas_id === $userDinasId);
                            $canMaintenance = in_array($userRole, ['diskominfo', 'admin dinas', 'opd']) && 
                                             ($userRole === 'diskominfo' || $asset->dinas_id === $userDinasId);
                        @endphp
                        
                        {{-- Workflow Action Buttons based on Status --}}
                        @if($canApprove && $asset->status === 'pending')
                            <form action="{{ route('assets.approve', $asset->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success" 
                                        onclick="return confirm('Setujui asset {{ $asset->nama_asset }}?')">
                                    <i class="ri-checkbox-line me-1"></i>Setujui
                                </button>
                            </form>
                            <button type="button" class="btn btn-warning reject-asset-btn"
                                    data-asset-id="{{ $asset->id }}"
                                    data-asset-name="{{ $asset->nama_asset }}">
                                <i class="ri-close-line me-1"></i>Tolak
                            </button>
                        @endif
                        
                        @if($canMaintenance && $asset->status === 'aktif')
                            <form action="{{ route('assets.maintenance.start', $asset->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-info" 
                                        onclick="return confirm('Mulai pemeliharaan asset {{ $asset->nama_asset }}?')">
                                    <i class="ri-tools-line me-1"></i>Mulai Maintenance
                                </button>
                            </form>
                            <form action="{{ route('assets.decommission.propose', $asset->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-warning" 
                                        onclick="return confirm('Ajukan decommission asset {{ $asset->nama_asset }}?')">
                                    <i class="ri-delete-bin-6-line me-1"></i>Decommission
                                </button>
                            </form>
                        @endif
                        
                        @if($canMaintenance && $asset->status === 'pemeliharaan')
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#maintenanceModal">
                                <i class="ri-checkbox-circle-line me-1"></i>Selesai Maintenance
                            </button>
                        @endif
                        
                        @if($canApprove && $asset->status === 'non_aktif')
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-fill"></i> Workflow
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form action="{{ route('assets.decommission.approve', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success" 
                                                    onclick="return confirm('Setujui decommission asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-checkbox-line me-2"></i>Setujui Decommission
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('assets.decommission.reject', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-warning" 
                                                    onclick="return confirm('Tolak decommission dan aktifkan kembali asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-close-line me-2"></i>Tolak Decommission
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('assets.disposal.propose', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger" 
                                                    onclick="return confirm('Ajukan disposal (penghapusan permanen) asset {{ $asset->nama_asset }}?')">
                                                <i class="ri-delete-bin-7-line me-2"></i>Ajukan Disposal
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif
                        
                        @if($canEdit)
                        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        @endif
                        <a href="{{ route('assets.index', ['jenis_asset' => $asset->jenis_asset]) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to Assets
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information Section -->
                        <div class="mb-8">
                            <h5 class="mb-3">
                                <i class="bi bi-info-circle me-2"></i>Informasi Dasar
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Kode BMD</h6>
                                    <p class="mb-0">{{ $asset->kode_bmd ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Nomor Seri</h6>
                                    <p class="mb-0">{{ $asset->nomor_seri ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Kategori</h6>
                                    <p class="mb-0 font-capitalize">{{ $asset->kategori ?? '-' }}</p>
                                    <!-- <span class="badge bg-primary-subtle text-primary-emphasis fs-6">
                                        {{ strtoupper($asset->kategori) }}
                                    </span> -->
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Sub Kategori</h6>
                                    <p class="mb-0">{{ $asset->subKategori->nama ?? '-' }}</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Nama Asset</h6>
                                    <p class="mb-0">{{ $asset->nama_asset ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Location & Responsibility Section -->
                        <div class="mb-8">
                            <h5 class=" mb-3">
                                <i class="ri-map-pin-line"></i> Lokasi & Penanggung Jawab
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Lokasi</h6>
                                    <p class="mb-0">
                                        <!-- <i class="bi bi-pin-map me-1 text-muted"></i> -->
                                        {{ $asset->lokasi->nama ?? '-' }}
                                    </p>
                                    @if($asset->lokasi && $asset->lokasi->latitude && $asset->lokasi->longitude)
                                    <div class="mt-3">
                                        <div id="map" 
                                             style="height: 250px; width: 100%; border-radius: 8px; overflow: hidden;"
                                             data-lat="{{ $asset->lokasi->latitude }}"
                                             data-lng="{{ $asset->lokasi->longitude }}"
                                             data-name="{{ $asset->lokasi->nama }}">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Unit Kerja</h6>
                                    <p class="mb-0">
                                        <!-- <i class="bi bi-building me-1 text-muted"></i> -->
                                        {{ $asset->dinas->name ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Penanggung Jawab & Vendor (Asset Barang only) -->
                            @if($asset->jenis_asset === 'barang')
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Penanggung Jawab</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetBarang?->penanggungJawab->name ?? '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Vendor</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetBarang?->vendor->nama ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Financial & Technical Section (Asset Barang only) -->
                        @if($asset->jenis_asset === 'barang')
                        <div class="mb-8">
                            <h5 class="mb-3">
                                    <i class="ri-settings-3-line"></i> Informasi Finansial & Teknis
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Tanggal Perolehan</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetBarang?->tanggal_perolehan ? \Carbon\Carbon::parse($asset->assetBarang->tanggal_perolehan)->format('d F Y') : '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Nilai Perolehan</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetBarang?->nilai_perolehan ? 'Rp ' . number_format($asset->assetBarang->nilai_perolehan, 0, ',', '.') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Kondisi</h6>
                                    <x-asset-status-badge type="kondisi" :value="$asset->assetBarang?->kondisi ?? 'N/A'" />
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Status</h6>
                                    <x-asset-status-badge type="status" :value="$asset->status" />
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- SDM Information Section (Asset SDM only) -->
                        @if($asset->jenis_asset === 'sdm')
                        <div class="mb-8">
                            <h5 class="mb-3">
                                <i class="bi bi-person-badge me-2"></i>Informasi SDM
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">NIP</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetSdm?->nip ?? '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Jabatan</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetSdm?->jabatan ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Unit Kerja</h6>
                                    <p class="mb-0">
                                        {{ $asset->assetSdm?->unitKerja->nama ?? '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Status</h6>
                                    <x-asset-status-badge type="status" :value="$asset->status" />
                                </div>
                            </div>

                            @if($asset->assetSdm?->catatan)
                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="text-muted fw-semibold">Catatan</h6>
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $asset->assetSdm->catatan }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <!-- Informasi Verifikasi Section -->
                        @if($asset->status_verifikasi)
                        <div class="mb-8">
                            <div class="card border-{{ $asset->status_verifikasi === 'disetujui' ? 'success' : ($asset->status_verifikasi === 'ditolak' ? 'danger' : ($asset->status_verifikasi === 'menunggu_verifikasi' ? 'warning' : 'secondary')) }}">
                                <div class="card-header bg-{{ $asset->status_verifikasi === 'disetujui' ? 'success' : ($asset->status_verifikasi === 'ditolak' ? 'danger' : ($asset->status_verifikasi === 'menunggu_verifikasi' ? 'warning' : 'secondary')) }}-subtle">
                                    <h5 class="mb-0">
                                        <i class="ri-shield-check-line me-2"></i>Informasi Verifikasi
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-muted fw-semibold">Status Verifikasi</h6>
                                            @if($asset->status_verifikasi === 'draft')
                                                <span class="badge bg-secondary-subtle text-secondary">
                                                    <i class="ri-draft-line me-1"></i>Draft
                                                </span>
                                            @elseif($asset->status_verifikasi === 'menunggu_verifikasi')
                                                <span class="badge bg-warning-subtle text-warning">
                                                    <i class="ri-time-line me-1"></i>Menunggu Verifikasi
                                                </span>
                                            @elseif($asset->status_verifikasi === 'disetujui')
                                                <span class="badge bg-success-subtle text-success">
                                                    <i class="ri-checkbox-circle-line me-1"></i>Disetujui
                                                </span>
                                            @elseif($asset->status_verifikasi === 'ditolak')
                                                <span class="badge bg-danger-subtle text-danger">
                                                    <i class="ri-close-circle-line me-1"></i>Ditolak
                                                </span>
                                            @endif
                                        </div>
                                        @if($asset->verifikator)
                                        <div class="col-md-6">
                                            <h6 class="text-muted fw-semibold">Diverifikasi Oleh</h6>
                                            <p class="mb-0">{{ $asset->verifikator->name }}</p>
                                        </div>
                                        @endif
                                        @if($asset->tanggal_verifikasi)
                                        <div class="col-md-6 mt-3">
                                            <h6 class="text-muted fw-semibold">Tanggal Verifikasi</h6>
                                            <p class="mb-0">{{ $asset->tanggal_verifikasi->format('d M Y H:i') }}</p>
                                        </div>
                                        @endif
                                        @if($asset->catatan_verifikasi)
                                        <div class="col-12 mt-3">
                                            <h6 class="text-muted fw-semibold">Catatan Verifikasi</h6>
                                            <div class="alert alert-{{ $asset->status_verifikasi === 'ditolak' ? 'danger' : 'info' }} mb-0">
                                                {{ $asset->catatan_verifikasi }}
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    @if(auth()->user()->role->nama === 'verifikator' && $asset->status_verifikasi === 'menunggu_verifikasi')
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-success" id="approveAssetBtn" data-asset-id="{{ $asset->id }}">
                                                    <i class="ri-checkbox-line me-1"></i>Setujui Asset
                                                </button>
                                                <button type="button" class="btn btn-danger" id="rejectAssetBtn" data-asset-id="{{ $asset->id }}">
                                                    <i class="ri-close-line me-1"></i>Tolak Asset
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Maintenance Information Section (Only for Asset Barang) -->
                        @if($asset->jenis_asset === 'barang')
                        <div class="mb-8">
                            <h5 class="mb-3">
                                <i class="bi bi-tools me-2"></i>Informasi Pemeliharaan
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Tanggal Pemeliharaan</h6>
                                    <p class="mb-0">
                                        {{ $asset->tanggal_pemeliharaan?->format('d F Y') ?? '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Periode Pemeliharaan</h6>
                                    <p class="mb-0">
                                        @if($asset->periode_pemeliharaan)
                                        <span class="badge bg-info-subtle text-info-emphasis fs-6">
                                            {{ $asset->periode_pemeliharaan }} Bulan
                                        </span>
                                        @else
                                        -
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @if($asset->assetBarang?->keterangan)
                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="text-muted fw-semibold">Catatan Pemeliharaan</h6>
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $asset->assetBarang->keterangan }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <!-- System Information Section -->
                        <div class="mb-3">
                            <h5 class=" mb-3">
                                <i class="bi bi-clock-history me-2"></i>Informasi Sistem
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Dibuat Pada</h6>
                                    <p class="mb-0">
                                        <!-- <i class="bi bi-calendar-plus me-1 text-muted"></i> -->
                                        {{ $asset->created_at->format('d F Y H:i') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-semibold">Terakhir Diperbarui</h6>
                                    <p class="mb-0">
                                        <!-- <i class="bi bi-calendar-check me-1 text-muted"></i> -->
                                        {{ $asset->updated_at->format('d F Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Links Section -->
                        @if($asset->lampiran_link)
                        <div class="mb-3">
                            <h5 class="mb-3">
                                <i class="bi bi-link-45deg me-2"></i>Link Tambahan
                            </h5>
                            <div class="d-flex align-items-center p-3 rounded">
                                <i class="bi bi-globe2 me-3 text-primary fs-4"></i>
                                <div class="flex-grow-1">
                                    <small class="text-muted">{{ $asset->lampiran_link }}</small>
                                </div>
                                <a href="{{ $asset->lampiran_link }}" 
                                   target="_blank" 
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka Link
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Attachment Section -->
                    <div class="col-md-4">
                        <div class="sticky-top" style="top: 20px; z-index: 1;">
                            <!-- QR Code Section -->
                            <div class="card shadow-sm border-0 mb-3" style="position: relative; z-index: 1;">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="bi bi-qr-code me-2"></i>QR Code Asset
                                    </h6>
                                </div>
                                <div class="card-body text-center p-4">
                                    <div class="mb-3 p-3 bg-light rounded d-flex justify-content-center">
                                        {!! $asset->generateQRCode(5) !!}
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted d-block">Asset ID</small>
                                        <strong class="fs-5">{{ $asset->qr_code_number }}</strong>
                                    </div>
                                    <button onclick="printQRCode()" class="btn btn-outline-primary btn-sm mt-3">
                                        <i class="bi bi-printer me-1"></i>Cetak QR Code
                                    </button>
                                </div>
                            </div>

                            @if($asset->lampiran_file)
                            <div class="card shadow-sm border-0" style="position: relative; z-index: 1;">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="ri-attachment-line"></i> Lampiran File
                                    </h6>
                                </div>
                                <div class="card-body text-center p-4">
                                    @php
                                        $fileExtension = pathinfo($asset->lampiran_file, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
                                        $fileName = basename($asset->lampiran_file);
                                        
                                        // Helper function for file size formatting
                                        $formatBytes = function($size, $precision = 2) {
                                            if ($size > 0) {
                                                $size = (int) $size;
                                                $base = log($size) / log(1024);
                                                $suffixes = array(' bytes', ' KB', ' MB', ' GB', ' TB');
                                                return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
                                            } else {
                                                return $size;
                                            }
                                        };
                                        
                                        $fileSize = file_exists(storage_path('app/public/' . $asset->lampiran_file)) 
                                                  ? $formatBytes(filesize(storage_path('app/public/' . $asset->lampiran_file))) 
                                                  : 'N/A';
                                    @endphp
                                    
                                    @if($isImage)
                                        <div class="position-relative mb-3">
                                            <img src="{{ asset('storage/' . $asset->lampiran_file) }}" 
                                                 alt="Asset Image" 
                                                 class="img-fluid rounded shadow" 
                                                 style="max-height: 250px; width: 100%; object-fit: cover;">
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge bg-dark bg-opacity-75">
                                                    {{ strtoupper($fileExtension) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            @php
                                                $fileIcon = match(strtolower($fileExtension)) {
                                                    'pdf' => 'bi-file-earmark-pdf text-danger',
                                                    'doc', 'docx' => 'bi-file-earmark-word text-primary',
                                                    'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
                                                    'ppt', 'pptx' => 'bi-file-earmark-ppt text-warning',
                                                    'zip', 'rar' => 'bi-file-earmark-zip text-info',
                                                    default => 'bi-file-earmark text-muted'
                                                };
                                            @endphp
                                            <i class="bi {{ $fileIcon }}" style="font-size: 4rem;"></i>
                                        </div>
                                        <h6 class="text-muted mb-0">{{ strtoupper($fileExtension) }} File</h6>
                                    @endif
                                    
                                    <div class="mt-3 p-2 bg-light rounded">
                                        <small class="text-muted d-block">
                                            <strong>Nama File:</strong><br>
                                            {{ $fileName }}
                                        </small>
                                        @if(isset($fileSize))
                                        <small class="text-muted d-block mt-1">
                                            <strong>Ukuran:</strong> {{ $fileSize }}
                                        </small>
                                        @endif
                                    </div>
                                    
                                    <div class="d-grid gap-2 mt-3">
                                        <a href="{{ asset('storage/' . $asset->lampiran_file) }}" 
                                           target="_blank" 
                                           class="btn btn-primary">
                                            <i class="bi bi-eye me-2"></i>Lihat File
                                        </a>
                                        <a href="{{ asset('storage/' . $asset->lampiran_file) }}" 
                                           download 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-download me-2"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="card shadow-sm border-0" style="position: relative; z-index: 1;">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="ri-attachment-line"></i> Lampiran File
                                    </h6>
                                </div>
                                <div class="card-body text-center p-5">
                                    <i class="bi bi-file-earmark-x text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada lampiran file</p>
                                    <small class="text-muted">File belum diupload untuk asset ini</small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

<!-- Reject Asset Modal - SPRINT-2 -->
<div class="modal fade" id="rejectAssetModal" tabindex="-1" aria-labelledby="rejectAssetModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectAssetModalLabel">Tolak Asset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectAssetForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Anda akan menolak asset: <strong id="rejectAssetName"></strong></p>
                    <div class="mb-3">
                        <label for="catatan_verifikasi" class="form-label">Catatan Penolakan (Opsional)</label>
                        <textarea class="form-control" id="catatan_verifikasi" name="catatan_verifikasi" 
                                  rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="ri-close-line me-1"></i>Tolak Asset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        showToast('Link berhasil disalin!', 'success');
    }, function(err) {
        console.error('Could not copy text: ', err);
        showToast('Gagal menyalin link', 'error');
    });
}

function showToast(message, type) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 250px;';
    toast.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 3000);
}

function printQRCode() {
    const qrcodeContent = document.querySelector('.card-body .bg-light').innerHTML;
    const qrcodeNumber = '{{ $asset->qr_code_number }}';
    const assetName = '{{ $asset->nama_asset }}';
    const kodeBMD = '{{ $asset->kode_bmd }}';
    
    const printWindow = window.open('', '', 'width=600,height=600');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print QR Code - ${assetName}</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    margin: 0;
                    padding: 20px;
                }
                .qrcode-container {
                    text-align: center;
                    padding: 20px;
                    border: 2px solid #000;
                    border-radius: 8px;
                    max-width: 400px;
                }
                .qrcode-svg {
                    margin: 20px auto;
                    display: flex;
                    justify-content: center;
                }
                .qrcode-svg svg {
                    width: 200px !important;
                    height: 200px !important;
                }
                .qrcode-number {
                    font-size: 20px;
                    font-weight: bold;
                    margin: 10px 0;
                }
                .asset-name {
                    font-size: 14px;
                    color: #333;
                    margin-top: 10px;
                    font-weight: 600;
                }
                .kode-bmd {
                    font-size: 12px;
                    color: #666;
                    margin-top: 5px;
                }
                @media print {
                    body {
                        padding: 0;
                    }
                }
            </style>
        </head>
        <body>
            <div class="qrcode-container">
                <div class="qrcode-svg">${qrcodeContent}</div>
                <div class="qrcode-number">ID: ${qrcodeNumber}</div>
                <div class="asset-name">${assetName}</div>
                ${kodeBMD ? `<div class="kode-bmd">Kode BMD: ${kodeBMD}</div>` : ''}
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Print styles
window.addEventListener('beforeprint', function() {
    document.body.classList.add('printing');
});

window.addEventListener('afterprint', function() {
    document.body.classList.remove('printing');
});

// Map rendering
document.addEventListener('DOMContentLoaded', function() {
    const mapElement = document.getElementById('map');
    if (mapElement) {
        const lat = parseFloat(mapElement.dataset.lat);
        const lng = parseFloat(mapElement.dataset.lng);
        const locationName = mapElement.dataset.name;
        
        if (!isNaN(lat) && !isNaN(lng)) {
            try {
                const map = L.map('map').setView([lat, lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);
                L.marker([lat, lng]).addTo(map)
                    .bindPopup(locationName)
                    .openPopup();
                
                // Refresh map size after a short delay
                setTimeout(function() {
                    map.invalidateSize();
                }, 100);
            } catch (error) {
                console.error('Error initializing map:', error);
            }
        }
    }
});

// Handle approve asset button
const approveAssetBtn = document.getElementById('approveAssetBtn');
if (approveAssetBtn) {
    approveAssetBtn.addEventListener('click', function() {
        const assetId = this.dataset.assetId;
        if (confirm('Apakah Anda yakin ingin menyetujui asset ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/asset/${assetId}/approve`;
            form.innerHTML = `@csrf`;
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Handle reject asset button
const rejectAssetBtn = document.getElementById('rejectAssetBtn');
if (rejectAssetBtn) {
    rejectAssetBtn.addEventListener('click', function() {
        const assetId = this.dataset.assetId;
        const catatan = prompt('Masukkan catatan penolakan:');
        if (catatan) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/asset/${assetId}/reject`;
            form.innerHTML = `
                @csrf
                <input type="hidden" name="catatan_verifikasi" value="${catatan}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// SPRINT-2: Handle reject asset buttons (in table and show page)
document.addEventListener('click', function(e) {
    if (e.target.closest('.reject-asset-btn')) {
        e.preventDefault();
        const btn = e.target.closest('.reject-asset-btn');
        const assetId = btn.dataset.assetId;
        const assetName = btn.dataset.assetName;
        
        // Set modal content
        document.getElementById('rejectAssetName').textContent = assetName;
        document.getElementById('rejectAssetForm').action = `/asset/${assetId}/reject`;
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('rejectAssetModal'));
        modal.show();
    }
});
</script>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

<style>
@media print {
    .btn, .card-header, nav, .sidebar, .no-print {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .col-md-4 {
        display: none !important;
    }
    
    .col-md-8 {
        width: 100% !important;
        max-width: 100% !important;
    }
    
    body {
        font-size: 12px;
        line-height: 1.4;
    }
    
    h5 {
        font-size: 16px;
        margin-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 5px;
    }
}

/* Sticky sidebar with proper z-index */
.sticky-top {
    position: -webkit-sticky;
    position: sticky;
    z-index: 1; /* Same as parent, below header */
}

/* Card z-index to prevent overlapping with header */
.sticky-top .card {
    position: relative;
    z-index: 1; /* Same as sticky-top, maintains stacking context */
}

/* Ensure header has higher z-index (usually in main layout) */
/* Header typically has z-index: 1000 or higher */
</style>

<!-- Modal Form Pemeliharaan - SPRINT-2 -->
@if($canMaintenance && $asset->status === 'pemeliharaan')
<div class="modal fade" id="maintenanceModal" tabindex="-1" aria-labelledby="maintenanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('assets.maintenance.complete', $asset->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="maintenanceModalLabel">
                        <i class="ri-checkbox-circle-line me-2"></i>Form Penyelesaian Pemeliharaan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="ri-information-line me-2"></i>
                        Sesuai requirement: <strong>Seluruh data sebelumnya dapat diupdate</strong>, kemudian tambahkan keterangan, harga pemeliharaan, dan bukti pemeliharaan.
                        Jika belum klik submit, status tetap pemeliharaan.
                    </div>

                    <!-- Data Asset yang dapat diupdate -->
                    <h6 class="border-bottom pb-2 mb-3">Data Asset (Opsional Update)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama_asset" class="form-label">Nama Asset</label>
                            <input type="text" class="form-control" id="nama_asset" name="nama_asset" 
                                   value="{{ old('nama_asset', $asset->nama_asset) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="kode_bmd" class="form-label">Kode BMD</label>
                            <input type="text" class="form-control" id="kode_bmd" name="kode_bmd" 
                                   value="{{ old('kode_bmd', $asset->kode_bmd) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="nomor_seri" class="form-label">Nomor Seri</label>
                            <input type="text" class="form-control" id="nomor_seri" name="nomor_seri" 
                                   value="{{ old('nomor_seri', $asset->nomor_seri) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="ti" {{ $asset->kategori === 'ti' ? 'selected' : '' }}>TI</option>
                                <option value="non-ti" {{ $asset->kategori === 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan</label>
                            <select class="form-select" id="periode_pemeliharaan" name="periode_pemeliharaan">
                                <option value="3" {{ $asset->periode_pemeliharaan === '3' ? 'selected' : '' }}>3 Bulan</option>
                                <option value="6" {{ $asset->periode_pemeliharaan === '6' ? 'selected' : '' }}>6 Bulan</option>
                                <option value="12" {{ $asset->periode_pemeliharaan === '12' ? 'selected' : '' }}>12 Bulan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Data Pemeliharaan (Wajib) -->
                    <h6 class="border-bottom pb-2 mb-3 text-danger">Data Pemeliharaan (Wajib diisi) <span class="text-danger">*</span></h6>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="keterangan_pemeliharaan" class="form-label">Keterangan Pemeliharaan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('keterangan_pemeliharaan') is-invalid @enderror" 
                                      id="keterangan_pemeliharaan" name="keterangan_pemeliharaan" rows="4" required>{{ old('keterangan_pemeliharaan', $asset->keterangan_pemeliharaan) }}</textarea>
                            <div class="form-text">Jelaskan detail pemeliharaan yang dilakukan, kondisi asset setelah pemeliharaan, dll.</div>
                            @error('keterangan_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="harga_pemeliharaan" class="form-label">Harga Pemeliharaan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga_pemeliharaan') is-invalid @enderror" 
                                   id="harga_pemeliharaan" name="harga_pemeliharaan" min="0" step="0.01" 
                                   value="{{ old('harga_pemeliharaan', $asset->harga_pemeliharaan) }}" required>
                            @error('harga_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="bukti_pemeliharaan" class="form-label">Bukti Pemeliharaan (File)</label>
                            <input type="file" class="form-control @error('bukti_pemeliharaan') is-invalid @enderror" 
                                   id="bukti_pemeliharaan" name="bukti_pemeliharaan" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text">Format: JPG, PNG, PDF. Maksimal 5MB.</div>
                            @if($asset->bukti_pemeliharaan)
                                <div class="mt-2">
                                    <small class="text-muted">File saat ini: 
                                        <a href="{{ Storage::url($asset->bukti_pemeliharaan) }}" target="_blank">
                                            {{ basename($asset->bukti_pemeliharaan) }}
                                        </a>
                                    </small>
                                </div>
                            @endif
                            @error('bukti_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($asset->hasChildren())
                        <div class="alert alert-warning mt-3">
                            <i class="ri-alert-line me-2"></i>
                            Asset ini memiliki <strong>{{ $asset->children()->count() }} child asset</strong>. 
                            Ketika pemeliharaan selesai, semua child asset juga akan kembali aktif dan jadwal pemeliharaan mereka akan diperbarui.
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="ri-checkbox-circle-line me-1"></i>Submit & Selesaikan Pemeliharaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection