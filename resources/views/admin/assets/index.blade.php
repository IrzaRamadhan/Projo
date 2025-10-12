@extends('partials.layouts.master')

@section('title', 'Asset Management | Arise Digital App')

@section('title-sub', 'Asset Management')
@section('pagetitle', 'Assets List')

@push('css')
<style>
    .badge-kategori-ti { background-color: #0d6efd; }
    .badge-kategori-non-ti { background-color: #6c757d; }
    .badge-kondisi-baik { background-color: #198754; }
    .badge-kondisi-rusak-ringan { background-color: #ffc107; color: #000; }
    .badge-kondisi-rusak-berat { background-color: #dc3545; }
    .badge-status-aktif { background-color: #198754; }
    .badge-status-maintenance { background-color: #fd7e14; }
    .badge-status-end-of-life { background-color: #dc3545; }
    .badge-status-akan-dihapus { background-color: #495057; }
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
                        <i class="ri-database-2-line me-2"></i>Daftar Asset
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
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('assets.index') }}" class="row g-3">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari asset..." 
                               value="{{ request('search') }}">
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
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="5%">#</th>
                                <th width="10%">Kategori</th>
                                <th width="15%">Sub Kategori</th>
                                <th width="12%">Lokasi</th>
                                <th width="12%">PJ</th>
                                <th width="12%">Unit Kerja</th>
                                <th width="10%">Kondisi</th>
                                <th width="10%">Status</th>
                                <th width="12%">Nilai</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                            <tr>
                                <td class="text-center">
                                    <span class="fw-semibold text-muted">{{ $assets->firstItem() + $loop->index }}</span>
                                </td>
                                <td>
                                    <x-asset-status-badge type="kategori" :value="$asset->kategori" />
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">{{ $asset->subKategori->nama ?? '-' }}</span>
                                        <small class="text-muted">ID: {{ $asset->id }}</small>
                                    </div>
                                </td>
                                <td>
                                    <i class="ri-map-pin-line text-muted me-1"></i>
                                    {{ $asset->lokasi->nama ?? '-' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-xs me-2">
                                            <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-6">
                                                {{ get_initials($asset->penanggungJawab->name ?? null) }}
                                            </div>
                                        </div>
                                        <span class="text-truncate" style="max-width: 100px;">
                                            {{ $asset->penanggungJawab->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <i class="ri-building-line text-muted me-1"></i>
                                    <span class="text-truncate d-inline-block" style="max-width: 100px;">
                                        {{ $asset->unitKerja->nama ?? '-' }}
                                    </span>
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
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('assets.show', $asset->id) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           data-bs-toggle="tooltip" 
                                           title="Lihat Detail">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('assets.edit', $asset->id) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit Asset">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger delete-btn" 
                                                data-bs-toggle="tooltip" 
                                                title="Hapus Asset"
                                                data-delete-url="{{ route('assets.destroy', $asset->id) }}"
                                                data-asset-name="{{ $asset->subKategori->nama ?? 'Asset ID: '.$asset->id }}">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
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

@push('scripts')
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
@endpush