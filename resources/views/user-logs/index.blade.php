@extends('partials.layouts.master')

@section('title', 'User Logs | Arise')
@section('title-sub', 'User Logs')
@section('pagetitle', 'Logs')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Riwayat Aktivitas User</h5>
                        <div>
                            <a href="{{ route('user-logs.pending') }}" class="btn btn-warning btn-sm me-2">
                                <i class="ri-time-line me-1"></i>Pending Verifikasi
                            </a>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                                <i class="ri-filter-line me-1"></i>Filter
                            </button>
                            <a href="{{ route('user-logs.export', request()->all()) }}" class="btn btn-success btn-sm">
                                <i class="ri-download-line me-1"></i>Export CSV
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>User</th>
                                        <th>Aksi</th>
                                        <th>Deskripsi</th>
                                        <th>IP Address</th>
                                        <th>Status</th>
                                        <th>Verifikasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $log)
                                        <tr>
                                            <td>{{ $log->id }}</td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $log->created_at->format('d M Y') }}<br>
                                                    {{ $log->created_at->format('H:i:s') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2">
                                                        <div class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                            {{ substr($log->user?->name ?? 'N', 0, 1) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $log->user?->name ?? 'N/A' }}</h6>
                                                        <small class="text-muted">{{ $log->user?->email ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-soft-info">{{ strtoupper($log->action_type) }}</span>
                                            </td>
                                            <td style="max-width: 300px;">
                                                <div class="text-truncate" title="{{ $log->description }}">
                                                    {{ $log->description }}
                                                </div>
                                                @if($log->target_type)
                                                    <small class="text-muted">
                                                        {{ class_basename($log->target_type) }} #{{ $log->target_id }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="font-monospace">{{ $log->ip_address }}</small>
                                            </td>
                                            <td>
                                                @if($log->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($log->status === 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                                @if($log->requires_verification)
                                                    <br><small class="text-muted">Butuh Verifikasi</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($log->verified_at)
                                                    <small class="text-muted">
                                                        {{ $log->verifier?->name ?? 'N/A' }}<br>
                                                        {{ $log->verified_at->format('d M Y H:i') }}
                                                    </small>
                                                @else
                                                    <small class="text-muted">-</small>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('user-logs.show', $log->id) }}" class="btn btn-sm btn-info" title="Detail">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="ri-inbox-line fs-1 text-muted"></i>
                                                <p class="text-muted mb-0">Tidak ada data log</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log
                            </div>
                            {{ $logs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- end main content-->

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Logs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('user-logs.index') }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Aksi</label>
                            <select name="action_type" class="form-select">
                                <option value="">Semua Aksi</option>
                                <option value="create" {{ request('action_type') === 'create' ? 'selected' : '' }}>Create</option>
                                <option value="update" {{ request('action_type') === 'update' ? 'selected' : '' }}>Update</option>
                                <option value="delete" {{ request('action_type') === 'delete' ? 'selected' : '' }}>Delete</option>
                                <option value="export" {{ request('action_type') === 'export' ? 'selected' : '' }}>Export</option>
                                <option value="import" {{ request('action_type') === 'import' ? 'selected' : '' }}>Import</option>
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
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="requires_verification" value="1" 
                                    id="requiresVerification" {{ request('requires_verification') ? 'checked' : '' }}>
                                <label class="form-check-label" for="requiresVerification">
                                    Hanya yang butuh verifikasi
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('user-logs.index') }}" class="btn btn-light">Reset</a>
                        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
