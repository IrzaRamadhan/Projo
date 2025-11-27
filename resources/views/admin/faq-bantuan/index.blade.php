@extends('partials.layouts.master')

@section('title', 'FAQ & Bantuan | Arise Digital App')

@section('title-sub', 'FAQ & Bantuan Management')
@section('pagetitle', 'FAQ & Bantuan')
@section('css')
    <!-- Picker CSS -->
    <link rel="stylesheet" href="{{  asset('assets/libs/air-datepicker/air-datepicker.css') }}">
    <!-- Selector Css -->
    <link rel="stylesheet" href="{{  asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <!-- Sweet Alert css-->
    <link href="{{  asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        /* Sortable column styles */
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

        /* Smooth transition for AJAX updates */
        #faq-table-container {
            transition: opacity 0.3s ease;
        }

        #faq-table-container.opacity-50 {
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <!-- Begin page -->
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

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                FAQ & Bantuan <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $data->total() }}</span>
                            </h6>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <a href="{{ route('admin.faq-bantuan.export', request()->all()) }}" class="btn btn-success">
                                    <i class="ri-file-excel-2-line me-1"></i>Export Excel
                                </a>
                                <div class="dropdown">
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="javascript:void(0)">Newest</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">Date Added</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">A - Z</a></li>
                                    </ul>
                                </div>
                                <!-- <button type="button" class="btn btn-light-primary" 
                                    data-bs-toggle="modal" data-bs-target="#createContactModal"
                                    >
                                    <i class="bi bi-plus-lg me-1"></i>Create FAQ & Bantuan
                                </button> -->

                                <a href="{{ route('admin.faq-bantuan.create') }}" class="btn btn-light-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Create FAQ & Bantuan
                                </a>
                                <button id="bulkDeleteBtn" type="button" class="btn btn-light-danger ms-1 d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Delete Selected
                                    <span class="badge bg-white text-danger rounded-pill ms-2 d-none" id="selectedCount">0</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Search & Filter Form -->
                    <div class="card-body border-bottom">
                        <form id="faq-filter-form" method="GET" class="row g-3">
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                            <input type="hidden" name="direction" value="{{ request('direction') }}">
                            
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="ri-search-2-line"></i>
                                    </span>
                                    <input type="text" 
                                           id="searchInput" 
                                           name="search" 
                                           class="form-control" 
                                           placeholder="Cari judul atau jawaban..." 
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <select id="kategoriFilter" name="kategori" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $kategori)
                                        <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                            {{ $kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="button" id="clearFilters" class="btn btn-light flex-fill">
                                        <i class="ri-refresh-line me-1"></i>Reset
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-box table-responsive" id="faq-table-container">
                            @include('admin.faq-bantuan.partials.table', ['data' => $data])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Create Modal -->
        <div class="modal fade" id="createContactModal" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="createContactModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createContactModalLabel">Create New FAQ & Bantuan</h5>
                        <button type="button" class="btn-close icon-btn-sm" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ri-close-large-line fw-semibold"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('admin.faq-bantuan.store') }}" class="row g-3">
                    @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="pertanyaan_modal" class="form-label">FAQ Question</label>
                                    <input name="pertanyaan" type="text" class="form-control" id="pertanyaan_modal"
                                        placeholder="Enter FAQ question" required>
                                </div>
                                <div class="col-12">
                                    <label for="modalJawaban" class="form-label">Answer</label>
                                    <textarea name="jawaban" class="form-control" id="modalJawaban" rows="4"
                                        placeholder="Enter FAQ answer" required></textarea>
                                    <small class="text-muted">Untuk editor lengkap, gunakan form Create yang terpisah.</small>
                                </div>
                                <div class="col-12">
                                    <label for="kategori_modal" class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select" id="kategori_modal" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Umum">Umum</option>
                                        <option value="Akun">Akun</option>
                                        <option value="Asset">Asset</option>
                                        <option value="SDM">SDM</option>
                                        <option value="Risiko">Risiko</option>
                                        <option value="Teknis">Teknis</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="urutan_modal" class="form-label">Urutan Tampil</label>
                                    <input type="number" class="form-control" id="urutan_modal" name="urutan" 
                                        placeholder="0" value="0" min="0">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Create FAQ & Bantuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Hidden flash data for JS toast -->
        <div id="flash-data" style="display:none" 
            data-success="{{ session('success') }}" 
            data-error="{{ session('error') }}">
        </div>
    </div>
    </main>

@endsection

@section('js')

    <!-- Datepicker Js -->
    <script src="{{ asset('assets/libs/air-datepicker/air-datepicker.js') }}"></script>
    <!-- Selector Js -->
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- File Js -->
    <script src="{{ asset('assets/js/app/crm-contact.init.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{  asset('assets/js/app.js') }}"></script>
    
    <!-- Password Toggle Script -->
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Toast Mixin Setup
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

        // Helpers to manage selection state
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-faq-btn');
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');

            function updateBulkUI() {
                const selected = Array.from(rowCheckboxes).filter(cb => cb.checked);
                const count = selected.length;
                if (bulkDeleteBtn) {
                    // Show/hide button based on selection
                    bulkDeleteBtn.classList.toggle('d-none', count === 0);
                    // Switch to solid danger when active
                    if (count > 0) {
                        bulkDeleteBtn.classList.remove('btn-light-danger');
                        bulkDeleteBtn.classList.add('btn-danger');
                    } else {
                        bulkDeleteBtn.classList.add('btn-light-danger');
                        bulkDeleteBtn.classList.remove('btn-danger');
                    }
                }
                if (selectedCount) {
                    selectedCount.textContent = count;
                    selectedCount.classList.toggle('d-none', count === 0);
                }
                // If all rows selected, mark selectAll checked
                if (rowCheckboxes.length) {
                    selectAllCheckbox.checked = count === rowCheckboxes.length;
                    selectAllCheckbox.indeterminate = count > 0 && count < rowCheckboxes.length;
                }
            }

            // Select all toggle
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
                    updateBulkUI();
                });
            }

            // Per-row checkbox change
            rowCheckboxes.forEach(cb => cb.addEventListener('change', updateBulkUI));

            // Bulk delete click
            if (bulkDeleteBtn) {
                bulkDeleteBtn.addEventListener('click', function() {
                    const ids = Array.from(rowCheckboxes)
                        .filter(cb => cb.checked)
                        .map(cb => cb.getAttribute('data-id'));

                    if (ids.length === 0) return;

                    Swal.fire({
                        title: 'Delete selected FAQs?',
                        html: `You are about to delete <strong>${ids.length}</strong> selected item(s).<br><small class="text-muted">This action cannot be undone!</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Yes, Delete!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Cancel',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Create and submit form to bulk destroy route
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.faq-bantuan.bulk-destroy') }}`;

                            // CSRF
                            const csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = '{{ csrf_token() }}';
                            form.appendChild(csrfToken);

                            // Method spoofing
                            const methodField = document.createElement('input');
                            methodField.type = 'hidden';
                            methodField.name = '_method';
                            methodField.value = 'DELETE';
                            form.appendChild(methodField);

                            // ids[] inputs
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
                    
                    const faqId = this.getAttribute('data-faq-id');
                    const faqTitle = this.getAttribute('data-faq-title');
                    
                    // Show SweetAlert confirmation
                    Swal.fire({
                        title: 'Are you sure?',
                        html: `You want to delete FAQ: "<strong>${faqTitle}</strong>"?<br><small class="text-muted">This action cannot be undone!</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Yes, Delete!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Cancel',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Create and submit form for DELETE request
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.faq-bantuan.index') }}/${faqId}`;
                            
                            // Add CSRF token
                            const csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = '{{ csrf_token() }}';
                            form.appendChild(csrfToken);
                            
                            // Add DELETE method
                            const methodField = document.createElement('input');
                            methodField.type = 'hidden';
                            methodField.name = '_method';
                            methodField.value = 'DELETE';
                            form.appendChild(methodField);
                            
                            // Submit form
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });

            // Initialize bulk UI state on load
            updateBulkUI();
        });

        // Show success/error toast based on session flash messages (read from hidden DOM element)
        const flashEl = document.getElementById('flash-data');
        if (flashEl) {
            const successMsg = flashEl.getAttribute('data-success');
            const errorMsg = flashEl.getAttribute('data-error');
            if (successMsg) {
                ToastMixin.fire({ icon: 'success', title: successMsg });
            }
            if (errorMsg) {
                ToastMixin.fire({ icon: 'error', title: errorMsg });
            }
        }

        // AJAX Sorting and Pagination
        const container = document.getElementById('faq-table-container');
        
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
            // Add current form values to params
            const form = document.getElementById('faq-filter-form');
            const formData = new FormData(form);
            if (!params.search && formData.get('search')) {
                params.search = formData.get('search');
            }
            if (!params.role && formData.get('role')) {
                params.role = formData.get('role');
            }
            
            const url = buildUrl('{{ route("admin.faq-bantuan.index") }}', params);
            // Update address bar without reload
            window.history.replaceState({}, '', url.toString());
            container.classList.add('opacity-50');
            try {
                const res = await fetch(url.toString(), { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' } 
                });
                const html = await res.text();
                container.innerHTML = html;
                
                // Reinitialize tooltips after content update
                const tooltipTriggerList = [].slice.call(container.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
                
                // Reinitialize checkboxes and delete buttons after content update
                initializeTableHandlers();
            } catch (e) {
                console.error('Gagal memuat data:', e);
            } finally {
                container.classList.remove('opacity-50');
            }
        }

        // Function to initialize checkboxes and delete buttons (called after AJAX update)
        function initializeTableHandlers() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');
            const deleteButtons = document.querySelectorAll('.delete-faq-btn');

            function updateBulkUI() {
                const selected = Array.from(rowCheckboxes).filter(cb => cb.checked);
                const count = selected.length;
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.classList.toggle('d-none', count === 0);
                    if (count > 0) {
                        bulkDeleteBtn.classList.remove('btn-light-danger');
                        bulkDeleteBtn.classList.add('btn-danger');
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
            
            // Reinitialize delete buttons
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const faqId = this.getAttribute('data-faq-id');
                    const faqTitle = this.getAttribute('data-faq-title');
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        html: `You want to delete FAQ: "<strong>${faqTitle}</strong>"?<br><small class="text-muted">This action cannot be undone!</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Yes, Delete!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Cancel',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.faq-bantuan.index') }}/${faqId}`;
                            
                            const csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = '{{ csrf_token() }}';
                            form.appendChild(csrfToken);
                            
                            const methodField = document.createElement('input');
                            methodField.type = 'hidden';
                            methodField.name = '_method';
                            methodField.value = 'DELETE';
                            form.appendChild(methodField);
                            
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });

            updateBulkUI();
        }

        // Handle sorting clicks
        document.addEventListener('click', function(e) {
            const sortLink = e.target.closest('.sort-link');
            if (sortLink) {
                e.preventDefault();
                const sortField = sortLink.getAttribute('data-sort');
                
                // Get current sort and direction from URL
                const urlParams = new URLSearchParams(window.location.search);
                const currentSort = urlParams.get('sort');
                const currentDirection = urlParams.get('direction') || 'desc';
                
                const params = {};
                
                // Toggle direction if clicking on the same column
                if (currentSort === sortField) {
                    params.direction = currentDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    params.direction = 'asc';
                }
                
                params.sort = sortField;
                fetchTable(params);
            }
        });

        // Handle pagination clicks
        document.addEventListener('click', function(e) {
            const paginationLink = e.target.closest('#faq-table-container .pagination a');
            if (paginationLink) {
                e.preventDefault();
                const url = new URL(paginationLink.href);
                const params = {};
                
                // Get current sort parameters
                const urlParams = new URLSearchParams(window.location.search);
                const sort = urlParams.get('sort');
                const direction = urlParams.get('direction');
                
                if (sort) params.sort = sort;
                if (direction) params.direction = direction;
                
                // Get page number
                const page = url.searchParams.get('page');
                if (page) params.page = page;
                
                fetchTable(params);
            }
        });

        // Initialize on page load
        initializeTableHandlers();

        // Search input with debounce
        const searchInput = document.getElementById('searchInput');
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const params = { search: this.value };
                    
                    // Keep current sort
                    const urlParams = new URLSearchParams(window.location.search);
                    const sort = urlParams.get('sort');
                    const direction = urlParams.get('direction');
                    if (sort) params.sort = sort;
                    if (direction) params.direction = direction;
                    
                    fetchTable(params);
                }, 400);
            });
        }

        // Role filter change
        const roleFilter = document.getElementById('roleFilter');
        if (roleFilter) {
            roleFilter.addEventListener('change', function() {
                const params = { role: this.value };
                
                // Keep current sort
                const urlParams = new URLSearchParams(window.location.search);
                const sort = urlParams.get('sort');
                const direction = urlParams.get('direction');
                if (sort) params.sort = sort;
                if (direction) params.direction = direction;
                
                fetchTable(params);
            });
        }

        // Clear filters button
        const clearBtn = document.getElementById('clearFilters');
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                const form = document.getElementById('faq-filter-form');
                form.reset();
                fetchTable({});
            });
        }
    </script>
@endsection
