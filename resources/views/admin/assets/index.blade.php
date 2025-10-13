@extends('partials.layouts.master')

@section('title', 'Asset Management | Arise Digital App')

@section('title-sub', 'Asset Management')
@section('pagetitle', 'Daftar Asset')

@push('css')
<style>
    /* Custom styles for asset table */
    .table-responsive {
        border-radius: 0.375rem;
        overflow: hidden;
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
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-check-circle-line me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- Main Card -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title mb-0">
                        <i class="ri-folder-2-line"></i> Daftar Asset
                    </h5>
                    <small class="text-muted">Total: {{ $assets->total() }} asset</small>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('assets.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Asset
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter & Search Form -->
        <div class="card-body">
            <form method="GET" action="{{ route('assets.index') }}" class="row g-3">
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
        <div class="card-body">
            @if($assets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="">
                            <tr>
                                <th class="text-center" width="4%">#</th>
                                <th width="12%">Kode BMD & No. Seri</th>
                                <th width="20%">Nama Asset</th>
                                <th width="8%">Kategori</th>
                                <th width="8%">Kondisi</th>
                                <th width="8%">Status</th>
                                <th width="12%">Nilai & Tgl. Perolehan</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                            <tr>
                                <td class="text-center">
                                    <span class="fw-semibold text-muted">{{ $assets->firstItem() + $loop->index }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-primary">{{ $asset->kode_bmd ?? '-' }}</span>
                                        @if($asset->nomor_seri)
                                            <small class="text-muted">S/N: {{ $asset->nomor_seri }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-dark">{{ $asset->nama_aset }}</span>
                                        <!-- <small class="text-muted">{{ $asset->subKategori->nama ?? '-' }}</small> -->
                                    </div>
                                </td>
                                <td>
                                    <x-asset-status-badge type="kategori" :value="$asset->kategori" />
                                </td>

                                <td>
                                    <x-asset-status-badge type="kondisi" :value="$asset->kondisi" />
                                </td>
                                <td>
                                    <x-asset-status-badge type="status" :value="$asset->status" />
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">{{ format_currency($asset->nilai_perolehan) }}</span>
                                        <small class="text-muted">{{ format_date_id($asset->tanggal_perolehan) }}</small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-2-fill"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('assets.show', $asset->id) }}">
                                                    <i class="ri-eye-line me-2"></i>Lihat Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('assets.edit', $asset->id) }}">
                                                    <i class="ri-edit-line me-2"></i>Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" 
                                                        class="dropdown-item text-danger delete-btn"
                                                        data-delete-url="{{ route('assets.destroy', $asset->id) }}"
                                                        data-asset-name="{{ $asset->nama_aset ?? 'Asset ID: '.$asset->id }}">
                                                    <i class="ri-delete-bin-line me-2"></i>Hapus
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="ri-database-line fs-1 text-muted mb-2"></i>
                                        <h6 class="text-muted">Tidak ada data asset</h6>
                                        <p class="text-muted">Silakan tambah asset baru atau ubah filter pencarian</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Menampilkan {{ $assets->firstItem() ?? 0 }} sampai {{ $assets->lastItem() ?? 0 }} 
                        dari {{ $assets->total() }} asset
                    </div>
                    <div>
                        {{ $assets->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="ri-database-line display-4 text-muted"></i>
                    </div>
                    <h5 class="text-muted">Belum ada asset</h5>
                    <p class="text-muted mb-4">Mulai dengan menambahkan asset pertama Anda</p>
                    <a href="{{ route('assets.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Asset Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</main>
</div>

@endsection

@section('scripts')
<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});

// Handle delete button clicks
document.addEventListener('DOMContentLoaded', function() {
    // Delete button handlers
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const deleteUrl = this.getAttribute('data-delete-url');
            const assetName = this.getAttribute('data-asset-name');
            
            if (confirm(`Apakah Anda yakin ingin menghapus asset "${assetName}"?\n\nData yang dihapus tidak dapat dikembalikan.`)) {
                // Create form for DELETE request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                
                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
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
    });
});

// Search form enhancement
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        // Auto-submit search after 500ms delay
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 3 || this.value.length === 0) {
                    this.closest('form').submit();
                }
            }, 500);
        });
    }
});
</script>
@endsection