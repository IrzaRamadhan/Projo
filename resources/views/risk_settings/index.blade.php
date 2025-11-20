@extends('partials.layouts.master')

@section('title', 'Konfigurasi Risiko SPBE')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Konfigurasi Risiko SPBE</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Konfigurasi Risiko</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-check-line me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Info Alert for Read-only Users -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="ri-information-line me-2"></i>
        <strong>Mode Lihat Saja:</strong> Anda dapat melihat konfigurasi risiko yang telah ditetapkan oleh Diskominfo. 
        Untuk mengubah konfigurasi, hubungi administrator Diskominfo.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <div class="row">
        <!-- Kategori Risiko -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-folder-3-line me-2"></i>Kategori Risiko
                    </h5>
                    <span class="badge bg-primary-subtle text-primary">{{ $kategoriRisiko->count() }} Kategori</span>
                </div>
                <div class="card-body">
                    @if($kategoriRisiko->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="ri-folder-line fs-1 mb-3 d-block"></i>
                            <p>Belum ada kategori risiko</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Nama Kategori</th>
                                        <th width="100" class="text-center">Warna</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kategoriRisiko as $index => $item)
                                    <tr>
                                        <td class="fw-medium">{{ $index + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">
                                            <span class="badge" style="background-color: {{ $item->color ?? '#6c757d' }}">
                                                {{ $item->color ?? 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Area Dampak -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-radar-line me-2"></i>Area Dampak
                    </h5>
                    <span class="badge bg-success-subtle text-success">{{ $areaDampak->count() }} Area</span>
                </div>
                <div class="card-body">
                    @if($areaDampak->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="ri-radar-line fs-1 mb-3 d-block"></i>
                            <p>Belum ada area dampak</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Nama Area</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($areaDampak as $index => $item)
                                    <tr>
                                        <td class="fw-medium">{{ $index + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Level Kemungkinan -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-percent-line me-2"></i>Level Kemungkinan
                    </h5>
                    <span class="badge bg-warning-subtle text-warning">{{ $levelKemungkinan->count() }} Level</span>
                </div>
                <div class="card-body">
                    @if($levelKemungkinan->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="ri-percent-line fs-1 mb-3 d-block"></i>
                            <p>Belum ada level kemungkinan</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Nama Level</th>
                                        <th width="100" class="text-center">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($levelKemungkinan as $index => $item)
                                    <tr>
                                        <td class="fw-medium">{{ $index + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $item->value }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Level Dampak -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-alarm-warning-line me-2"></i>Level Dampak
                    </h5>
                    <span class="badge bg-danger-subtle text-danger">{{ $levelDampak->count() }} Level</span>
                </div>
                <div class="card-body">
                    @if($levelDampak->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="ri-alarm-warning-line fs-1 mb-3 d-block"></i>
                            <p>Belum ada level dampak</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Nama Level</th>
                                        <th width="100" class="text-center">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($levelDampak as $index => $item)
                                    <tr>
                                        <td class="fw-medium">{{ $index + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $item->value }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Risk Matrix View -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-grid-line me-2"></i>Matriks Risiko
                    </h5>
                    <a href="{{ route('risk-settings.matrix') }}" class="btn btn-sm btn-primary">
                        <i class="ri-eye-line me-1"></i>Lihat Detail Matriks
                    </a>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Matriks risiko mendefinisikan kategori risiko berdasarkan kombinasi level kemungkinan dan dampak.
                        Klik tombol "Lihat Detail Matriks" untuk melihat konfigurasi lengkap.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
