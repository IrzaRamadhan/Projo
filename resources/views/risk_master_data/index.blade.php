@extends('partials.layouts.master')

@section('title', 'Data Master Risiko SPBE')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Data Master Risiko SPBE</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Master Risiko</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="ri-information-line me-2"></i>
                <strong>Penetapan Konteks Risiko</strong><br>
                Data Master Risiko ini ditetapkan oleh <strong>Admin Diskominfo</strong> sebagai acuan dalam pengelolaan risiko SPBE. 
                Hasilnya berupa landasan dasar untuk seluruh OPD dalam melakukan penilaian & analisis risiko.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sasaran SPBE -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary bg-gradient">
                    <h5 class="card-title text-white mb-0">
                        <i class="ri-target-line me-2"></i>Sasaran SPBE
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Sasaran umum dan strategis Sistem Pemerintahan Berbasis Elektronik</p>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Sasaran</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sasaranSpbe as $index => $sasaran)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $sasaran->name }}</strong></td>
                                    <td class="text-muted small">{{ $sasaran->description }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kategori Risiko -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-success bg-gradient">
                    <h5 class="card-title text-white mb-0">
                        <i class="ri-folder-3-line me-2"></i>Kategori Risiko
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Kategori pengelompokan risiko berdasarkan area dampak</p>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="120" class="text-center">Selera Risiko</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategoriRisiko as $index => $kategori)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $kategori->name }}</strong>
                                        <small class="d-block text-muted">{{ $kategori->description }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">≥ {{ $kategori->selera_risiko_min }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Dampak -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-warning bg-gradient">
                    <h5 class="card-title text-white mb-0">
                        <i class="ri-community-line me-2"></i>Area Dampak
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Area yang akan terdampak jika risiko terjadi</p>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Area</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($areaDampak as $index => $area)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $area->name }}</strong></td>
                                    <td class="text-muted small">{{ $area->description }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kriteria Probabilitas & Dampak -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-danger bg-gradient">
                    <h5 class="card-title text-white mb-0">
                        <i class="ri-bar-chart-line me-2"></i>Kriteria Probabilitas & Dampak
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Skala penilaian kemungkinan dan dampak risiko</p>
                    
                    <!-- Level Kemungkinan -->
                    <h6 class="text-primary mb-2">Level Kemungkinan</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th width="60" class="text-center">Skor</th>
                                    <th>Level</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($levelKemungkinan as $level)
                                <tr>
                                    <td class="text-center"><strong>{{ $level->value }}</strong></td>
                                    <td>{{ $level->name }}</td>
                                    <td class="text-muted small">{{ $level->description }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Level Dampak -->
                    <h6 class="text-danger mb-2">Level Dampak</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th width="60" class="text-center">Skor</th>
                                    <th>Level</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($levelDampak as $level)
                                <tr>
                                    <td class="text-center"><strong>{{ $level->value }}</strong></td>
                                    <td>{{ $level->name }}</td>
                                    <td class="text-muted small">{{ $level->description }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Matriks Risiko -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-dark bg-gradient">
                    <h5 class="card-title text-white mb-0">
                        <i class="ri-grid-line me-2"></i>Matriks Level Risiko (5x5)
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Matriks pemetaan tingkat risiko berdasarkan kemungkinan dan dampak</p>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0">
                            <thead>
                                <tr class="table-secondary">
                                    <th rowspan="2" class="align-middle" width="120">Kemungkinan</th>
                                    <th colspan="5">Dampak</th>
                                </tr>
                                <tr class="table-light">
                                    @foreach($levelDampak as $dampak)
                                    <th width="150">{{ $dampak->value }}<br><small>{{ $dampak->name }}</small></th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($levelKemungkinan as $kemungkinan)
                                <tr>
                                    <td class="table-light">
                                        <strong>{{ $kemungkinan->value }}</strong><br>
                                        <small>{{ $kemungkinan->name }}</small>
                                    </td>
                                    @foreach($levelDampak as $dampak)
                                        @php
                                            $matrix = $riskMatrix->where('level_possibility', $kemungkinan->value)
                                                                ->where('level_impact', $dampak->value)
                                                                ->first();
                                            $bgColor = $matrix && $matrix->color_code ? $matrix->color_code : '#6c757d';
                                        @endphp
                                    <td class="text-white" style="background-color: {{ $bgColor }};">
                                        <strong>{{ $matrix->besaran_risiko ?? '-' }}</strong><br>
                                        <small>{{ $matrix->risk_category ?? '-' }}</small>
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Legend -->
                    <div class="mt-3">
                        <h6 class="mb-2">Keterangan Level Risiko:</h6>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-success me-2" style="width: 50px;">1-4</span>
                                <span>Rendah</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-warning me-2" style="width: 50px;">5-9</span>
                                <span>Sedang</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-orange me-2" style="width: 50px;">10-14</span>
                                <span>Tinggi</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-danger me-2" style="width: 50px;">15-25</span>
                                <span>Sangat Tinggi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.bg-orange {
    background-color: #fd7e14 !important;
}
.table th {
    font-weight: 600;
}
</style>
@endpush
