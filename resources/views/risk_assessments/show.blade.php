@extends('partials.layouts.master')

@section('title', 'Detail Penilaian Risiko')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Detail Penilaian Risiko</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('risk-assessments.index') }}">Penilaian Risiko</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">{{ $riskAssessment->judul_risiko }}</h5>
                        <div>
                            {!! $riskAssessment->status_badge !!}
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Basic Info -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">Informasi Dasar</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Dinas</label>
                                <div class="fw-medium">{{ $riskAssessment->dinas->nama ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Dibuat Oleh</label>
                                <div class="fw-medium">{{ $riskAssessment->user->name ?? 'N/A' }}</div>
                            </div>
                        </div>
                        @if($riskAssessment->asset)
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small mb-1">Asset Terkait</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-medium">{{ $riskAssessment->asset->nama_asset }}</div>
                                            <small class="text-muted">Kode BMD: {{ $riskAssessment->asset->kode_bmd }}</small>
                                        </div>
                                        <a href="{{ route('asset-barang.show', $riskAssessment->asset->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           target="_blank">
                                            <i class="ri-external-link-line me-1"></i>Lihat Asset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small mb-1">Deskripsi Risiko</label>
                                <div class="border rounded p-3 bg-light">{{ $riskAssessment->deskripsi_risiko }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Risk Analysis -->
                    <hr>
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">Analisis Risiko</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small mb-1">Area Dampak</label>
                                <div class="fw-medium">{{ $riskAssessment->areaDampak->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small mb-1">Level Kemungkinan</label>
                                <div class="fw-medium">
                                    {{ $riskAssessment->levelKemungkinan->name ?? 'N/A' }}
                                    @if($riskAssessment->levelKemungkinan)
                                        <span class="badge bg-secondary-subtle text-secondary ms-1">
                                            {{ $riskAssessment->levelKemungkinan->value }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small mb-1">Level Dampak</label>
                                <div class="fw-medium">
                                    {{ $riskAssessment->levelDampak->name ?? 'N/A' }}
                                    @if($riskAssessment->levelDampak)
                                        <span class="badge bg-secondary-subtle text-secondary ms-1">
                                            {{ $riskAssessment->levelDampak->value }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Besaran Risiko</label>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary fs-5">
                                        {{ $riskAssessment->besaran_risiko ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Kategori Risiko</label>
                                <div>{!! $riskAssessment->kategori_risiko_badge !!}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Risk Details -->
                    @if($riskAssessment->penyebab_risiko || $riskAssessment->dampak_risiko)
                    <hr>
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">Detail Risiko</h6>
                        @if($riskAssessment->penyebab_risiko)
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Penyebab Risiko</label>
                            <div class="border rounded p-3 bg-light">{{ $riskAssessment->penyebab_risiko }}</div>
                        </div>
                        @endif
                        @if($riskAssessment->dampak_risiko)
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Dampak Risiko</label>
                            <div class="border rounded p-3 bg-light">{{ $riskAssessment->dampak_risiko }}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Mitigation Plan -->
                    @if($riskAssessment->mitigasi_risiko || $riskAssessment->rencana_tindak_lanjut)
                    <hr>
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">Mitigasi & Rencana Tindak Lanjut</h6>
                        @if($riskAssessment->mitigasi_risiko)
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Strategi Mitigasi Risiko</label>
                            <div class="border rounded p-3 bg-light">{{ $riskAssessment->mitigasi_risiko }}</div>
                        </div>
                        @endif
                        @if($riskAssessment->rencana_tindak_lanjut)
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Rencana Tindak Lanjut</label>
                            <div class="border rounded p-3 bg-light">{{ $riskAssessment->rencana_tindak_lanjut }}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('risk-assessments.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Kembali
                        </a>
                        @if(Auth::user()->role->name === 'diskominfo')
                        <form action="{{ route('risk-assessments.destroy', $riskAssessment->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus penilaian risiko ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="ri-delete-bin-line me-1"></i>Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Informasi Tambahan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Penanggung Jawab (PIC)</label>
                        <div class="fw-medium">
                            @if($riskAssessment->pic)
                                <i class="ri-user-line me-1"></i>{{ $riskAssessment->pic->name }}
                                <div class="small text-muted">{{ $riskAssessment->pic->role->name ?? '' }}</div>
                            @else
                                <span class="text-muted">Belum ditentukan</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Target Penyelesaian</label>
                        <div class="fw-medium">
                            @if($riskAssessment->target_date)
                                <i class="ri-calendar-line me-1"></i>{{ $riskAssessment->target_date->format('d M Y') }}
                            @else
                                <span class="text-muted">Belum ditentukan</span>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Tanggal Dibuat</label>
                        <div class="fw-medium">
                            <i class="ri-calendar-line me-1"></i>{{ $riskAssessment->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Terakhir Diupdate</label>
                        <div class="fw-medium">
                            <i class="ri-calendar-line me-1"></i>{{ $riskAssessment->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
