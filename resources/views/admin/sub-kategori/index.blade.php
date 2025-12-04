@extends('partials.layouts.master')

@section('title', 'Sub Kategori | Arise Digital App')

@section('title-sub', 'Master Data')
@section('pagetitle', 'Sub Kategori')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/air-datepicker/air-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .sortable a {
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }

        .sortable a:hover {
            color: #0d6efd !important;
        }

        .sort-icon {
            font-size: 0.875rem;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
        }

        .sortable a:hover .sort-icon {
            color: #0d6efd !important;
        }

        #sub-kategori-table-container {
            transition: opacity 0.3s ease;
        }

        #sub-kategori-table-container.opacity-50 {
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}"
                    style="display:none;"></div>

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                Sub Kategori <span class="badge bg-secondary-subtle text-secondary ms-1"
                                    id="total-sub-kategoris">{{ $subKategoris->total() }}</span>
                            </h6>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <a href="{{ route('admin.sub-kategori.export', request()->all()) }}"
                                    class="btn btn-success">
                                    <i class="ri-file-excel-2-line me-1"></i>Export Excel
                                </a>
                                <a href="{{ route('sub-kategori.create') }}" class="btn btn-light-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Sub Kategori
                                </a>
                                <button id="bulkDeleteBtn" type="button" class="btn btn-light-danger d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Delete Selected
                                    <span class="badge bg-white text-danger rounded-pill ms-2 d-none"
                                        id="selectedCount">0</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Search & Filter -->
                    <div class="card-body border-bottom">
                        <form id="sub-kategori-filter-form" method="GET" action="{{ route('admin.sub-kategori.index') }}"
                            class="row g-3">
                            <input type="hidden" name="sort" value="{{ request('sort', '') }}">
                            <input type="hidden" name="direction" value="{{ request('direction', '') }}">
                            <div class="col-md-6">
                                <div class="position-relative">
                                    <input type="text" name="search" class="form-control pe-5"
                                        placeholder="Cari nama sub kategori..." value="{{ request('search') }}">
                                    <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                        <i class="ri-search-2-line text-muted"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="btn-group w-100">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="ri-search-2-line"></i> Cari
                                    </button>
                                    <a href="{{ route('admin.sub-kategori.index') }}" class="btn btn-outline-secondary">
                                        <i class="ri-refresh-line"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-box table-responsive" id="sub-kategori-table-container">
                            @include('admin.sub-kategori.partials.table', [
                                'subKategoris' => $subKategoris,
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/air-datepicker/air-datepicker.js') }}"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        const ToastMixin = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-sub-kategori-btn');
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');

            function updateBulkUI() {
                const selected = Array.from(rowCheckboxes).filter(cb => cb.checked);
                const count = selected.length;
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.classList.toggle('d-none', count === 0);
                    if (count > 0) {
                        bulkDeleteBtn.classList.add('btn-danger');
                        bulkDeleteBtn.classList.remove('btn-light-danger');
                    } else {
                        bulkDeleteBtn.classList.add('btn-light-danger');
                        bulkDeleteBtn.classList.remove('btn-danger');
                    }
                }
                if (selectedCount) {
                    selectedCount.textContent = count;
                    selectedCount.classList.toggle('d-none', count === 0);
                }
                if (rowCheckboxes.length) {
                    selectAllCheckbox.checked = count === rowCheckboxes.length;
                    selectAllCheckbox.indeterminate = count > 0 && count < rowCheckboxes.length;
                }
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
                    updateBulkUI();
                });
            }
            rowCheckboxes.forEach(cb => cb.addEventListener('change', updateBulkUI));

            if (bulkDeleteBtn) {
                bulkDeleteBtn.addEventListener('click', function() {
                    const ids = Array.from(rowCheckboxes).filter(cb => cb.checked).map(cb => cb
                        .getAttribute('data-id'));
                    if (ids.length === 0) return;
                    Swal.fire({
                        title: 'Hapus sub kategori terpilih?',
                        html: `Anda akan menghapus <strong>${ids.length}</strong> data terpilih.<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.sub-kategori.bulk-destroy') }}`;
                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = '{{ csrf_token() }}';
                            const method = document.createElement('input');
                            method.type = 'hidden';
                            method.name = '_method';
                            method.value = 'DELETE';
                            form.appendChild(csrf);
                            form.appendChild(method);
                            ids.forEach(id => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'ids[]';
                                input.value = id;
                                form.appendChild(input);
                            });
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            }
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const formId = this.getAttribute('data-form-id');
                    const name = this.getAttribute('data-sub-kategori-name');

                    Swal.fire({
                        title: 'Yakin hapus?',
                        html: `Anda akan menghapus sub kategori <strong>"${name}"</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        }
                    });
                });
            });
            updateBulkUI();
        });

        // Show success/error toast based on session flash messages
        const flashEl = document.getElementById('flash-data');
        if (flashEl) {
            const successMsg = flashEl.dataset.success;
            const errorMsg = flashEl.dataset.error;
            if (successMsg) {
                ToastMixin.fire({
                    icon: 'success',
                    title: successMsg
                });
            }
            if (errorMsg) {
                ToastMixin.fire({
                    icon: 'error',
                    title: errorMsg
                });
            }
        }

        // AJAX Search, Sort, and Pagination
        const container = document.getElementById('sub-kategori-table-container');
        const form = document.getElementById('sub-kategori-filter-form');
        const totalEl = document.getElementById('total-sub-kategoris');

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
            const url = buildUrl('{{ route('admin.sub-kategori.index') }}', params);
            window.history.replaceState({}, '', url.toString());
            container.classList.add('opacity-50');
            try {
                const res = await fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const html = await res.text();
                container.innerHTML = html;

                const tooltipTriggerList = [].slice.call(container.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });

                initializeTableHandlers();
            } catch (e) {
                console.error('Gagal memuat data:', e);
            } finally {
                container.classList.remove('opacity-50');
            }
        }

        function initializeTableHandlers() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');
            const deleteButtons = document.querySelectorAll('.delete-sub-kategori-btn');

            function updateBulkUI() {
                const selected = Array.from(rowCheckboxes).filter(cb => cb.checked);
                const count = selected.length;
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.classList.toggle('d-none', count === 0);
                    if (count > 0) {
                        bulkDeleteBtn.classList.add('btn-danger');
                        bulkDeleteBtn.classList.remove('btn-light-danger');
                    } else {
                        bulkDeleteBtn.classList.add('btn-light-danger');
                        bulkDeleteBtn.classList.remove('btn-danger');
                    }
                }
                if (selectedCount) {
                    selectedCount.textContent = count;
                    selectedCount.classList.toggle('d-none', count === 0);
                }
                if (rowCheckboxes.length && selectAllCheckbox) {
                    selectAllCheckbox.checked = count === rowCheckboxes.length;
                    selectAllCheckbox.indeterminate = count > 0 && count < rowCheckboxes.length;
                }
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
                    updateBulkUI();
                });
            }
            rowCheckboxes.forEach(cb => cb.addEventListener('change', updateBulkUI));

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const formId = this.getAttribute('data-form-id');
                    const name = this.getAttribute('data-sub-kategori-name');
                    Swal.fire({
                        title: 'Yakin hapus?',
                        html: `Anda akan menghapus sub kategori <strong>"${name}"</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        }
                    });
                });
            });
            updateBulkUI();
        }

        if (form && container) {
            let debounce;
            form.addEventListener('input', function(e) {
                const target = e.target;
                if (target.name === 'search') {
                    clearTimeout(debounce);
                    debounce = setTimeout(() => {
                        const params = Object.fromEntries(new FormData(form).entries());
                        const searchVal = (params.search || '').toString();
                        if (searchVal.length >= 2 || searchVal.length === 0) {
                            delete params.page;
                            fetchTable(params);
                        }
                    }, 400);
                }
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const params = Object.fromEntries(new FormData(form).entries());
                fetchTable(params);
            });
        }

        document.addEventListener('click', function(e) {
            const sortLink = e.target.closest('.sort-link');
            if (sortLink) {
                e.preventDefault();
                const sortField = sortLink.getAttribute('data-sort');
                const urlParams = new URLSearchParams(window.location.search);
                const currentSort = urlParams.get('sort');
                const currentDirection = urlParams.get('direction') || 'desc';
                const params = Object.fromEntries(new FormData(form).entries());

                if (currentSort === sortField) {
                    params.direction = currentDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    params.direction = 'asc';
                }
                params.sort = sortField;
                fetchTable(params);
            }

            const paginationLink = e.target.closest('#sub-kategori-table-container .pagination a');
            if (paginationLink) {
                e.preventDefault();
                const url = new URL(paginationLink.href);
                const params = Object.fromEntries(new FormData(form).entries());
                const page = url.searchParams.get('page');
                if (page) params.page = page;
                fetchTable(params);
            }
        });

        initializeTableHandlers();
    </script>
@endsection
