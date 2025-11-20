@extends('partials.layouts.master')

@section('title', 'Peraturan Risiko | Arise Digital App')

@section('title-sub', 'Manajemen Risiko SPBE')
@section('pagetitle', 'Peraturan Risiko')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="bi bi-file-earmark-text"></i> Daftar Peraturan Risiko</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('diskominfo.risk-settings.index') }}">Pengaturan Risiko</a></li>
                            <li class="breadcrumb-item active">Peraturan Risiko</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('diskominfo.risk-settings.peraturan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Peraturan
                    </a>
                    <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Peraturan</h5>
        </div>
        <div class="card-body">
            @if($peraturan->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%">Nama Peraturan</th>
                                <th width="40%">Amanat</th>
                                <th width="15%">Dibuat Oleh</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peraturan as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $peraturan->firstItem() + $index }}</td>
                                    <td><strong>{{ $item->nama_peraturan }}</strong></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 400px;" title="{{ $item->amanat }}">
                                            {{ $item->amanat ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ $item->creator->name ?? '-' }}</small><br>
                                        <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('diskominfo.risk-settings.peraturan.edit', $item->id) }}" 
                                               class="btn btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger" 
                                                    onclick="confirmDelete({{ $item->id }})"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <form id="delete-form-{{ $item->id }}" 
                                              action="{{ route('diskominfo.risk-settings.peraturan.destroy', $item->id) }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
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
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Belum ada peraturan risiko yang terdaftar.
                    <a href="{{ route('diskominfo.risk-settings.peraturan.create') }}" class="alert-link">Tambah peraturan pertama</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus peraturan ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
