@extends('partials.layouts.master')

@section('title', 'Edit Kategori Risiko | Arise Digital App')
@section('title-sub', 'Manajemen Risiko')
@section('pagetitle', 'Edit Kategori Risiko')

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                Edit Kategori Risiko
                            </h6>
                            <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-light-secondary">
                                <i class="ri-arrow-left-line me-1"></i>Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('diskominfo.risk-settings.kategori.update', $kategori) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label fw-semibold">Nama Kategori <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                            id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}"
                                            required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="selera_positif" class="form-label fw-semibold">Selera Positif</label>
                                        <input type="number"
                                            class="form-control @error('selera_positif') is-invalid @enderror"
                                            id="selera_positif" name="selera_positif"
                                            value="{{ old('selera_positif', $kategori->selera_positif) }}">
                                        @error('selera_positif')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="selera_negatif" class="form-label fw-semibold">Selera Negatif</label>
                                        <input type="number"
                                            class="form-control @error('selera_negatif') is-invalid @enderror"
                                            id="selera_negatif" name="selera_negatif"
                                            value="{{ old('selera_negatif', $kategori->selera_negatif) }}">
                                        @error('selera_negatif')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                                value="1"
                                                {{ old('is_active', $kategori->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="is_active">
                                                Status Aktif
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Kategori
                                </button>
                                <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-light-secondary">
                                    <i class="ri-close-line me-1"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
