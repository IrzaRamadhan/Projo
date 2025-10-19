@extends('partials.layouts.master')

@section('title', 'Tambah Unit Kerja | Arise Digital App')
@section('title-sub', 'Unit Kerja Management')
@section('pagetitle', 'Tambah Unit Kerja Baru')
@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">
        @session('success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession
        @session('error')
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Tambah Unit Kerja Baru</h6>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="formTambahUnitKerja" method="POST" action="{{ route('unit-kerja.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_unit_kerja" class="form-label">Nama Unit Kerja <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="nama_unit_kerja" name="name" value="{{ old('name') }}" 
                                       required placeholder="Contoh: Divisi IT">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_unit_kerja" class="form-label">Kode Unit Kerja</label>
                                <input type="text" class="form-control @error('kode') is-invalid @enderror" 
                                       id="kode_unit_kerja" name="kode" value="{{ old('kode') }}" 
                                       placeholder="Contoh: IT-001">
                                @error('kode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_unit_kerja" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi_unit_kerja" name="deskripsi" rows="4" 
                                  placeholder="Deskripsi singkat unit kerja">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="btnSimpan">
                            <i class="bi bi-save me-1"></i>Simpan Unit Kerja
                        </button>
                        <a href="javascript:history.back()" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission with loading state
            const form = document.getElementById('formTambahUnitKerja');
            const submitBtn = document.getElementById('btnSimpan');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
            });
        });
    </script>
@endsection
