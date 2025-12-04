@extends('partials.layouts.master')

@section('title', 'Asset Barang Management | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Daftar Asset Barang')

@push('css')
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Choices.js CSS -->
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <style>
        body,
        html {
            overflow-x: hidden !important;
        }

        .table-responsive {
            border-radius: 0.375rem;
            max-height: calc(100vh - 300px);
            overflow-y: auto;
            overflow-x: auto;
            position: relative;
        }

        .table-responsive table {
            margin-bottom: 0;
            width: 100%;
            table-layout: auto;
        }

        .table-responsive table td,
        .table-responsive table th {
            vertical-align: middle;
            white-space: normal;
            word-wrap: break-word;
        }

        .table-responsive table th {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }

        .table-responsive table td {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }

        .card,
        .card-body {
            overflow: visible !important;
        }

        .container-fluid {
            overflow-x: hidden !important;
        }

        .table-responsive .dropdown-menu {
            position: fixed !important;
            z-index: 1050;
        }

        .table-responsive .dropdown {
            position: static !important;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.375rem 0.5rem;
            white-space: normal;
            text-align: center;
        }

        .text-wrap {
            white-space: normal !important;
            word-break: break-word;
        }

        .sortable {
            cursor: pointer;
            user-select: none;
            position: relative;
        }

        .sortable:hover {
            background-color: #f8f9fa;
        }

        .sortable.asc i.ri-arrow-up-down-line::before {
            content: "\eb79" !important;
            /* ri-arrow-up-line */
            color: #0d6efd !important;
        }

        .sortable.desc i.ri-arrow-up-down-line::before {
            content: "\eb78" !important;
            /* ri-arrow-down-line */
            color: #0d6efd !important;
        }

        thead.bg-white th {
            background-color: #fff !important;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
        }

        /* Choices.js custom styling to match Bootstrap 5 */
        .modal .choices {
            margin-bottom: 0;
        }

        .modal .choices__inner {
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            min-height: 38px;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
        }

        .modal .choices__inner:hover {
            border-color: #86b7fe;
        }

        .modal .choices.is-focused .choices__inner,
        .modal .choices.is-open .choices__inner {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .modal .choices__list--dropdown {
            background-color: #ffffff;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            margin-top: 2px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            z-index: 1060 !important;
        }

        .modal .choices__list--dropdown .choices__item {
            background-color: #ffffff;
            color: #212529;
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
        }

        .modal .choices__list--dropdown .choices__item--selectable.is-highlighted {
            background-color: #0d6efd !important;
            color: #ffffff !important;
        }

        .modal .choices__list--dropdown .choices__item--selectable {
            padding-right: 1rem;
        }

        .modal .choices__list--dropdown .choices__item--selectable:hover {
            background-color: #e9ecef;
            color: #212529;
        }

        .modal .choices[data-type*="select-one"] .choices__input {
            background-color: #fff;
            border-bottom: 1px solid #ced4da;
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            color: #212529;
        }

        .modal .choices__placeholder {
            opacity: 0.5;
            color: #6c757d;
        }

        .modal .choices__list--dropdown .choices__list {
            max-height: 300px;
            overflow-y: auto;
        }

        /* Fix for dropdown appearing behind modal */
        .modal .choices__list--dropdown.is-active {
            z-index: 1060 !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <!-- Flash data holder for SweetAlert messages -->
        <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display:none">
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">
                            <i class="ri-archive-line"></i> Daftar Asset Barang
                        </h5>
                        <small class="text-muted">Total: <span id="total-assets">{{ $assets->total() }}</span> asset
                            barang</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group">
                            <a href="{{ route('asset-barang.export', request()->query()) }}" class="btn btn-success">
                                <i class="ri-file-excel-2-line me-1"></i>Export Excel
                            </a>
                            @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                <a href="{{ route('asset-barang.create') }}" class="btn btn-primary">
                                    <i class="ri-add-line me-1"></i>Tambah Asset Barang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Form -->
            <div class="card-body">
                <form id="assets-filter-form" method="GET" action="{{ route('asset-barang.index') }}" class="row g-3">
                    <div class="col-md-6">
                        <div class="position-relative">
                            <input type="text" name="search" class="form-control pe-5"
                                placeholder="Cari nama asset, kode BMD, atau nomor seri..." value="{{ request('search') }}">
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
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="non_aktif" {{ request('status') == 'non_aktif' ? 'selected' : '' }}>Non-Aktif
                            </option>
                            <option value="pending_decommission"
                                {{ request('status') == 'pending_decommission' ? 'selected' : '' }}>Pending Penonaktifan
                            </option>
                            <option value="pending_disposal"
                                {{ request('status') == 'pending_disposal' ? 'selected' : '' }}>Pending Penghapusan
                            </option>
                            <option value="pemeliharaan" {{ request('status') == 'pemeliharaan' ? 'selected' : '' }}>
                                Pemeliharaan</option>
                            <option value="rusak" {{ request('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="dihapus" {{ request('status') == 'dihapus' ? 'selected' : '' }}>Dihapus</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="ri-search-2-line"></i> Cari
                            </button>
                            <a href="{{ route('asset-barang.index') }}" class="btn btn-outline-secondary">
                                <i class="ri-refresh-line"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Assets Table -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-white">
                            <tr>
                                <th style="width: 3%;">No</th>
                                <th style="width: 12%;" class="sortable" data-sort="kode_bmd">
                                    Kode BMD & No. Seri
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 20%;" class="sortable" data-sort="nama_asset">
                                    Nama Asset
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 10%;" class="sortable" data-sort="kategori">
                                    Kategori
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 8%;">Kondisi</th>
                                <th style="width: 10%;" class="sortable" data-sort="status">
                                    Status
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 12%;">
                                    Dinas
                                </th>
                                <th style="width: 15%;" class="sortable" data-sort="nilai_perolehan">
                                    Nilai & Tgl. Perolehan
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                                <tr>
                                    <td>{{ $loop->iteration + ($assets->currentPage() - 1) * $assets->perPage() }}</td>
                                    <td>
                                        <div class="badge bg-info text-wrap">{{ $asset->kode_bmd ?? '-' }}</div>
                                        @if ($asset->nomor_seri)
                                            <small class="d-block text-muted mt-1">S/N: {{ $asset->nomor_seri }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $asset->nama_asset }}</strong>
                                        @if ($asset->assetBarang->vendor)
                                            <br><small class="text-muted"><i class="ri-store-line"></i>
                                                {{ $asset->assetBarang->vendor->nama }}</small>
                                        @endif
                                        @if ($asset->assetBarang->is_parent)
                                            <br><span class="badge bg-success badge-sm mt-1"><i class="ri-node-tree"></i>
                                                Parent</span>
                                        @elseif($asset->assetBarang->is_child)
                                            <br><span class="badge bg-info badge-sm mt-1"><i
                                                    class="ri-git-branch-line"></i> Child</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($asset->kategori)
                                            <span class="badge bg-secondary">{{ strtoupper($asset->kategori) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $kondisiColors = [
                                                'baik' => 'success',
                                                'rusak ringan' => 'warning',
                                                'rusak berat' => 'danger',
                                            ];
                                            $kondisiText = $asset->assetBarang->kondisi ?? 'baik';
                                            $color = $kondisiColors[$kondisiText] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ ucfirst($kondisiText) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'aktif' => 'success',
                                                'non_aktif' => 'secondary',
                                                'pending_decommission' => 'warning',
                                                'pending_disposal' => 'danger',
                                                'pemeliharaan' => 'info',
                                                'rusak' => 'danger',
                                                'ditolak' => 'dark',
                                                'dihapus' => 'dark',
                                            ];
                                            $statusLabels = [
                                                'pending' => 'Pending',
                                                'aktif' => 'Aktif',
                                                'non_aktif' => 'Non-Aktif',
                                                'pending_decommission' => 'Pending Penonaktifan',
                                                'pending_disposal' => 'Pending Penghapusan',
                                                'pemeliharaan' => 'Pemeliharaan',
                                                'rusak' => 'Rusak',
                                                'ditolak' => 'Ditolak',
                                                'dihapus' => 'Dihapus',
                                            ];
                                            $color = $statusColors[$asset->status] ?? 'secondary';
                                            $label = $statusLabels[$asset->status] ?? ucfirst($asset->status);
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ $label }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $dinasName = optional($asset->unitKerja->dinas)->nama;
                                            $unitName = optional($asset->unitKerja)->nama;
                                        @endphp

                                        @if ($dinasName)
                                            <strong>{{ $dinasName }}</strong>
                                            @if ($unitName)
                                                <br><small class="text-muted">{{ $unitName }}</small>
                                            @endif
                                        @elseif($unitName)
                                            <strong>{{ $unitName }}</strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($asset->assetBarang->nilai_perolehan)
                                            <strong class="text-success d-block">Rp
                                                {{ number_format($asset->assetBarang->nilai_perolehan, 0, ',', '.') }}</strong>
                                        @endif
                                        @if ($asset->assetBarang->tanggal_perolehan)
                                            <small
                                                class="text-muted">{{ \Carbon\Carbon::parse($asset->assetBarang->tanggal_perolehan)->format('d/m/Y') }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('asset-barang.show', $asset->id) }}">
                                                        <i class="ri-eye-line me-2"></i>Detail
                                                    </a>
                                                </li>
                                                @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('asset-barang.edit', $asset->id) }}">
                                                            <i class="ri-edit-line me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger delete-btn" href="#"
                                                            data-delete-url="{{ route('asset-barang.destroy', $asset->id) }}"
                                                            data-asset-name="{{ $asset->nama_asset }}">
                                                            <i class="ri-delete-bin-line me-2"></i>Hapus
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="ri-inbox-line fs-1 text-muted"></i>
                                        <p class="text-muted mt-2">Tidak ada data asset barang</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($assets->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Menampilkan {{ $assets->firstItem() }} - {{ $assets->lastItem() }} dari
                            {{ $assets->total() }} data
                        </div>
                        <div>
                            {{ $assets->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Handle delete button clicks
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-btn')) {
                    e.preventDefault();

                    const deleteBtn = e.target.closest('.delete-btn');
                    const deleteUrl = deleteBtn.getAttribute('data-delete-url');
                    const assetName = deleteBtn.getAttribute('data-asset-name');

                    if (!deleteUrl) {
                        alert('Error: URL hapus tidak ditemukan!');
                        return;
                    }

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        html: `Apakah Anda yakin ingin menghapus asset barang:<br><strong>"${assetName}"</strong>?<br><br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Menghapus Asset Barang...',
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

        // Table Sorting Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sortableHeaders = document.querySelectorAll('.sortable');

            sortableHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const sortField = this.dataset.sort;
                    const currentUrl = new URL(window.location.href);
                    const currentSort = currentUrl.searchParams.get('sort');
                    const currentOrder = currentUrl.searchParams.get('order');

                    // Toggle order
                    let newOrder = 'asc';
                    if (currentSort === sortField && currentOrder === 'asc') {
                        newOrder = 'desc';
                    }

                    // Update URL parameters
                    currentUrl.searchParams.set('sort', sortField);
                    currentUrl.searchParams.set('order', newOrder);

                    // Redirect to new URL
                    window.location.href = currentUrl.toString();
                });
            });

            // Highlight current sort column
            const currentUrl = new URL(window.location.href);
            const currentSort = currentUrl.searchParams.get('sort');
            const currentOrder = currentUrl.searchParams.get('order');

            if (currentSort) {
                const activeHeader = document.querySelector(`.sortable[data-sort="${currentSort}"]`);
                if (activeHeader) {
                    activeHeader.classList.add(currentOrder || 'asc');
                }
            }
        });
    </script>

    @push('js')
        <!-- Choices.js -->
        <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
        <script>
            // Store Choices instances
            let choicesInstances = [];

            // Initialize Choices.js for all select elements in modals
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize when modal is shown
                document.querySelectorAll('.modal').forEach(function(modal) {
                    modal.addEventListener('shown.bs.modal', function() {
                        // Destroy previous instances first
                        choicesInstances.forEach(instance => {
                            if (instance && typeof instance.destroy === 'function') {
                                instance.destroy();
                            }
                        });
                        choicesInstances = [];

                        // Initialize all select elements in this modal
                        const selects = this.querySelectorAll(
                            'select:not(.choices__input):not([data-choice])');
                        selects.forEach(function(select) {
                            // Skip if already initialized
                            if (select.classList.contains('choices__input')) {
                                return;
                            }

                            try {
                                const choiceInstance = new Choices(select, {
                                    searchEnabled: true,
                                    searchPlaceholderValue: 'Ketik untuk mencari...',
                                    noResultsText: 'Tidak ada hasil ditemukan',
                                    itemSelectText: 'Tekan untuk memilih',
                                    removeItemButton: false,
                                    shouldSort: false,
                                    position: 'bottom',
                                    renderChoiceLimit: -1
                                });

                                choicesInstances.push(choiceInstance);
                            } catch (e) {
                                console.error('Error initializing Choices.js:', e);
                            }
                        });
                    });

                    // Clean up when modal is hidden
                    modal.addEventListener('hidden.bs.modal', function() {
                        choicesInstances.forEach(instance => {
                            if (instance && typeof instance.destroy === 'function') {
                                instance.destroy();
                            }
                        });
                        choicesInstances = [];
                    });
                });
            });
        </script>
    @endpush

@endsection
