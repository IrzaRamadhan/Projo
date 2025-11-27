@extends('partials.layouts.master')

@section('title', 'Riwayat Siklus Hidup Asset | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Riwayat Siklus Hidup Asset')

@push('css')
<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 70px;
        padding-bottom: 30px;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: 18px;
        top: 0;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid;
        z-index: 1;
    }
    
    .timeline-marker.created { border-color: #28a745; }
    .timeline-marker.updated { border-color: #17a2b8; }
    .timeline-marker.maintenance { border-color: #ffc107; }
    .timeline-marker.decommission { border-color: #dc3545; }
    .timeline-marker.disposal { border-color: #343a40; }
    
    .timeline-content {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 10px;
    }
    
    .timeline-title {
        font-weight: 600;
        color: #495057;
        margin: 0;
    }
    
    .timeline-time {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .timeline-body {
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @include('components.alert')

    <!-- Asset Info Card -->
    <div class="card mb-3">
        <div class="card-body bg-primary text-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2 text-white"><i class="ri-barcode-line me-2"></i>{{ $assetBarang->nama_asset }}</h5>
                    <div class="d-flex gap-3 flex-wrap">
                        <span><strong>Kode BMD:</strong> {{ $assetBarang->kode_bmd }}</span>
                        <span><strong>Lokasi:</strong> {{ $assetBarang->lokasi->nama ?? '-' }}</span>
                        <span>
                            <strong>Status:</strong>
                            <span class="badge bg-white text-primary">{{ ucfirst($assetBarang->status) }}</span>
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('asset-barang.show', $assetBarang->id) }}" class="btn btn-light">
                        <i class="ri-arrow-left-line me-1"></i>Kembali ke Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline Card -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0"><i class="ri-history-line me-2"></i>Timeline Siklus Hidup Asset</h6>
                <span class="badge bg-info">{{ $history->count() }} Event</span>
            </div>
        </div>
        
        <div class="card-body">
            @if($history->count() > 0)
                <div class="timeline">
                    @foreach($history as $log)
                        @php
                            $eventType = 'updated';
                            $iconClass = 'ri-edit-line';
                            $badgeClass = 'bg-info';
                            $eventTitle = 'Diperbarui';
                            
                            if (str_contains(strtolower($log->action), 'create')) {
                                $eventType = 'created';
                                $iconClass = 'ri-add-circle-line';
                                $badgeClass = 'bg-success';
                                $eventTitle = 'Asset Dibuat';
                            } elseif (str_contains(strtolower($log->action), 'maintenance')) {
                                $eventType = 'maintenance';
                                $iconClass = 'ri-tools-line';
                                $badgeClass = 'bg-warning';
                                if (str_contains(strtolower($log->action), 'start')) {
                                    $eventTitle = 'Pemeliharaan Dimulai';
                                } else {
                                    $eventTitle = 'Pemeliharaan Selesai';
                                }
                            } elseif (str_contains(strtolower($log->action), 'decommission')) {
                                $eventType = 'decommission';
                                $iconClass = 'ri-shut-down-line';
                                $badgeClass = 'bg-danger';
                                if (str_contains(strtolower($log->action), 'propose')) {
                                    $eventTitle = 'Pengajuan Penghentian';
                                } elseif (str_contains(strtolower($log->action), 'approve') || str_contains(strtolower($log->action), 'verify')) {
                                    $eventTitle = 'Penghentian Disetujui';
                                } elseif (str_contains(strtolower($log->action), 'reject')) {
                                    $eventTitle = 'Penghentian Ditolak';
                                }
                            } elseif (str_contains(strtolower($log->action), 'disposal')) {
                                $eventType = 'disposal';
                                $iconClass = 'ri-delete-bin-line';
                                $badgeClass = 'bg-dark';
                                if (str_contains(strtolower($log->action), 'propose')) {
                                    $eventTitle = 'Pengajuan Pembuangan';
                                } elseif (str_contains(strtolower($log->action), 'approve') || str_contains(strtolower($log->action), 'verify')) {
                                    $eventTitle = 'Pembuangan Disetujui';
                                } elseif (str_contains(strtolower($log->action), 'reject')) {
                                    $eventTitle = 'Pembuangan Ditolak';
                                }
                            }
                        @endphp
                        
                        <div class="timeline-item">
                            <div class="timeline-marker {{ $eventType }}"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <div>
                                        <h6 class="timeline-title mb-1">
                                            <i class="{{ $iconClass }} me-2"></i>{{ $eventTitle }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="ri-user-line me-1"></i>{{ $log->user->name ?? 'System' }}
                                            @if($log->user && $log->user->unitKerja)
                                                <span class="badge bg-light text-dark ms-1">{{ $log->user->unitKerja->nama }}</span>
                                            @endif
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                                        <div class="timeline-time mt-1">
                                            <i class="ri-calendar-line me-1"></i>{{ $log->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                </div>
                                
                                @if($log->old_status || $log->new_status)
                                    <div class="timeline-body">
                                        <strong>Perubahan Status:</strong>
                                        @if($log->old_status)
                                            <span class="badge bg-secondary">{{ ucfirst($log->old_status) }}</span>
                                            <i class="ri-arrow-right-line mx-1"></i>
                                        @endif
                                        @if($log->new_status)
                                            <span class="badge bg-primary">{{ ucfirst($log->new_status) }}</span>
                                        @endif
                                    </div>
                                @endif
                                
                                @if($log->description)
                                    <div class="timeline-body mt-2">
                                        <i class="ri-file-text-line me-1"></i>{{ $log->description }}
                                    </div>
                                @endif
                                
                                @if($log->metadata)
                                    <div class="timeline-body mt-2">
                                        <details>
                                            <summary class="text-primary" style="cursor: pointer;">
                                                <small><i class="ri-information-line me-1"></i>Lihat Detail Metadata</small>
                                            </summary>
                                            <pre class="mt-2 mb-0 p-2 bg-light rounded" style="font-size: 0.8rem; max-height: 200px; overflow-y: auto;">{{ json_encode(json_decode($log->metadata), JSON_PRETTY_PRINT) }}</pre>
                                        </details>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info mb-0">
                    <i class="ri-information-line me-2"></i>
                    Belum ada riwayat siklus hidup untuk asset ini.
                </div>
            @endif
        </div>
    </div>
</div>
</main>
@endsection
