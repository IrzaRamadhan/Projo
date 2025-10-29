@extends('partials.layouts.master')

@section('title', 'Detail Change Log | Arise')
@section('title-sub', 'Detail Change Log')
@section('pagetitle', 'Change Log')

@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="mb-3">
                    <a href="{{ route('changelog.index') }}" class="btn btn-light">
                        <i class="ri-arrow-left-line me-1"></i>Kembali ke Change Log
                    </a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="ri-file-list-line me-2"></i>Detail Change Log #{{ $log->id }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Log Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informasi Umum</h6>
                                
                                <div class="mb-3">
                                    <label class="fw-semibold d-block mb-1">User:</label>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-2">
                                            <div class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                {{ substr($log->user?->name ?? 'N', 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div>{{ $log->user?->name ?? 'System' }}</div>
                                            <small class="text-muted">{{ $log->user?->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-semibold d-block mb-1">Tipe Aksi:</label>
                                    <span class="badge 
                                        @if($log->action_type === 'create') badge-soft-success
                                        @elseif($log->action_type === 'update') badge-soft-info
                                        @elseif($log->action_type === 'delete') badge-soft-danger
                                        @elseif($log->action_type === 'export') badge-soft-primary
                                        @elseif($log->action_type === 'import') badge-soft-warning
                                        @else badge-soft-secondary
                                        @endif fs-6">
                                        {{ strtoupper($log->action_type) }}
                                    </span>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-semibold d-block mb-1">Status:</label>
                                    @if($log->status === 'pending')
                                        <span class="badge bg-warning fs-6">Pending</span>
                                    @elseif($log->status === 'approved')
                                        <span class="badge bg-success fs-6">Approved</span>
                                    @elseif($log->status === 'rejected')
                                        <span class="badge bg-danger fs-6">Rejected</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="fw-semibold d-block mb-1">Waktu:</label>
                                    <div>
                                        <i class="ri-calendar-line me-1"></i>
                                        {{ $log->created_at->format('d F Y') }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="ri-time-line me-1"></i>
                                        {{ $log->created_at->format('H:i:s') }}
                                        <span class="ms-2">({{ $log->created_at->diffForHumans() }})</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informasi Teknis</h6>
                                
                                <div class="mb-3">
                                    <label class="fw-semibold d-block mb-1">IP Address:</label>
                                    <code>{{ $log->ip_address }}</code>
                                </div>

                                @if($log->user_agent)
                                    <div class="mb-3">
                                        <label class="fw-semibold d-block mb-1">User Agent:</label>
                                        <small class="text-muted font-monospace">{{ $log->user_agent }}</small>
                                    </div>
                                @endif

                                @if($log->method && $log->url)
                                    <div class="mb-3">
                                        <label class="fw-semibold d-block mb-1">Request:</label>
                                        <div>
                                            <span class="badge bg-secondary">{{ $log->method }}</span>
                                            <code class="ms-2">{{ $log->url }}</code>
                                        </div>
                                    </div>
                                @endif

                                @if($log->target_type)
                                    <div class="mb-3">
                                        <label class="fw-semibold d-block mb-1">Target:</label>
                                        <div>
                                            <strong>{{ class_basename($log->target_type) }}</strong>
                                            <span class="text-muted">#{{ $log->target_id }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Deskripsi</h6>
                            <div class="alert alert-light border">
                                {{ $log->description }}
                            </div>
                        </div>

                        <!-- Verification Info -->
                        @if($log->requires_verification)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Informasi Verifikasi</h6>
                                <div class="alert {{ $log->verified_at ? 'alert-success' : 'alert-warning' }} border">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <strong>Memerlukan Verifikasi:</strong> 
                                                <i class="ri-checkbox-circle-line text-success ms-1"></i> Ya
                                            </div>
                                            @if($log->verified_at)
                                                <div class="mb-2">
                                                    <strong>Diverifikasi Oleh:</strong> {{ $log->verifier?->name ?? 'N/A' }}
                                                </div>
                                                <div class="mb-2">
                                                    <strong>Waktu Verifikasi:</strong> 
                                                    {{ $log->verified_at->format('d M Y, H:i:s') }}
                                                </div>
                                            @else
                                                <div class="mb-2 text-warning">
                                                    <i class="ri-time-line me-1"></i>
                                                    Menunggu verifikasi...
                                                </div>
                                            @endif
                                        </div>
                                        @if($log->verification_note)
                                            <div class="col-md-6">
                                                <div>
                                                    <strong>Catatan Verifikasi:</strong>
                                                    <div class="mt-1 p-2 bg-white rounded">
                                                        {{ $log->verification_note }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Metadata -->
                        @if($log->meta && is_array($log->meta) && count($log->meta) > 0)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Metadata</h6>
                                <div class="card border">
                                    <div class="card-body">
                                        <pre class="mb-0" style="max-height: 400px; overflow-y: auto;">{{ json_encode($log->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Additional Info -->
                        <div class="border-top pt-3">
                            <small class="text-muted">
                                <i class="ri-information-line me-1"></i>
                                Log ID: <code>{{ $log->id }}</code> | 
                                Created: {{ $log->created_at->format('Y-m-d H:i:s') }} | 
                                Updated: {{ $log->updated_at->format('Y-m-d H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
    <!-- end main content-->

@endsection
