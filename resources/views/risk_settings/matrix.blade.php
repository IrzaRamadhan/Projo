@extends('partials.layouts.master')

@section('title', 'Matriks Risiko SPBE')

@push('css')
<style>
    .matrix-cell {
        min-width: 80px;
        min-height: 80px;
        text-align: center;
        vertical-align: middle;
    }
    .risk-low { background-color: #86efac !important; }
    .risk-medium { background-color: #fde047 !important; }
    .risk-high { background-color: #fdba74 !important; }
    .risk-very-high { background-color: #fca5a5 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Matriks Risiko SPBE</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('risk-settings.index') }}">Konfigurasi Risiko</a></li>
                        <li class="breadcrumb-item active">Matriks Risiko</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="ri-information-line me-2"></i>
        <strong>Mode Lihat Saja:</strong> Anda melihat matriks risiko dalam mode read-only. 
        Hanya Diskominfo yang dapat mengubah konfigurasi matriks.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-grid-line me-2"></i>Matriks Risiko 5x5
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="align-middle bg-light">
                                        <div class="text-info fw-semibold">Level Kemungkinan</div>
                                        <div class="text-muted small">↓</div>
                                    </th>
                                    <th colspan="5" class="bg-light">
                                        <div class="text-danger fw-semibold">Level Dampak →</div>
                                    </th>
                                </tr>
                                <tr>
                                    @for($i = 1; $i <= 5; $i++)
                                    <th class="bg-light">{{ $i }}</th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $getRiskClass = function($besaran) {
                                        if ($besaran >= 1 && $besaran <= 6) return 'risk-low';
                                        if ($besaran >= 7 && $besaran <= 12) return 'risk-medium';
                                        if ($besaran >= 13 && $besaran <= 20) return 'risk-high';
                                        if ($besaran >= 21 && $besaran <= 25) return 'risk-very-high';
                                        return '';
                                    };
                                    
                                    $getRiskCategory = function($besaran) {
                                        if ($besaran >= 1 && $besaran <= 6) return 'Rendah';
                                        if ($besaran >= 7 && $besaran <= 12) return 'Sedang';
                                        if ($besaran >= 13 && $besaran <= 20) return 'Tinggi';
                                        if ($besaran >= 21 && $besaran <= 25) return 'Sangat Tinggi';
                                        return 'Tidak Terdefinisi';
                                    };
                                @endphp
                                
                                @for($possibility = 1; $possibility <= 5; $possibility++)
                                <tr>
                                    <th class="bg-light">{{ $possibility }}</th>
                                    @for($impact = 1; $impact <= 5; $impact++)
                                        @php
                                            $besaran = $possibility * $impact;
                                            $riskClass = $getRiskClass($besaran);
                                            $category = $getRiskCategory($besaran);
                                        @endphp
                                        <td class="matrix-cell {{ $riskClass }}">
                                            <div class="fw-bold fs-5">{{ $besaran }}</div>
                                            <small class="d-block text-dark">{{ $category }}</small>
                                        </td>
                                    @endfor
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <!-- Legend -->
                    <div class="alert alert-light border mt-4">
                        <h6 class="fw-semibold mb-3">Keterangan Kategori Risiko:</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 40px; height: 40px; background-color: #86efac;"></div>
                                    <div>
                                        <div class="fw-medium">Rendah: 1-6</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 40px; height: 40px; background-color: #fde047;"></div>
                                    <div>
                                        <div class="fw-medium">Sedang: 7-12</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 40px; height: 40px; background-color: #fdba74;"></div>
                                    <div>
                                        <div class="fw-medium">Tinggi: 13-20</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 40px; height: 40px; background-color: #fca5a5;"></div>
                                    <div>
                                        <div class="fw-medium">Sangat Tinggi: 21-25</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('risk-settings.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
