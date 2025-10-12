@extends('partials.layouts.master')

@section('title', 'Asset Details | Arise Digital App')
@section('css')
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
                        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to Assets
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">ID</h6>
                                <p class="mb-0">{{ $asset->id }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Kategori</h6>
                                <span class="badge {{ $asset->kategori === 'ti' ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ strtoupper($asset->kategori) }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Sub Kategori</h6>
                                <p class="mb-0">{{ $asset->subKategori->nama ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Lokasi</h6>
                                <p class="mb-0">{{ $asset->lokasi->nama ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Penanggung Jawab</h6>
                                <p class="mb-0">{{ $asset->penanggungJawab->name ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Unit Kerja</h6>
                                <p class="mb-0">{{ $asset->unitKerja->nama ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Vendor</h6>
                                <p class="mb-0">{{ $asset->vendor->nama ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Tanggal Perolehan</h6>
                                <p class="mb-0">{{ $asset->tanggal_perolehan->format('d F Y') }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Nilai Perolehan</h6>
                                <p class="mb-0">Rp {{ number_format($asset->nilai_perolehan, 0, ',', '.') }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Kondisi</h6>
                                @php
                                    $kondisiClass = match($asset->kondisi) {
                                        'baik' => 'bg-success',
                                        'rusak-ringan' => 'bg-warning',
                                        'rusak-berat' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $kondisiClass }}">{{ $asset->kondisi }}</span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Status</h6>
                                @php
                                    $statusClass = match($asset->status) {
                                        'aktif' => 'bg-success',
                                        'maintenance' => 'bg-warning',
                                        'end-of-life' => 'bg-danger',
                                        'akan-dihapus' => 'bg-dark',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $asset->status }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Created At</h6>
                                <p class="mb-0">{{ $asset->created_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>

                        @if($asset->lampiran_link)
                        <div class="row mb-3">
                            <div class="col-12">
                                <h6 class="text-muted">Lampiran Link</h6>
                                <a href="{{ $asset->lampiran_link }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-link-45deg me-1"></i>Open Link
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        @if($asset->lampiran_file)
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Lampiran File</h6>
                            </div>
                            <div class="card-body text-center">
                                @php
                                    $fileExtension = pathinfo($asset->lampiran_file, PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
                                @endphp
                                
                                @if($isImage)
                                    <img src="{{ asset('storage/' . $asset->lampiran_file) }}" 
                                         alt="Asset Image" 
                                         class="img-fluid rounded mb-2" 
                                         style="max-height: 200px;">
                                @else
                                    <div class="mb-2">
                                        <i class="bi bi-file-earmark fs-1 text-muted"></i>
                                    </div>
                                    <p class="text-muted">{{ strtoupper($fileExtension) }} File</p>
                                @endif
                                
                                <a href="{{ asset('storage/' . $asset->lampiran_file) }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="bi bi-image fs-1 text-muted"></i>
                                <p class="text-muted mt-2">No attachment available</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
@endsection