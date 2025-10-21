@extends('partials.layouts.master')

@section('title', 'Pending Verifikasi | Arise')
@section('title-sub', 'Pending Verifikasi')
@section('pagetitle', 'Logs')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="ri-time-line text-warning me-2"></i>Log Pending Verifikasi
                        </h5>
                        <div>
                            <a href="{{ route('user-logs.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ri-arrow-left-line me-1"></i>Semua Log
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

                        @if($logs->isEmpty())
                            <div class="text-center py-5">
                                <i class="ri-checkbox-circle-line fs-1 text-success"></i>
                                <h5 class="mt-3">Tidak Ada Log Pending</h5>
                                <p class="text-muted">Semua log sudah diverifikasi atau tidak ada yang memerlukan verifikasi.</p>
                                <a href="{{ route('user-logs.index') }}" class="btn btn-primary mt-2">
                                    Lihat Semua Log
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="ri-information-line fs-4 me-2"></i>
                                <div>
                                    Terdapat <strong>{{ $logs->total() }}</strong> log yang memerlukan verifikasi Anda.
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Tanggal</th>
                                            <th>User</th>
                                            <th>Aksi</th>
                                            <th>Deskripsi</th>
                                            <th>Target</th>
                                            <th>IP Address</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($logs as $log)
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
                                                <td style="max-width: 250px;">
                                                    <div class="text-truncate" title="{{ $log->description }}">
                                                        {{ $log->description }}
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($log->target_type)
                                                        <small class="text-muted">
                                                            {{ class_basename($log->target_type) }}<br>
                                                            #{{ $log->target_id }}
                                                        </small>
                                                    @else
                                                        <small class="text-muted">-</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small class="font-monospace">{{ $log->ip_address }}</small>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route('user-logs.show', $log->id) }}" 
                                                           class="btn btn-sm btn-info" 
                                                           title="Detail">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-success" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#quickApproveModal{{ $log->id }}"
                                                                title="Approve">
                                                            <i class="ri-checkbox-circle-line"></i>
                                                        </button>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-danger" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#quickRejectModal{{ $log->id }}"
                                                                title="Reject">
                                                            <i class="ri-close-circle-line"></i>
                                                        </button>
                                                    </div>

                                                    <!-- Quick Approve Modal -->
                                                    <div class="modal fade" id="quickApproveModal{{ $log->id }}" tabindex="-1">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-success text-white">
                                                                    <h6 class="modal-title">Approve Log #{{ $log->id }}</h6>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <form method="POST" action="{{ route('user-logs.approve', $log->id) }}">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <p class="mb-3">Approve log dari <strong>{{ $log->user?->name }}</strong>?</p>
                                                                        <div class="alert alert-light">
                                                                            <strong>Aksi:</strong> {{ strtoupper($log->action_type) }}<br>
                                                                            <strong>Deskripsi:</strong> {{ $log->description }}
                                                                        </div>
                                                                        <div class="mb-0">
                                                                            <label class="form-label">Catatan (Opsional)</label>
                                                                            <textarea name="verification_note" class="form-control" rows="2"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                                        <button type="submit" class="btn btn-success btn-sm">
                                                                            <i class="ri-checkbox-circle-line me-1"></i>Approve
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Quick Reject Modal -->
                                                    <div class="modal fade" id="quickRejectModal{{ $log->id }}" tabindex="-1">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-danger text-white">
                                                                    <h6 class="modal-title">Reject Log #{{ $log->id }}</h6>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <form method="POST" action="{{ route('user-logs.reject', $log->id) }}">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <p class="mb-3">Reject log dari <strong>{{ $log->user?->name }}</strong>?</p>
                                                                        <div class="alert alert-light">
                                                                            <strong>Aksi:</strong> {{ strtoupper($log->action_type) }}<br>
                                                                            <strong>Deskripsi:</strong> {{ $log->description }}
                                                                        </div>
                                                                        <div class="mb-0">
                                                                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                                            <textarea name="verification_note" class="form-control" rows="2" required></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                                            <i class="ri-close-circle-line me-1"></i>Reject
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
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
    <!-- end main content-->

@endsection
