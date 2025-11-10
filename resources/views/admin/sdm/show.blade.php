@extends('partials.layouts.master')

@section('title', 'Detail SDM | Arise Digital App')

@section('title-sub', 'SDM Management')
@section('pagetitle', 'Detail SDM')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Detail SDM</h5>
                <div>
                    @if(in_array(auth()->user()->role->name, ['opd', 'diskominfo']))
                    <a href="{{ route('sdm.edit', $sdm->sdm_id) }}" class="btn btn-primary me-2">
                        <i class="ri-pencil-line me-1"></i>Edit
                    </a>
                    @endif
                    <a href="{{ route('sdm.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Informasi Dasar -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-user-line me-2"></i>Informasi Dasar</h6>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Nama Lengkap</label>
                    <p class="fw-semibold mb-0">{{ $sdm->nama_sdm }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">NIP</label>
                    <p class="fw-semibold mb-0">{{ $sdm->nip ?: 'Non-ASN' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Jabatan</label>
                    <p class="fw-semibold mb-0">{{ $sdm->jabatan }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Unit Kerja</label>
                    <p class="fw-semibold mb-0">{{ $sdm->unit_kerja }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Dinas</label>
                    <p class="fw-semibold mb-0">{{ $sdm->dinas->name ?? '-' }}</p>
                </div>
            </div>

            <hr>

            <!-- Status dan Pendidikan -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-file-list-line me-2"></i>Status & Pendidikan</h6>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Status Kepegawaian</label>
                    <p class="mb-0">
                        @php
                            $statusClass = match($sdm->status_kepegawaian) {
                                'ASN' => 'success',
                                'Non-ASN' => 'info',
                                'Kontrak' => 'warning',
                                'Magang' => 'secondary',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }}">{{ $sdm->status_kepegawaian }}</span>
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Tingkat Pendidikan</label>
                    <p class="fw-semibold mb-0">{{ $sdm->tingkat_pendidikan }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Pengalaman Kerja</label>
                    <p class="fw-semibold mb-0">{{ $sdm->pengalaman_kerja }} tahun</p>
                </div>
            </div>

            <hr>

            <!-- Kompetensi & Sertifikasi -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-award-line me-2"></i>Kompetensi & Sertifikasi</h6>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Kompetensi</label>
                    <p class="mb-0">{{ $sdm->kompetensi ?: '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Sertifikasi</label>
                    <p class="mb-0">{{ $sdm->sertifikasi ?: '-' }}</p>
                </div>
            </div>

            <hr>

            <!-- Status Sistem -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-settings-line me-2"></i>Status Sistem</h6>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Peran Sistem</label>
                    <p class="fw-semibold mb-0">{{ $sdm->peran_sistem }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Tingkat Risiko</label>
                    <p class="mb-0">
                        @php
                            $risikoClass = match($sdm->tingkat_risiko_sdm) {
                                'High' => 'danger',
                                'Medium' => 'warning',
                                'Low' => 'success',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $risikoClass }}">{{ $sdm->tingkat_risiko_sdm }}</span>
                    </p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Status SDM</label>
                    <p class="mb-0">
                        @php
                            $statusSdmClass = match($sdm->status_sdm) {
                                'Aktif' => 'success',
                                'Tidak Aktif' => 'danger',
                                'Mutasi' => 'warning',
                                'Pensiun' => 'secondary',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusSdmClass }}">{{ $sdm->status_sdm }}</span>
                    </p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Tanggal Bergabung</label>
                    <p class="fw-semibold mb-0">{{ $sdm->tanggal_bergabung->format('d M Y') }}</p>
                </div>
            </div>

            <hr>

            <!-- Asset -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-briefcase-line me-2"></i>Asset Yang Dipegang</h6>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Asset</label>
                    @if($sdm->assetParent)
                        <p class="mb-0">
                            <a href="{{ route('assets.show', $sdm->assetParent->id) }}" class="text-decoration-none">
                                {{ $sdm->assetParent->nama_aset }} - {{ $sdm->assetParent->kode_bmd }}
                            </a>
                        </p>
                    @else
                        <p class="text-muted mb-0">Tidak memegang asset</p>
                    @endif
                </div>
            </div>

            <hr>

            <!-- Metadata -->
            <div class="row">
                <div class="col-12">
                    <h6 class="text-primary mb-3"><i class="ri-information-line me-2"></i>Informasi Sistem</h6>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Dibuat Oleh</label>
                    <p class="mb-0">{{ $sdm->creator->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Dibuat Pada</label>
                    <p class="mb-0">{{ $sdm->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Diupdate Oleh</label>
                    <p class="mb-0">{{ $sdm->updater->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="text-muted small">Diupdate Pada</label>
                    <p class="mb-0">{{ $sdm->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
@endsection
