@extends('partials.layouts.master')

@section('title', 'Detail Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Detail Asset SDM')

@section('content')
    <div class="container-fluid">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-check-line me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ri-error-warning-line me-2"></i>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Detail Asset SDM</h6>
                    <div class="btn-group">
                        @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                            <a href="{{ route('asset-sdm.edit', $assetSdm->id) }}" class="btn btn-warning">
                                <i class="ri-edit-line me-1"></i>Edit
                            </a>
                        @endif
                        <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Basic Information -->
                <h6 class="text-primary mb-3">Informasi Dasar Asset</h6>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Nama Asset</td>
                                <td class="text-capitalize">{{ $assetSdm->nama_asset }}</td>
                            </tr>

                            <tr>
                                <td class="fw-bold">Kategori</td>
                                <td class="text-uppercase">{{ $assetSdm->kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'aktif' => 'success',
                                            'non-aktif' => 'secondary',
                                            'dalam-perbaikan' => 'warning',
                                            'decommissioned' => 'danger',
                                            'disposed' => 'dark',
                                        ];
                                        $color = $statusColors[$assetSdm->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($assetSdm->status) }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Dinas</td>
                                <td>{{ $assetSdm->unitKerja->dinas->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Unit Kerja</td>
                                <td>{{ $assetSdm->unitKerja->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat</td>
                                <td>{{ $assetSdm->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Diupdate</td>
                                <td>{{ $assetSdm->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- SDM Information -->
                <hr>
                <h6 class="text-primary mb-3">Informasi SDM</h6>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">NIP</td>
                                <td>{{ $assetSdm->assetSdm->nip ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jabatan</td>
                                <td>{{ $assetSdm->assetSdm->jabatan->nama ?? '-' }}</td>
                            </tr>

                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Catatan</td>
                                <td>{{ $assetSdm->assetSdm->catatan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Maintenance & Sertifikat -->
                <hr>
                <h6 class="text-primary mb-3">Pemeliharaan & Sertifikat Kompetensi</h6>

                <!-- Maintenance Schedule Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-start border-4 border-info">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">Pemeliharaan Terakhir</h6>
                                <p class="card-text fs-5 mb-0">
                                    @if ($assetSdm->assetSdm && $assetSdm->assetSdm->last_maintenance_date)
                                        {{ \Carbon\Carbon::parse($assetSdm->assetSdm->last_maintenance_date)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-start border-4 border-warning">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">Pemeliharaan Berikutnya</h6>
                                <p class="card-text fs-5 mb-0">
                                    @if ($assetSdm->assetSdm && $assetSdm->assetSdm->next_maintenance_date)
                                        {{ \Carbon\Carbon::parse($assetSdm->assetSdm->next_maintenance_date)->format('d M Y') }}
                                        @if (\Carbon\Carbon::parse($assetSdm->assetSdm->next_maintenance_date)->isPast())
                                            <span class="badge bg-danger ms-2">Terlambat</span>
                                        @endif
                                    @else
                                        <span class="text-muted">Belum dijadwalkan</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Action Button -->
                @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                    @if ($assetSdm->status === 'aktif')
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="ri-tools-line me-2"></i>
                                    <strong>Asset dalam kondisi Aktif</strong>
                                    <p class="mb-0 mt-2">Untuk melakukan pemeliharaan SDM, ubah status asset menjadi "Dalam
                                        Perbaikan" terlebih dahulu.</p>
                                </div>
                                <form action="{{ route('asset-sdm.update', $assetSdm->id) }}" method="POST" class="ms-3"
                                    id="maintenanceForm">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_only" value="1">
                                    <input type="hidden" name="status" value="pemeliharaan">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="ri-tools-fill me-1"></i>Mulai Pemeliharaan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @elseif($assetSdm->status === 'pemeliharaan')
                        <div class="alert alert-warning mb-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="ri-alert-line me-2"></i>
                                    <strong>Asset dalam Mode Pemeliharaan</strong>
                                    <p class="mb-0 mt-2">Silakan upload sertifikat kompetensi. Setelah selesai, ubah status
                                        kembali ke "Aktif".</p>
                                </div>
                                <form action="{{ route('asset-sdm.update', $assetSdm->id) }}" method="POST"
                                    class="ms-3" id="completeMaintenanceForm">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_only" value="1">
                                    <input type="hidden" name="status" value="aktif">
                                    <button type="submit" class="btn btn-success">
                                        <i class="ri-checkbox-circle-line me-1"></i>Selesai Pemeliharaan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Upload Sertifikat Form -->
                @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']) && $assetSdm->status === 'pemeliharaan')
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="ri-upload-2-line me-1"></i>Upload Sertifikat Kompetensi
                            </h6>
                            <form action="{{ route('asset-sdm.upload-sertifikat', $assetSdm->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="kompetensi_id" class="form-label">Jenis Kompetensi <span
                                                    class="text-danger">*</span></label>
                                            <select name="kompetensi_id" id="kompetensi_id"
                                                class="form-select @error('kompetensi_id') is-invalid @enderror" required>
                                                <option value="">Pilih Kompetensi</option>
                                                @foreach ($kompetensis as $kompetensi)
                                                    <option value="{{ $kompetensi->id }}">{{ $kompetensi->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('kompetensi_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Sertifikat <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="nama" id="nama"
                                                class="form-control @error('nama') is-invalid @enderror"
                                                placeholder="Contoh: Sertifikat Cisco CCNA 2024" required>
                                            @error('nama')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="lampiran" class="form-label">File Sertifikat <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" name="lampiran" id="lampiran"
                                                class="form-control @error('lampiran') is-invalid @enderror"
                                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">Max 2MB (PDF, DOC, DOCX, JPG, PNG)</small>
                                            @error('lampiran')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-upload-line me-1"></i>Upload Sertifikat
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Sertifikat List -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Daftar Sertifikat
                            ({{ $assetSdm->assetSdm && $assetSdm->assetSdm->sertifikat ? $assetSdm->assetSdm->sertifikat->count() : 0 }})
                        </h6>
                    </div>
                    <div class="card-body">
                        @if ($assetSdm->assetSdm && $assetSdm->assetSdm->sertifikat && $assetSdm->assetSdm->sertifikat->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="25%">Nama Sertifikat</th>
                                            <th width="20%">Jenis Kompetensi</th>
                                            <th width="20%">Deskripsi Kompetensi</th>
                                            <th width="15%">Tanggal Upload</th>
                                            <th width="15%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assetSdm->assetSdm->sertifikat as $index => $sertifikat)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <strong>{{ $sertifikat->nama }}</strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $sertifikat->kompetensi->nama }}</span>
                                                </td>
                                                <td>
                                                    <small
                                                        class="text-muted">{{ Str::limit($sertifikat->kompetensi->deskripsi, 50) }}</small>
                                                </td>
                                                <td>
                                                    <small>{{ $sertifikat->created_at->format('d M Y H:i') }}</small>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('asset-sdm.download-sertifikat', [$assetSdm->id, $sertifikat->id]) }}"
                                                            class="btn btn-outline-primary" title="Download">
                                                            <i class="ri-download-line"></i>
                                                        </a>
                                                        @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                                            <form
                                                                action="{{ route('asset-sdm.delete-sertifikat', [$assetSdm->id, $sertifikat->id]) }}"
                                                                method="POST" class="d-inline"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger"
                                                                    title="Hapus">
                                                                    <i class="ri-delete-bin-line"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="ri-file-list-3-line fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Belum ada sertifikat yang diupload</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Identifikasi Risiko Section -->
                <hr>
                <h6 class="text-primary mb-3">
                    <i class="ri-shield-check-line me-2"></i>Identifikasi Risiko
                </h6>
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Daftar Risiko Asset
                            ({{ $assetSdm->risikoPenilaians ? $assetSdm->risikoPenilaians->count() : 0 }})
                        </h6>
                    </div>
                    <div class="card-body">
                        @if ($assetSdm->risikoPenilaians && $assetSdm->risikoPenilaians->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="15%">Kategori Risiko</th>
                                            <th width="20%">Kejadian</th>
                                            <th width="20%">Penyebab</th>
                                            <th width="12%">Area Dampak</th>
                                            <th width="10%">Level Dampak</th>
                                            <th width="10%">Level Kemungkinan</th>
                                            <th width="8%" class="text-center">Besaran Risiko</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assetSdm->risikoPenilaians as $index => $risiko)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $risiko->kategoriRisiko->nama ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <small>{{ Str::limit($risiko->kejadian, 50) }}</small>
                                                </td>
                                                <td>
                                                    <small>{{ Str::limit($risiko->penyebab, 50) }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $risiko->areaDampak->nama ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-warning text-dark">{{ $risiko->levelDampak->nama ?? '-' }}</span>
                                                    <small class="d-block text-muted">({{ $risiko->levelDampak->nilai ?? 0 }})</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-warning text-dark">{{ $risiko->levelKemungkinan->nama ?? '-' }}</span>
                                                    <small class="d-block text-muted">({{ $risiko->levelKemungkinan->nilai ?? 0 }})</small>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $besaran = ($risiko->levelDampak->nilai ?? 0) * ($risiko->levelKemungkinan->nilai ?? 0);
                                                        if ($besaran <= 4) {
                                                            $kategori = 'Sangat Rendah';
                                                            $bgColor = 'success';
                                                        } elseif ($besaran <= 8) {
                                                            $kategori = 'Rendah';
                                                            $bgColor = 'info';
                                                        } elseif ($besaran <= 12) {
                                                            $kategori = 'Sedang';
                                                            $bgColor = 'warning';
                                                        } elseif ($besaran <= 16) {
                                                            $kategori = 'Tinggi';
                                                            $bgColor = 'danger';
                                                        } else {
                                                            $kategori = 'Sangat Tinggi';
                                                            $bgColor = 'danger';
                                                        }
                                                    @endphp
                                                    <strong class="fs-5">{{ $besaran }}</strong>
                                                    <div>
                                                        <span class="badge bg-{{ $bgColor }}">{{ $kategori }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="ri-shield-line fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Belum ada identifikasi risiko untuk asset ini</p>
                                @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                    <a href="{{ route('asset-sdm.edit', $assetSdm->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="ri-add-line me-1"></i>Tambah Risiko di Halaman Edit
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Handle maintenance form submission with confirmation
                const maintenanceForm = document.getElementById('maintenanceForm');
                if (maintenanceForm) {
                    maintenanceForm.addEventListener('submit', function(e) {
                        if (!confirm('Ubah status ke Dalam Perbaikan untuk memulai pemeliharaan?')) {
                            e.preventDefault();
                            return false;
                        }
                    });
                }

                // Handle complete maintenance form submission with confirmation
                const completeForm = document.getElementById('completeMaintenanceForm');
                if (completeForm) {
                    completeForm.addEventListener('submit', function(e) {
                        if (!confirm('Selesaikan pemeliharaan dan ubah status kembali ke Aktif?')) {
                            e.preventDefault();
                            return false;
                        }
                    });
                }
            });
        </script>
    @endpush

@endsection
