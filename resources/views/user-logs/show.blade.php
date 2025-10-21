@extends('partials.layouts.master')

@section('title', 'Detail Log | Arise')
@section('title-sub', 'Detail Log')
@section('pagetitle', 'Logs')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Detail Log #{{ $userLog->id }}</h5>
                            <a href="{{ route('user-logs.index') }}" class="btn btn-sm btn-secondary">
                                <i class="ri-arrow-left-line me-1"></i>Kembali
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

                        <div class="row">
                            <!-- Left Column: Basic Info -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="mb-3 fw-semibold">Informasi Dasar</h6>
                                        
                                        <div class="mb-3">
                                            <label class="text-muted small">User</label>
                                            <div class="d-flex align-items-center mt-1">
                                                <div class="avatar-xs me-2">
                                                    <div class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                        {{ substr($userLog->user?->name ?? 'N', 0, 1) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $userLog->user?->name ?? 'N/A' }}</h6>
                                                    <small class="text-muted">{{ $userLog->user?->email ?? '' }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">Tanggal & Waktu</label>
                                            <p class="mb-0 fw-medium">{{ $userLog->created_at->format('d M Y, H:i:s') }}</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">Tipe Aksi</label>
                                            <p class="mb-0">
                                                <span class="badge badge-soft-info fs-6">{{ strtoupper($userLog->action_type) }}</span>
                                            </p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">Deskripsi</label>
                                            <p class="mb-0 fw-medium">{{ $userLog->description }}</p>
                                        </div>

                                        @if($userLog->target_type)
                                            <div class="mb-3">
                                                <label class="text-muted small">Target</label>
                                                <p class="mb-0 fw-medium">
                                                    {{ class_basename($userLog->target_type) }} 
                                                    <span class="text-muted">#{{ $userLog->target_id }}</span>
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="mb-3 fw-semibold">Informasi Teknis</h6>
                                        
                                        <div class="mb-3">
                                            <label class="text-muted small">IP Address</label>
                                            <p class="mb-0 font-monospace">{{ $userLog->ip_address ?? 'N/A' }}</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">HTTP Method</label>
                                            <p class="mb-0">
                                                <span class="badge bg-secondary">{{ $userLog->method ?? 'N/A' }}</span>
                                            </p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">URL</label>
                                            <p class="mb-0 text-break small">{{ $userLog->url ?? 'N/A' }}</p>
                                        </div>

                                        <div class="mb-0">
                                            <label class="text-muted small">User Agent</label>
                                            <p class="mb-0 text-break small">{{ $userLog->user_agent ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Verification & Meta -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="mb-3 fw-semibold">Status & Verifikasi</h6>
                                        
                                        <div class="mb-3">
                                            <label class="text-muted small">Status</label>
                                            <p class="mb-0">
                                                @if($userLog->status === 'pending')
                                                    <span class="badge bg-warning fs-6">Pending</span>
                                                @elseif($userLog->status === 'approved')
                                                    <span class="badge bg-success fs-6">Approved</span>
                                                @else
                                                    <span class="badge bg-danger fs-6">Rejected</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted small">Memerlukan Verifikasi?</label>
                                            <p class="mb-0">
                                                @if($userLog->requires_verification)
                                                    <span class="badge bg-info">Ya</span>
                                                @else
                                                    <span class="badge bg-secondary">Tidak</span>
                                                @endif
                                            </p>
                                        </div>

                                        @if($userLog->verified_at)
                                            <div class="mb-3">
                                                <label class="text-muted small">Diverifikasi Oleh</label>
                                                <div class="d-flex align-items-center mt-1">
                                                    <div class="avatar-xs me-2">
                                                        <div class="avatar-title rounded-circle bg-success-subtle text-success">
                                                            {{ substr($userLog->verifier?->name ?? 'N', 0, 1) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $userLog->verifier?->name ?? 'N/A' }}</h6>
                                                        <small class="text-muted">{{ $userLog->verified_at->format('d M Y, H:i:s') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if($userLog->verification_note)
                                            <div class="mb-3">
                                                <label class="text-muted small">Catatan Verifikasi</label>
                                                <div class="alert alert-secondary mb-0">
                                                    {{ $userLog->verification_note }}
                                                </div>
                                            </div>
                                        @endif

                                        @if($userLog->status === 'pending' && $userLog->requires_verification)
                                            <div class="mt-4 pt-3 border-top">
                                                <h6 class="mb-3">Aksi Verifikasi</h6>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-success flex-fill" data-bs-toggle="modal" data-bs-target="#approveModal">
                                                        <i class="ri-checkbox-circle-line me-1"></i>Approve
                                                    </button>
                                                    <button type="button" class="btn btn-danger flex-fill" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                                        <i class="ri-close-circle-line me-1"></i>Reject
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($userLog->meta)
                                    <div class="card bg-light border-0">
                                        <div class="card-body">
                                            <h6 class="mb-3 fw-semibold">Metadata</h6>
                                            <div class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                                                <pre class="mb-0 text-light"><code>{{ json_encode($userLog->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- end main content-->

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Approve Log</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('user-logs.approve', $userLog->id) }}">
                    @csrf
                    <div class="modal-body">
                        <p>Anda yakin ingin menyetujui log ini?</p>
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="verification_note" class="form-control" rows="3" placeholder="Tambahkan catatan verifikasi..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Ya, Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Reject Log</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('user-logs.reject', $userLog->id) }}">
                    @csrf
                    <div class="modal-body">
                        <p>Anda yakin ingin menolak log ini?</p>
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="verification_note" class="form-control" rows="3" placeholder="Berikan alasan penolakan..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
