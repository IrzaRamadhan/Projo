@extends('partials.layouts.master')

@section('title', 'SDM Management | Arise Digital App')

@section('title-sub', 'SDM Management')
@section('pagetitle', 'Daftar SDM')

@push('css')
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<style>
    body, html {
        overflow-x: hidden !important;
    }
    
    .table-responsive {
        border-radius: 0.375rem;
        overflow: visible !important;
    }
    
    .table-responsive table {
        margin-bottom: 0;
        table-layout: auto;
    }
    
    .card, .card-body {
        overflow: visible !important;
    }
    
    .container-fluid {
        overflow-x: hidden !important;
    }
    
    .table-responsive .dropdown-menu {
        position: absolute !important;
        z-index: 1050;
    }
    
    .table-responsive .dropdown {
        position: relative !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Flash data holder for SweetAlert messages -->
    <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display:none"></div>
    
    <!-- Main Card -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title mb-0">
                        <i class="ri-user-settings-line"></i> Daftar SDM
                    </h5>
                    <small class="text-muted">Total: <span id="total-sdm">{{ $sdmList->total() }}</span> SDM</small>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group">
                        <a href="{{ route('sdm.export', request()->query()) }}" class="btn btn-success">
                            <i class="ri-file-excel-2-line me-1"></i>Export Excel
                        </a>
                        @if(in_array(auth()->user()->role->name, ['opd', 'diskominfo']))
                        <a href="{{ route('sdm.create') }}" class="btn btn-primary">
                            <i class="ri-add-line me-1"></i>Tambah SDM
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Form -->
        <div class="card-body">
            <form id="sdm-filter-form" method="GET" action="{{ route('sdm.index') }}" class="row g-3">
                <input type="hidden" name="sort" value="{{ request('sort', '') }}">
                <input type="hidden" name="direction" value="{{ request('direction', '') }}">
                <div class="col-md-3">
                    <div class="position-relative">
                        <input type="text" name="search" class="form-control pe-5" 
                               placeholder="Cari nama, NIP, atau jabatan..." 
                               value="{{ request('search') }}">
                        <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                            <i class="ri-search-2-line text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="status_kepegawaian" class="form-select">
                        <option value="">Semua Status Kepegawaian</option>
                        <option value="ASN" {{ request('status_kepegawaian') == 'ASN' ? 'selected' : '' }}>ASN</option>
                        <option value="Non-ASN" {{ request('status_kepegawaian') == 'Non-ASN' ? 'selected' : '' }}>Non-ASN</option>
                        <option value="Kontrak" {{ request('status_kepegawaian') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                        <option value="Magang" {{ request('status_kepegawaian') == 'Magang' ? 'selected' : '' }}>Magang</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status_sdm" class="form-select">
                        <option value="">Semua Status SDM</option>
                        <option value="Aktif" {{ request('status_sdm') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ request('status_sdm') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="Mutasi" {{ request('status_sdm') == 'Mutasi' ? 'selected' : '' }}>Mutasi</option>
                        <option value="Pensiun" {{ request('status_sdm') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tingkat_risiko_sdm" class="form-select">
                        <option value="">Semua Tingkat Risiko</option>
                        <option value="Low" {{ request('tingkat_risiko_sdm') == 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ request('tingkat_risiko_sdm') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ request('tingkat_risiko_sdm') == 'High' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <select name="per_page" class="form-select" title="Items per page">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="btn-group w-100">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="ri-search-2-line"></i>
                        </button>
                        <a href="{{ route('sdm.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- SDM Table -->
        <div class="card-body" id="sdm-table-container">
            @include('admin.sdm.partials.table', ['sdmList' => $sdmList])
        </div>
    </div>
</div>
</main> 
@endsection

@section('js')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    // Delete button handlers
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            e.preventDefault();
            
            const deleteBtn = e.target.closest('.delete-btn');
            const deleteUrl = deleteBtn.getAttribute('data-delete-url');
            const sdmName = deleteBtn.getAttribute('data-sdm-name');
            
            if (!deleteUrl) {
                alert('Error: URL hapus tidak ditemukan!');
                return;
            }
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `Apakah Anda yakin ingin menghapus SDM:<br><strong>"${sdmName}"</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus SDM...',
                        text: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = deleteUrl;
                    form.style.display = 'none';
                    
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken || '{{ csrf_token() }}';
                    form.appendChild(csrfInput);
                    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });

    // Show SweetAlert for session messages
    const flash = document.getElementById('flash-data');
    if (flash) {
        const successMsg = flash.dataset.success;
        const errorMsg = flash.dataset.error;
        if (successMsg) {
            setTimeout(function() {
                Swal.fire({
                    title: 'Berhasil!',
                    text: successMsg,
                    icon: 'success',
                    confirmButtonColor: '#198754',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
            }, 100);
        }
        if (errorMsg) {
            setTimeout(function() {
                Swal.fire({
                    title: 'Error!',
                    text: errorMsg,
                    icon: 'error',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                });
            }, 100);
        }
    }
});
</script>
@endsection
