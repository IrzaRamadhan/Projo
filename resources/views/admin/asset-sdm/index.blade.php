@extends('partials.layouts.master')

@section('title', 'Asset SDM Management | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Daftar Asset SDM')

@push('css')
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body,
        html {
            overflow-x: hidden !important;
        }

        .table-responsive {
            border-radius: 0.375rem;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive table {
            margin-bottom: 0;
            min-width: 1200px;
            white-space: nowrap;
        }

        .table-responsive table td,
        .table-responsive table th {
            vertical-align: middle;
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
            z-index: 9999 !important;
            min-width: 150px;
            transform: translateX(-20%) !important;
        }

        .table-responsive .dropdown {
            position: static !important;
        }

        .dropdown.show .dropdown-menu {
            display: block !important;
            position: fixed !important;
            z-index: 9999 !important;
        }

        .dropdown-toggle::after {
            border: none !important;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.15s ease-in-out;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        /* Override any container z-index conflicts */
        .container-fluid,
        .card,
        .card-body,
        .table-responsive {
            position: relative;
            z-index: auto !important;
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
                            <i class="ri-team-line"></i> Daftar Asset SDM
                        </h5>
                        <small class="text-muted">Total: <span id="total-assets">{{ $assets->total() }}</span> asset
                            SDM</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group">
                            <a href="{{ route('asset-sdm.export', request()->query()) }}" class="btn btn-success">
                                <i class="ri-file-excel-2-line me-1"></i>Export Excel
                            </a>
                            @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                <a href="{{ route('asset-sdm.create') }}" class="btn btn-primary">
                                    <i class="ri-add-line me-1"></i>Tambah Asset SDM
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Form -->
            <div class="card-body">
                <form id="assets-filter-form" method="GET" action="{{ route('asset-sdm.index') }}" class="row g-3">
                    <div class="col-md-8">
                        <div class="position-relative">
                            <input type="text" name="search" class="form-control pe-5"
                                placeholder="Cari nama asset, kode BMD, NIP, atau jabatan..."
                                value="{{ request('search') }}">
                            <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                <i class="ri-search-2-line text-muted"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="non-aktif" {{ request('status') == 'non-aktif' ? 'selected' : '' }}>Non-Aktif
                            </option>
                            <option value="pemeliharaan" {{ request('status') == 'pemeliharaan' ? 'selected' : '' }}>
                                Pemeliharaan</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="ri-search-2-line"></i> Cari
                            </button>
                            <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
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
                                <th style="width: 50px;">No</th>

                                <th class="sortable" data-sort="nama_asset">
                                    Nama Asset
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 180px;" class="sortable" data-sort="nip">
                                    NIP
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 200px;">Jabatan</th>
                                <th style="width: 150px;">Unit Kerja</th>
                                <th style="width: 120px;">Dinas</th>
                                {{-- <th style="width: 150px;">Lokasi</th> --}}
                                <th style="width: 120px;" class="sortable" data-sort="status">
                                    Status
                                    <i class="ri-arrow-up-down-line ms-1 text-muted"></i>
                                </th>
                                <th style="width: 100px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                                <tr>
                                    <td>{{ $loop->iteration + ($assets->currentPage() - 1) * $assets->perPage() }}</td>

                                    <td>
                                        <strong>{{ $asset->nama_asset }}</strong>
                                        @if ($asset->kategori)
                                            <br><small
                                                class="badge bg-secondary mt-1">{{ strtoupper($asset->kategori) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $asset->assetSdm->nip ?? '-' }}</td>
                                    <td>{{ $asset->assetSdm->jabatan->nama ?? '-' }}</td>
                                    <td>{{ $asset->unitKerja->nama ?? '-' }}</td>
                                    <td>{{ $asset->unitKerja->dinas->nama ?? '-' }}</td>
                                    {{-- <td>{{ $asset->lokasi->nama ?? '-' }}</td> --}}
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'aktif' => 'success',
                                                'non-aktif' => 'secondary',
                                                'pemeliharaan' => 'info',
                                                'ditolak' => 'dark',
                                            ];
                                            $color = $statusColors[$asset->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ ucfirst($asset->status) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                                id="dropdownMenuButton{{ $asset->id }}" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="ri-more-2-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end"
                                                aria-labelledby="dropdownMenuButton{{ $asset->id }}">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('asset-sdm.show', $asset->id) }}">
                                                        <i class="ri-eye-line me-2"></i>Detail
                                                    </a>
                                                </li>
                                                @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('asset-sdm.edit', $asset->id) }}">
                                                            <i class="ri-edit-line me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger delete-btn" href="#"
                                                            data-delete-url="{{ route('asset-sdm.destroy', $asset->id) }}"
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
                                    <td colspan="10" class="text-center py-4">
                                        <i class="ri-inbox-line fs-1 text-muted"></i>
                                        <p class="text-muted mt-2">Tidak ada data asset SDM</p>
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

            // Ensure dropdown items work properly and fix positioning
            document.querySelectorAll('.dropdown-item').forEach(function(item) {
                if (!item.classList.contains('delete-btn')) {
                    item.addEventListener('click', function(e) {
                        if (this.href && this.href !== '#') {
                            e.stopPropagation();
                            window.location.href = this.href;
                        }
                    });
                }
            });

            // Fix dropdown positioning dynamically
            document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
                toggle.addEventListener('click', function(e) {
                    const dropdownMenu = this.nextElementSibling;
                    if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                        // Get button position
                        const rect = this.getBoundingClientRect();

                        // Position dropdown menu
                        setTimeout(() => {
                            dropdownMenu.style.position = 'fixed';
                            dropdownMenu.style.top = (rect.bottom + 5) + 'px';
                            dropdownMenu.style.left = (rect.right - 150) + 'px';
                            dropdownMenu.style.zIndex = '9999';
                        }, 10);
                    }
                });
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
                        html: `Apakah Anda yakin ingin menghapus asset SDM:<br><strong>"${assetName}"</strong>?<br><br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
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
                                title: 'Menghapus Asset SDM...',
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
@endsection
