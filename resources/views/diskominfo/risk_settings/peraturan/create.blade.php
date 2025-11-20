@extends('partials.layouts.master')

@section('title', 'Tambah Peraturan Risiko | Arise Digital App')

@section('title-sub', 'Manajemen Risiko SPBE')
@section('pagetitle', 'Tambah Peraturan Risiko')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="bi bi-plus-circle"></i> Tambah Peraturan Risiko</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('diskominfo.risk-settings.index') }}">Pengaturan Risiko</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('diskominfo.risk-settings.peraturan.index') }}">Peraturan Risiko</a></li>
                            <li class="breadcrumb-item active">Tambah</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Form Peraturan Risiko</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('diskominfo.risk-settings.peraturan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_peraturan" class="form-label">
                        Nama Peraturan <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           name="nama_peraturan" 
                           id="nama_peraturan" 
                           class="form-control @error('nama_peraturan') is-invalid @enderror"
                           value="{{ old('nama_peraturan') }}"
                           placeholder="Contoh: PermenPANRB No. 5 Tahun 2020"
                           required>
                    @error('nama_peraturan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="amanat" class="form-label">
                        Amanat Peraturan
                    </label>
                    <textarea name="amanat" 
                              id="amanat" 
                              rows="5"
                              class="form-control @error('amanat') is-invalid @enderror"
                              placeholder="Jelaskan amanat atau poin penting dari peraturan ini...">{{ old('amanat') }}</textarea>
                    @error('amanat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        Opsional: Ringkasan amanat atau ketentuan penting dalam peraturan
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('diskominfo.risk-settings.peraturan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
