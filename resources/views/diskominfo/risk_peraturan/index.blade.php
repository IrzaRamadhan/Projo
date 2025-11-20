@extends('partials.layouts.master')

@section('title', 'Kelola Peraturan Risiko')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Kelola Peraturan Risiko</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item">Manajemen Risiko</li>
                        <li class="breadcrumb-item active">Peraturan Risiko</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ri-book-2-line me-2"></i>Daftar Peraturan & Regulasi
                    </h5>
                    <a href="{{ route('diskominfo.risk-peraturan.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Peraturan
                    </a>
                </div>
                <div class="card-body">
                    @if($peraturan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Nama Peraturan</th>
                                    <th>Amanat/Isi Peraturan</th>
                                    <th width="10%">Dibuat</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peraturan as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $peraturan->firstItem() + $index }}</td>
                                    <td><strong>{{ $item->nama_peraturan }}</strong></td>
                                    <td>{{ Str::limit($item->amanat ?? '-', 150) }}</td>
                                    <td><small>{{ $item->created_at->format('d M Y') }}</small></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('diskominfo.risk-peraturan.edit', $item) }}" 
                                               class="btn btn-warning"
                                               title="Edit">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                            <form action="{{ route('diskominfo.risk-peraturan.destroy', $item) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus peraturan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $peraturan->links() }}
                    </div>
                    @else
                    <div class="alert alert-info mb-0">
                        <i class="ri-information-line me-2"></i>Belum ada peraturan yang terdaftar.
                        <a href="{{ route('diskominfo.risk-peraturan.create') }}" class="alert-link">Tambah peraturan pertama</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
