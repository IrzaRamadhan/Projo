@extends('partials.layouts.master')

@section('title', 'Tambah Vendor | Arise Digital App')
@section('title-sub', 'Vendor Management')
@section('pagetitle', 'Tambah Vendor Baru')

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
                <h6 class="mb-0">Tambah Vendor Baru</h6>
                <a href="javascript:history.back()" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <form id="formTambahVendor" method="POST" action="{{ route('vendor.store') }}">
                @csrf
                
                @if(request('redirect_to'))
                    <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
                @endif
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="nama_vendor" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama_vendor" name="nama" value="{{ old('nama') }}" 
                                   required placeholder="Contoh: PT Maju Mundur">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-md-12 d-flex justify-content-end mt-8">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="btnSimpan">
                            <i class="bi bi-save me-1"></i>Simpan Vendor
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
        const form = document.getElementById('formTambahVendor');
        const submitBtn = document.getElementById('btnSimpan');
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
        });
    });
</script>
@endsection
