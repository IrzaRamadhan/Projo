@extends('partials.layouts.master')

@section('title', 'Tambah Sub Kategori | Arise Digital App')
@section('title-sub', 'Sub Kategori Management')
@section('pagetitle', 'Tambah Sub Kategori Baru')

@section('content')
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
                    <h6 class="mb-0">Tambah Sub Kategori Baru</h6>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="formTambahSubKategori" method="POST" action="{{ route('sub-kategori.store') }}">
                    @csrf

                    @if (request('redirect_to'))
                        <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="nama_sub_kategori" class="form-label">Nama Sub Kategori <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama_sub_kategori" name="nama" value="{{ old('nama') }}" required
                                    placeholder="Contoh: Laptop">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 d-flex justify-content-end mt-8">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="btnSimpan">
                                <i class="bi bi-save me-1"></i>Simpan Sub Kategori
                            </button>
                            <a href="javascript:history.back()" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formTambahSubKategori');
            const submitBtn = document.getElementById('btnSimpan');
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
            });
        });
    </script>
@endsection
