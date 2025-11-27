@extends('partials.layouts.master')

@section('title', 'Asset Management | Arise Digital App')

@section('title-sub', 'Asset Management')
@section('pagetitle', 'Daftar Asset')

@push('css')
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<style>
    /* Prevent all horizontal scrollbars */
    body, html {
        overflow-x: hidden !important;
    }
    
    /* Custom styles for asset table */
    .table-responsive {
        border-radius: 0.375rem;
        overflow: visible !important;
    }
    
    /* Prevent table from causing horizontal scroll */
    .table-responsive table {
        margin-bottom: 0;
        table-layout: auto;
    }
    
    /* Parent containers should also allow overflow */
    .card, .card-body {
        overflow: visible !important;
    }
    
    .container-fluid {
        overflow-x: hidden !important;
    }
    
    /* Fix dropdown positioning to prevent overflow */
    .table-responsive .dropdown-menu {
        position: absolute !important;
        z-index: 1050;
    }
    
    /* Ensure dropdown toggle doesn't cause scroll */
    .table-responsive .dropdown {
        position: relative !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.5rem;
    }

    .avatar-xs {
        width: 2rem;
        height: 2rem;
    }

    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .bg-soft-primary {
        background-color: rgba(13, 110, 253, 0.1);
    }

    /* Sortable column styles */
    .sortable a {
        cursor: pointer;
        user-select: none;
    }

    .sortable a:hover {
        color: #0d6efd !important;
    }

    .sort-icon {
        font-size: 0.875rem;
        transition: color 0.2s;
    }

    .sortable a:hover .sort-icon {
        color: #0d6efd !important;
    }

    /* Dropdown sorting styles */
    .sortable .dropdown-menu {
        min-width: 220px;
    }

    .sortable .dropdown-item {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }

    .sortable .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }

    .sortable .dropdown-item .badge {
        font-size: 0.7rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .sortable .dropdown-toggle::after {
        display: none;
    }

    /* Sort direction label in header */
    .sortable th small {
        line-height: 1.2;
        margin-top: 2px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Flash data holder for SweetAlert messages -->
    <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display:none"></div>
    <!-- Alert Messages will be handled by SweetAlert -->
    <!-- Main Card -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title mb-0">
                        <i class="ri-folder-2-line"></i> Daftar Asset
                    </h5>
                    <small class="text-muted">Total: <span id="total-assets">{{ $assets->total() }}</span> asset</small>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('assets.export', request()->all()) }}" class="btn btn-success me-2">
                        <i class="ri-file-excel-2-line me-1"></i>Export Excel
                    </a>
                    @if(in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                    <a href="{{ route('assets.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Asset
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Filter & Search Form -->
        <div class="card-body">
            <form id="assets-filter-form" method="GET" action="{{ route('assets.index') }}" class="row g-3">
                <!-- Hidden inputs for sorting -->
                <input type="hidden" name="sort" value="{{ request('sort', '') }}">
                <input type="hidden" name="direction" value="{{ request('direction', '') }}">
                <div class="col-md-4">
                    <div class="position-relative">
                        <input type="text" name="search" class="form-control pe-5" 
                               placeholder="Cari nama asset, kode BMD, atau nomor seri..." 
                               value="{{ request('search') }}">
                        <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                            <i class="ri-search-2-line text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="ti" {{ request('kategori') == 'ti' ? 'selected' : '' }}>TI</option>
                        <option value="non-ti" {{ request('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="end-of-life" {{ request('status') == 'end-of-life' ? 'selected' : '' }}>End of Life</option>
                        <option value="akan-dihapus" {{ request('status') == 'akan-dihapus' ? 'selected' : '' }}>Akan Dihapus</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kondisi" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak-ringan" {{ request('kondisi') == 'rusak-ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak-berat" {{ request('kondisi') == 'rusak-berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="btn-group w-100">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="ri-search-2-line"></i>
                        </button>
                        <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <!-- Assets Table -->
        <div class="card-body" id="assets-table-container">
            @include('admin.assets.partials.table', ['assets' => $assets])
        </div>
    </div>

</div>
</main>

@endsection

@section('js')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Initialize tooltips and alerts
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});



// Handle delete button clicks
document.addEventListener('DOMContentLoaded', function() {
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    // Delete button handlers using event delegation to handle dynamically loaded content
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            e.preventDefault();
            
            const deleteBtn = e.target.closest('.delete-btn');
            const deleteUrl = deleteBtn.getAttribute('data-delete-url');
            const assetName = deleteBtn.getAttribute('data-asset-name');
            
            console.log('Delete URL:', deleteUrl); // Debug log
            console.log('Asset Name:', assetName); // Debug log
            console.log('CSRF Token:', csrfToken); // Debug log
            
            if (!deleteUrl) {
                alert('Error: URL hapus tidak ditemukan!');
                return;
            }
            
            // Show SweetAlert confirmation dialog
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `Apakah Anda yakin ingin menghapus asset:<br><strong>"${assetName}"</strong>?<br><br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                reverseButtons: true,
                focusCancel: true,
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    Swal.fire({
                        title: 'Menghapus Asset...',
                        text: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Create form for DELETE request
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = deleteUrl;
                    form.style.display = 'none';
                    
                    // Add CSRF token
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken || '{{ csrf_token() }}';
                    form.appendChild(csrfInput);
                    
                    // Add method spoofing for DELETE
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);
                    
                    // Submit form
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });
});

// Search form enhancement
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('assets-filter-form');
    const container = document.getElementById('assets-table-container');
    const totalEl = document.getElementById('total-assets');

    function buildUrl(baseUrl, params) {
        const url = new URL(baseUrl, window.location.origin);
        Object.keys(params).forEach(k => {
            if (params[k] !== null && params[k] !== undefined && params[k] !== '') {
                url.searchParams.set(k, params[k]);
            } else {
                url.searchParams.delete(k);
            }
        });
        return url;
    }

    async function fetchTable(params) {
        const url = buildUrl(form.action, params);
        // Update address bar without reload
        window.history.replaceState({}, '', url.toString());
        container.classList.add('opacity-50');
        try {
            const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await res.text();
            container.innerHTML = html;
            // Update total count if provided
            const meta = container.querySelector('#assets-meta');
            if (meta && totalEl) {
                const total = meta.getAttribute('data-total');
                if (total) totalEl.textContent = total;
            }
        } catch (e) {
            console.error('Gagal memuat data assets:', e);
        } finally {
            container.classList.remove('opacity-50');
        }
    }

    if (form && container) {
        let debounce;

        // Debounced real-time input for search and inputs
        form.addEventListener('input', function(e) {
            const target = e.target;
            if (!['INPUT', 'SELECT'].includes(target.tagName)) return;
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                const params = Object.fromEntries(new FormData(form).entries());
                const searchVal = (params.search || '').toString();
                if ((target.name === 'search' && (searchVal.length >= 3 || searchVal.length === 0)) || target.tagName === 'SELECT') {
                    delete params.page; // reset to first page when typing/changing filters
                    fetchTable(params);
                }
            }, 350);
        });

        // Change event for selects (immediate)
        form.addEventListener('change', function(e) {
            const target = e.target;
            if (target.tagName === 'SELECT') {
                const params = Object.fromEntries(new FormData(form).entries());
                delete params.page;
                fetchTable(params);
            }
        });

        // Prevent default submit to keep AJAX behavior
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const params = Object.fromEntries(new FormData(form).entries());
            fetchTable(params);
        });

        // Intercept pagination clicks
        document.addEventListener('click', function(e) {
            const a = e.target.closest('#assets-table-container .pagination a');
            if (a) {
                e.preventDefault();
                const url = new URL(a.href);
                const params = Object.fromEntries(new FormData(form).entries());
                const page = url.searchParams.get('page');
                if (page) params.page = page;
                fetchTable(params);
            }
        });

        // Handle sorting clicks (both direct links and dropdown items)
        document.addEventListener('click', function(e) {
            // Check if click is on a dropdown item with data-sort
            const dropdownItem = e.target.closest('.dropdown-menu a[data-sort]');
            if (dropdownItem) {
                e.preventDefault();
                const sortField = dropdownItem.getAttribute('data-sort');
                const params = Object.fromEntries(new FormData(form).entries());
                
                // Get current sort and direction from URL
                const urlParams = new URLSearchParams(window.location.search);
                const currentSort = urlParams.get('sort');
                const currentDirection = urlParams.get('direction') || 'desc';
                
                // Toggle direction if clicking on the same column
                if (currentSort === sortField) {
                    params.direction = currentDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    params.direction = 'asc';
                }
                
                params.sort = sortField;
                delete params.page; // Reset to first page when sorting
                fetchTable(params);
                return;
            }

            // Check if click is on a direct sortable link (not dropdown)
            const sortLink = e.target.closest('.sortable > a[data-sort]');
            if (sortLink) {
                e.preventDefault();
                const sortField = sortLink.getAttribute('data-sort');
                const params = Object.fromEntries(new FormData(form).entries());
                
                // Get current sort and direction from URL
                const urlParams = new URLSearchParams(window.location.search);
                const currentSort = urlParams.get('sort');
                const currentDirection = urlParams.get('direction') || 'desc';
                
                // Toggle direction if clicking on the same column
                if (currentSort === sortField) {
                    params.direction = currentDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    params.direction = 'asc';
                }
                
                params.sort = sortField;
                delete params.page; // Reset to first page when sorting
                fetchTable(params);
            }
        });
    }

    // Show SweetAlert for session messages via data attributes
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

    // Handle approve asset button
    document.addEventListener('click', function(e) {
        const approveBtn = e.target.closest('.approve-asset-btn');
        if (approveBtn) {
            const assetId = approveBtn.dataset.assetId;
            const assetName = approveBtn.dataset.assetName;
            
            Swal.fire({
                title: 'Setujui Asset?',
                html: `Apakah Anda yakin ingin menyetujui asset <strong>${assetName}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Setujui',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ route('assets.index') }}/${assetId}/approve`;
                    form.innerHTML = `@csrf`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });

    // Handle reject asset button
    document.addEventListener('click', function(e) {
        const rejectBtn = e.target.closest('.reject-asset-btn');
        if (rejectBtn) {
            const assetId = rejectBtn.dataset.assetId;
            const assetName = rejectBtn.dataset.assetName;
            
            Swal.fire({
                title: 'Tolak Asset?',
                html: `<p>Masukkan alasan penolakan untuk asset <strong>${assetName}</strong>:</p>`,
                input: 'textarea',
                inputPlaceholder: 'Masukkan catatan penolakan...',
                inputAttributes: {
                    'aria-label': 'Masukkan catatan penolakan',
                    'style': 'min-height: 100px;'
                },
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Catatan penolakan wajib diisi!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ route('assets.index') }}/${assetId}/reject`;
                    form.innerHTML = `
                        @csrf
                        <input type="hidden" name="catatan_verifikasi" value="${result.value}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });
});
</script>
@endsection