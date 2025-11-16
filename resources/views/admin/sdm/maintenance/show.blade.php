@extends('partials.layouts.master')

@section('title', 'Pemeliharaan Asset SDM | Arise Digital App')

@section('title-sub', 'Pemeliharaan Asset SDM')
@section('pagetitle', 'Form Pemeliharaan Asset SDM')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
<style>
    .info-row {
        border-bottom: 1px solid #f0f0f0;
        padding: 0.75rem 0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .sertifikat-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .sertifikat-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Informasi Asset SDM -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0 text-white"><i class="ri-user-line me-2"></i>Informasi Asset SDM</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="45%" class="fw-bold">Nama Asset</td>
                            <td>{{ $assetSdm->asset->nama_aset ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">NIP</td>
                            <td>{{ $assetSdm->nip ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jabatan</td>
                            <td>{{ $assetSdm->jabatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Unit Kerja</td>
                            <td>{{ $assetSdm->unitKerja->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Maintenance Terakhir</td>
                            <td>
                                @if($assetSdm->last_maintenance_date)
                                    <span class="badge bg-success">{{ $assetSdm->last_maintenance_date->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-warning">Belum Pernah</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Maintenance Berikutnya</td>
                            <td>
                                @if($assetSdm->next_maintenance_date)
                                    <span class="badge bg-info">{{ $assetSdm->next_maintenance_date->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-secondary">Belum Dijadwalkan</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Catatan</td>
                            <td>{{ $assetSdm->catatan ?? '-' }}</td>
                        </tr>
                    </table>

                    <hr>

                    <!-- Form Update Data -->
                    <h6 class="text-primary mb-3">Update Data Asset SDM</h6>
                    <form action="{{ route('sdm.maintenance.update-data', $assetSdm->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" 
                                   id="nip" name="nip" value="{{ old('nip', $assetSdm->nip) }}">
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" 
                                   id="jabatan" name="jabatan" value="{{ old('jabatan', $assetSdm->jabatan) }}">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3">{{ old('catatan', $assetSdm->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Update Data & Tandai Maintenance
                            </button>
                            <a href="{{ route('sdm.maintenance.index') }}" class="btn btn-outline-secondary">
                                <i class="ri-arrow-left-line me-1"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Manajemen Sertifikat -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-white"><i class="ri-file-list-line me-2"></i>Daftar Sertifikat Kompetensi</h6>
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#uploadSertifikatModal">
                            <i class="ri-upload-line me-1"></i>Upload Sertifikat
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($assetSdm->sertifikats->count() > 0)
                        @foreach($assetSdm->sertifikats as $sertifikat)
                            <div class="sertifikat-card">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-2">{{ $sertifikat->nama }}</h6>
                                        <p class="mb-1">
                                            <span class="badge bg-info">{{ $sertifikat->kompetensi->nama }}</span>
                                        </p>
                                        <small class="text-muted">
                                            <i class="ri-calendar-line"></i> {{ $sertifikat->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        @if($sertifikat->lampiran)
                                            <a href="{{ route('sdm.maintenance.download-sertifikat', [$assetSdm->id, $sertifikat->id]) }}" 
                                               class="btn btn-sm btn-outline-primary mb-1" target="_blank">
                                                <i class="ri-download-line"></i> Download
                                            </a>
                                        @endif
                                        <button class="btn btn-sm btn-outline-danger mb-1" 
                                                onclick="confirmDelete({{ $assetSdm->id }}, {{ $sertifikat->id }})">
                                            <i class="ri-delete-bin-line"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <i class="ri-file-list-line" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Belum ada sertifikat yang diupload</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadSertifikatModal">
                                <i class="ri-upload-line me-1"></i>Upload Sertifikat Pertama
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Upload Sertifikat -->
<div class="modal fade" id="uploadSertifikatModal" tabindex="-1" aria-labelledby="uploadSertifikatModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadSertifikatModalLabel">Upload Sertifikat Kompetensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('sdm.maintenance.upload-sertifikat', $assetSdm->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Sertifikat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kompetensi_id" class="form-label">Jenis Kompetensi <span class="text-danger">*</span></label>
                        <select class="form-select @error('kompetensi_id') is-invalid @enderror" 
                                id="kompetensi_id" name="kompetensi_id" required>
                            <option value="">-- Pilih Kompetensi --</option>
                            @foreach($kompetensis as $kompetensi)
                                <option value="{{ $kompetensi->id }}" {{ old('kompetensi_id') == $kompetensi->id ? 'selected' : '' }}>
                                    {{ $kompetensi->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kompetensi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Upload File Sertifikat <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('lampiran') is-invalid @enderror" 
                               id="lampiran" name="lampiran" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Format: PDF, DOC, DOCX, JPG, JPEG, PNG (Max: 2MB)</small>
                        @error('lampiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-upload-line me-1"></i>Upload Sertifikat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form Delete (Hidden) -->
<form id="deleteSertifikatForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
<script>
// Initialize Choices.js for better select dropdown
document.addEventListener('DOMContentLoaded', function() {
    const kompetensiSelect = document.getElementById('kompetensi_id');
    if (kompetensiSelect) {
        new Choices(kompetensiSelect, {
            searchEnabled: true,
            itemSelectText: 'Pilih',
            noResultsText: 'Tidak ada hasil',
            noChoicesText: 'Tidak ada pilihan',
        });
    }
});

function confirmDelete(assetSdmId, sertifikatId) {
    Swal.fire({
        title: 'Hapus Sertifikat?',
        text: "Sertifikat yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteSertifikatForm');
            form.action = `/sdm/maintenance/${assetSdmId}/sertifikat/${sertifikatId}`;
            form.submit();
        }
    });
}

// Auto close alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>
@endpush
