@extends('partials.layouts.master')

@section('title', 'Pemeliharaan Asset SDM | Arise Digital App')

@section('title-sub', 'Pemeliharaan Asset SDM')
@section('pagetitle', 'Pemeliharaan Asset SDM')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<style>
    body, html {
        overflow-x: hidden !important;
    }
    
    .table-responsive {
        border-radius: 0.375rem;
        max-height: calc(100vh - 300px);
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
    }
    
    .badge-need-maintenance {
        background-color: #dc3545;
        color: white;
    }
    
    .badge-upcoming-maintenance {
        background-color: #ffc107;
        color: #000;
    }
    
    .badge-maintenance-ok {
        background-color: #198754;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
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

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">Daftar Asset SDM - Pemeliharaan</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Filter dan Search -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('sdm.maintenance.index') }}">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari NIP, Jabatan, Nama..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ri-search-line"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" id="filterStatus" onchange="window.location.href=this.value">
                            <option value="{{ route('sdm.maintenance.index') }}" {{ !request('filter') ? 'selected' : '' }}>Semua Status</option>
                            <option value="{{ route('sdm.maintenance.index', ['filter' => 'needs_maintenance']) }}" {{ request('filter') == 'needs_maintenance' ? 'selected' : '' }}>Perlu Maintenance</option>
                            <option value="{{ route('sdm.maintenance.index', ['filter' => 'upcoming']) }}" {{ request('filter') == 'upcoming' ? 'selected' : '' }}>Maintenance Segera (3 Bulan)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" id="perPage" onchange="updatePerPage(this.value)">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per halaman</option>
                            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 per halaman</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="bg-white">
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Nama Asset</th>
                                <th>Unit Kerja</th>
                                <th>Maintenance Terakhir</th>
                                <th>Maintenance Berikutnya</th>
                                <th>Status</th>
                                <th>Jumlah Sertifikat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assetSdms as $index => $assetSdm)
                                @php
                                    $needsMaintenance = $assetSdm->needsMaintenance();
                                    $upcomingSoon = !$needsMaintenance && $assetSdm->next_maintenance_date && 
                                                    now()->diffInMonths($assetSdm->next_maintenance_date) <= 3;
                                @endphp
                                <tr>
                                    <td>{{ $assetSdms->firstItem() + $index }}</td>
                                    <td>{{ $assetSdm->nip ?? '-' }}</td>
                                    <td>{{ $assetSdm->jabatan ?? '-' }}</td>
                                    <td>{{ $assetSdm->asset->nama_aset ?? '-' }}</td>
                                    <td>{{ $assetSdm->unitKerja->nama ?? '-' }}</td>
                                    <td>{{ $assetSdm->last_maintenance_date ? $assetSdm->last_maintenance_date->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $assetSdm->next_maintenance_date ? $assetSdm->next_maintenance_date->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        @if($needsMaintenance)
                                            <span class="badge badge-need-maintenance">Perlu Maintenance</span>
                                        @elseif($upcomingSoon)
                                            <span class="badge badge-upcoming-maintenance">Segera</span>
                                        @else
                                            <span class="badge badge-maintenance-ok">Normal</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $assetSdm->sertifikats->count() }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('sdm.maintenance.show', $assetSdm->id) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="ri-tools-line"></i> Pemeliharaan
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Tidak ada data asset SDM</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Menampilkan {{ $assetSdms->firstItem() ?? 0 }} sampai {{ $assetSdms->lastItem() ?? 0 }} 
                        dari {{ $assetSdms->total() }} data
                    </div>
                    <div>
                        {{ $assetSdms->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function updatePerPage(perPage) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    window.location.href = url.toString();
}
</script>
@endpush
