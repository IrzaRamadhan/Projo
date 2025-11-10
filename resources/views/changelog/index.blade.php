@extends('partials.layouts.master')

@section('title', 'Change Log | Arise')
@section('title-sub', 'Change Log')
@section('pagetitle', 'Change Log')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">
                                <i class="ri-history-line me-2"></i>Change Log - Riwayat Perubahan Sistem
                            </h5>
                            <p class="text-muted mb-0 mt-1 small">
                                @php
                                    $currentUser = Auth::user();
                                    $roleName = $currentUser->role->name;
                                @endphp
                                @if($currentUser->role_id == 1)
                                    Semua aktivitas dan perubahan yang terjadi dalam sistem
                                @else
                                    Menampilkan aktivitas Anda sendiri
                                @endif
                            </p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                                <i class="ri-filter-line me-1"></i>Filter
                            </button>
                            @if($currentUser->role_id == 1)
                                <span class="badge bg-success ms-2">
                                    <i class="ri-global-line me-1"></i>Scope: All Users
                                </span>
                            @else
                                <span class="badge bg-info ms-2">
                                    <i class="ri-user-line me-1"></i>Scope: My Activity
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Info Alert for Role-Based Access -->
                        @php
                            $currentUser = Auth::user();
                        @endphp
                        @if($currentUser->role_id == 1)
                            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                <i class="ri-checkbox-circle-line me-2"></i>
                                <strong>Full Access:</strong> Sebagai {{ $currentUser->role->name }}, Anda dapat melihat semua aktivitas dari seluruh user dalam sistem.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @else
                            <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                                <i class="ri-information-line me-2"></i>
                                <strong>Info:</strong> Anda hanya dapat melihat aktivitas Anda sendiri dalam change log.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Search Bar and Filter -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="GET" action="{{ route('changelog.index') }}" class="row g-3">
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ri-search-line"></i></span>
                                            <input type="text" name="search" class="form-control" 
                                                placeholder="Cari berdasarkan deskripsi atau nama user..." 
                                                value="{{ request('search') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="action_type" class="form-select">
                                            <option value="">Semua Action</option>
                                            @foreach($actionTypes as $actionType)
                                                <option value="{{ $actionType }}" {{ request('action_type') === $actionType ? 'selected' : '' }}>
                                                    {{ strtoupper($actionType) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-search-line me-1"></i>Cari
                                            </button>
                                            @if(request('search') || request('action_type'))
                                                <a href="{{ route('changelog.index') }}" class="btn btn-light" title="Reset Filter">
                                                    <i class="ri-refresh-line"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Timeline View -->
                        <div class="timeline-container">
                            @forelse($logs as $log)
                                <div class="timeline-item mb-4">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="timeline-badge 
                                                @if($log->action_type === 'create') bg-success
                                                @elseif($log->action_type === 'update') bg-info
                                                @elseif($log->action_type === 'delete') bg-danger
                                                @elseif($log->action_type === 'export') bg-primary
                                                @elseif($log->action_type === 'import') bg-warning
                                                @else bg-secondary
                                                @endif">
                                                @if($log->action_type === 'create')
                                                    <i class="ri-add-line"></i>
                                                @elseif($log->action_type === 'update')
                                                    <i class="ri-edit-line"></i>
                                                @elseif($log->action_type === 'delete')
                                                    <i class="ri-delete-bin-line"></i>
                                                @elseif($log->action_type === 'export')
                                                    <i class="ri-download-line"></i>
                                                @elseif($log->action_type === 'import')
                                                    <i class="ri-upload-line"></i>
                                                @else
                                                    <i class="ri-pulse-line"></i>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="card shadow-sm border-0 mb-0">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm me-2">
                                                                <div class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                                    {{ substr($log->user?->name ?? 'N', 0, 1) }}
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $log->user?->name ?? 'System' }}</h6>
                                                                <small class="text-muted">
                                                                    <i class="ri-time-line me-1"></i>
                                                                    {{ $log->created_at->diffForHumans() }}
                                                                    <span class="mx-1">•</span>
                                                                    {{ $log->created_at->format('d M Y, H:i:s') }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <span class="badge 
                                                                @if($log->action_type === 'create') badge-soft-success
                                                                @elseif($log->action_type === 'update') badge-soft-info
                                                                @elseif($log->action_type === 'delete') badge-soft-danger
                                                                @elseif($log->action_type === 'export') badge-soft-primary
                                                                @elseif($log->action_type === 'import') badge-soft-warning
                                                                @else badge-soft-secondary
                                                                @endif">
                                                                {{ strtoupper($log->action_type) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <p class="mb-2">{{ $log->description }}</p>
                                                    
                                                    @if($log->target_type)
                                                        <div class="text-muted small mb-2">
                                                            <i class="ri-focus-line me-1"></i>
                                                            <strong>Target:</strong> 
                                                            {{ class_basename($log->target_type) }} #{{ $log->target_id }}
                                                        </div>
                                                    @endif

                                                    <div class="row g-2 mt-2">
                                                        <div class="col-auto">
                                                            <small class="text-muted">
                                                                <i class="ri-map-pin-line me-1"></i>
                                                                IP: <code>{{ $log->ip_address }}</code>
                                                            </small>
                                                        </div>
                                                        @if($log->method && $log->url)
                                                            <div class="col-auto">
                                                                <small class="text-muted">
                                                                    <i class="ri-route-line me-1"></i>
                                                                    <code>{{ $log->method }}</code>
                                                                </small>
                                                            </div>
                                                        @endif
                                                        @if($log->verified_at)
                                                            <div class="col-auto">
                                                                <small class="text-success">
                                                                    <i class="ri-checkbox-circle-line me-1"></i>
                                                                    Diverifikasi oleh: {{ $log->verifier?->name ?? 'N/A' }}
                                                                </small>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    @if($log->meta && is_array($log->meta) && count($log->meta) > 0)
                                                        <div class="mt-2">
                                                            <a class="text-primary small" data-bs-toggle="collapse" href="#meta-{{ $log->id }}" role="button">
                                                                <i class="ri-information-line me-1"></i>Lihat Detail Metadata
                                                            </a>
                                                            <div class="collapse mt-2" id="meta-{{ $log->id }}">
                                                                <div class="bg-light p-2 rounded">
                                                                    <pre class="mb-0 small">{{ json_encode($log->meta, JSON_PRETTY_PRINT) }}</pre>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="mt-3">
                                                        <a href="{{ route('changelog.show', $log->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="ri-eye-line me-1"></i>Detail Lengkap
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="ri-inbox-line fs-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">Tidak ada data changelog</h5>
                                    <p class="text-muted">Belum ada aktivitas yang tercatat dalam sistem</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if($logs->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <div class="text-muted small">
                                    Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log
                                </div>
                                {{ $logs->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
    </main>
    <!-- end main content-->

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-filter-line me-2"></i>Filter Change Log
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('changelog.index') }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tipe Aksi</label>
                            <select name="action_type" class="form-select">
                                <option value="">Semua Aksi</option>
                                @foreach($actionTypes as $actionType)
                                    <option value="{{ $actionType }}" {{ request('action_type') === $actionType ? 'selected' : '' }}>
                                        {{ strtoupper($actionType) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('changelog.index') }}" class="btn btn-light">
                            <i class="ri-refresh-line me-1"></i>Reset
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-check-line me-1"></i>Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .timeline-container {
            position: relative;
        }
        .timeline-item {
            position: relative;
        }
        .timeline-item:not(:last-child):before {
            content: '';
            position: absolute;
            left: 23px;
            top: 50px;
            bottom: -20px;
            width: 2px;
            background: linear-gradient(to bottom, #e9ecef 0%, #e9ecef 100%);
        }
        .timeline-badge {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            position: relative;
            z-index: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
    </style>

@endsection
