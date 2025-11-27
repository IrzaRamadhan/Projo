@extends('partials.layouts.master')

@section('title', 'Penilaian Risiko SPBE')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Penilaian Risiko SPBE</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Penilaian Risiko</li>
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

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-shield-check-line me-2"></i>Daftar Penilaian Risiko
                    </h5>
                    <a href="{{ route('risk-assessments.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Penilaian Risiko
                    </a>
                </div>
                <div class="card-body">
                    @if($assessments->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="ri-file-list-3-line fs-1 mb-3 d-block"></i>
                            <p class="mb-3">Belum ada penilaian risiko</p>
                            <a href="{{ route('risk-assessments.create') }}" class="btn btn-sm btn-primary">
                                <i class="ri-add-line me-1"></i>Tambah Penilaian Pertama
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Judul Risiko</th>
                                        <th>Dinas</th>
                                        <th>Asset</th>
                                        <th width="120" class="text-center">Besaran</th>
                                        <th width="150" class="text-center">Kategori</th>
                                        <th width="120" class="text-center">Status</th>
                                        <th width="100" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assessments as $index => $assessment)
                                    <tr>
                                        <td class="fw-medium">{{ $assessments->firstItem() + $index }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $assessment->judul_risiko }}</div>
                                            <small class="text-muted">
                                                <i class="ri-user-line me-1"></i>{{ $assessment->user->name ?? 'N/A' }}
                                                <span class="mx-1">•</span>
                                                <i class="ri-calendar-line me-1"></i>{{ $assessment->created_at->format('d M Y') }}
                                            </small>
                                        </td>
                                        <td>{{ $assessment->dinas->nama ?? 'N/A' }}</td>
                                        <td>
                                            @if($assessment->asset)
                                                <a href="{{ route('asset-barang.show', $assessment->asset->id) }}" 
                                                   class="text-decoration-none">
                                                    <i class="ri-file-list-line me-1"></i>{{ $assessment->asset->nama_asset }}
                                                </a>
                                                <br>
                                                <small class="text-muted">{{ $assessment->asset->kode_bmd }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary-subtle text-secondary fs-6">
                                                {{ $assessment->besaran_risiko ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center">{!! $assessment->kategori_risiko_badge !!}</td>
                                        <td class="text-center">{!! $assessment->status_badge !!}</td>
                                        <td class="text-center">
                                            <div class="d-flex gap-1 justify-content-center">
                                                <a href="{{ route('risk-assessments.show', $assessment->id) }}" 
                                                   class="btn btn-sm btn-light-info"
                                                   title="Detail">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                @if(Auth::user()->role->nama === 'diskominfo')
                                                <form action="{{ route('risk-assessments.destroy', $assessment->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus penilaian risiko ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light-danger" title="Hapus">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $assessments->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
