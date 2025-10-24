@extends('partials.layouts.master')

@section('title', 'Account | Arise Digital App')

@section('title-sub', 'Acccount Management')
@section('pagetitle', 'Account')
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
        #accounts-table-container {
            transition: opacity 0.3s ease;
        }

        #accounts-table-container.opacity-50 {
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
                                Account <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $data->total() }}</span>
                            </h6>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <div class="dropdown">
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="javascript:void(0)">Newest</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">Date Added</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)">A - Z</a></li>
                                    </ul>
                                </div>
                                @if(auth()->user()->role->name === 'diskominfo')
                                <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                                    data-bs-target="#createContactModal">
                                    <i class="bi bi-plus-lg me-1"></i>Create Acccount
                                </button>
                                <button id="bulkDeleteBtn" type="button" class="btn btn-light-danger d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Delete Selected
                                    <span class="badge bg-white text-danger rounded-pill ms-2 d-none" id="selectedCount">0</span>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Search & Filter -->
                    <div class="card-body border-bottom">
                        <form id="account-filter-form" method="GET" action="{{ route('admin.account-management.index') }}" class="row g-3">
                            <input type="hidden" name="sort" value="{{ request('sort', '') }}">
                            <input type="hidden" name="direction" value="{{ request('direction', '') }}">
                            <div class="col-md-4">
                                <div class="position-relative">
                                    <input type="text" name="search" class="form-control pe-5" 
                                           placeholder="Cari nama, email, atau username..." 
                                           value="{{ request('search') }}">
                                    <div class="position-absolute top-50 end-0 translate-middle-y me-3">
                                        <i class="ri-search-2-line text-muted"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select name="role" class="form-select">
                                    <option value="">Semua Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                            {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="Suspended" {{ request('status') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="btn-group w-100">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="ri-search-2-line"></i>
                                    </button>
                                    <a href="{{ route('admin.account-management.index') }}" class="btn btn-outline-secondary">
                                        <i class="ri-refresh-line"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-box table-responsive" id="accounts-table-container">
                            @include('admin.account-management.partials.table', ['data' => $data])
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
                        <h5 class="modal-title" id="createContactModalLabel">Create New Account</h5>
                        <button type="button" class="btn-close icon-btn-sm" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ri-close-large-line fw-semibold"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('admin.account-management.store') }}" class="row g-3">
                    @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="contactName" class="form-label">Account Name</label>
                                    <input name="name" type="text" class="form-control" id="contactName"
                                        placeholder="Enter Account name" required>
                                </div>
                                <div class="col-12">
                                    <label for="contactEmail" class="form-label">Email</label>
                                    <input name="email" type="email" class="form-control" id="contactEmail"
                                        placeholder="Enter email address" required>
                                </div>
                                <div class="col-12">
                                    <label for="contactUsername" class="form-label">Username</label>
                                    <input name="username" type="text" class="form-control" id="contactUsername"
                                        placeholder="Enter username" required>
                                </div>
                                <div class="col-12">
                                    <label for="contactPhone" class="form-label">Password</label>
                                    <div class="position-relative">
                                        <input name="password" type="password" class="form-control pe-5" id="contactPhone"
                                            placeholder="Enter password" required>
                                        <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent" 
                                                onclick="togglePassword('contactPhone', this)">
                                            <i class="bi bi-eye text-muted" style="font-size: 16px;"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="contactStatus" class="form-label">Role</label>
                                    <select name="role" class="form-select" id="contactStatus" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" style="text-transform: capitalize!important;" data-role-name="{{ strtolower($role->name) }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12" id="dinasSelectWrapper" style="display: none;">
                                    <label for="dinas_id" class="form-label">Dinas</label>
                                    <select name="dinas_id" class="form-select" id="dinas_id">
                                        <option value="">Pilih Dinas</option>
                                        @foreach($dinas as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Create Acccount</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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

        // Selection + Delete Account Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-account-btn');
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');

            function updateBulkUI() {
                const selected = Array.from(rowCheckboxes).filter(cb => cb.checked);
                const count = selected.length;
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.classList.toggle('d-none', count === 0);
                    if (count > 0) { bulkDeleteBtn.classList.add('btn-danger'); bulkDeleteBtn.classList.remove('btn-light-danger'); }
                    else { bulkDeleteBtn.classList.add('btn-light-danger'); bulkDeleteBtn.classList.remove('btn-danger'); }
                }
                if (selectedCount) { selectedCount.textContent = count; selectedCount.classList.toggle('d-none', count === 0); }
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
                    const ids = Array.from(rowCheckboxes).filter(cb => cb.checked).map(cb => cb.getAttribute('data-id'));
                    if (ids.length === 0) return;
                    Swal.fire({
                        title: 'Delete selected accounts?',
                        html: `You are about to delete <strong>${ids.length}</strong> selected item(s).<br><small class="text-muted">This action cannot be undone!</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Yes, Delete!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Cancel',
                        customClass: { confirmButton: 'btn btn-danger', cancelButton: 'btn btn-secondary' },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.account-management.bulk-destroy') }}`;
                            const csrf = document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}';
                            const method = document.createElement('input'); method.type='hidden'; method.name='_method'; method.value='DELETE';
                            form.appendChild(csrf); form.appendChild(method);
                            ids.forEach(id => { const input = document.createElement('input'); input.type='hidden'; input.name='ids[]'; input.value=id; form.appendChild(input); });
                            document.body.appendChild(form); form.submit();
                        }
                    });
                });
            }
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const userId = this.getAttribute('data-user-id');
                    const userName = this.getAttribute('data-user-name');
                    
                    // Show SweetAlert confirmation
                    Swal.fire({
                        title: 'Are you sure?',
                        html: `You want to delete account <strong>"${userName}"</strong>?<br><small class="text-muted">This action cannot be undone!</small>`,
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
                            form.action = `{{ route('admin.account-management.index') }}/${userId}`;
                            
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
            updateBulkUI();
        });

        // Show success/error toast based on session flash messages (DOM-based)
        const flashEl = document.getElementById('flash-data');
        if (flashEl) {
            const successMessage = flashEl.getAttribute('data-success');
            const errorMessage = flashEl.getAttribute('data-error');
            if (successMessage) ToastMixin.fire({ icon: 'success', title: successMessage });
            if (errorMessage) ToastMixin.fire({ icon: 'error', title: errorMessage });
        }

        // AJAX Search, Filter, Sorting and Pagination
        const container = document.getElementById('accounts-table-container');
        const form = document.getElementById('account-filter-form');
        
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
            const formData = new FormData(form);
            if (!params.search && formData.get('search')) {
                params.search = formData.get('search');
            }
            if (!params.role && formData.get('role')) {
                params.role = formData.get('role');
            }
            if (!params.status && formData.get('status')) {
                params.status = formData.get('status');
            }
            
            const url = buildUrl('{{ route("admin.account-management.index") }}', params);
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
                
                // Reinitialize checkboxes after content update
                initializeCheckboxes();
            } catch (e) {
                console.error('Gagal memuat data:', e);
            } finally {
                container.classList.remove('opacity-50');
            }
        }

        // Function to initialize checkboxes (called after AJAX update)
        function initializeCheckboxes() {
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
            const paginationLink = e.target.closest('#accounts-table-container .pagination a');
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

        // Initialize checkboxes on page load
        initializeCheckboxes();

        // Show/hide Dinas select in Create Account modal based on selected role
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('contactStatus');
            const dinasWrapper = document.getElementById('dinasSelectWrapper');
            if (roleSelect && dinasWrapper) {
                function updateDinasVisibility() {
                    const selectedOption = roleSelect.options[roleSelect.selectedIndex];
                    const roleName = selectedOption?.getAttribute('data-role-name') || '';
                    // hide for diskominfo and auditor
                    if (['diskominfo', 'auditor'].includes(roleName.toLowerCase())) {
                        dinasWrapper.style.display = 'none';
                        // clear selection
                        const dinasSelect = dinasWrapper.querySelector('select');
                        if (dinasSelect) dinasSelect.value = '';
                    } else {
                        dinasWrapper.style.display = 'block';
                    }
                }

                // initialize visibility
                updateDinasVisibility();

                roleSelect.addEventListener('change', updateDinasVisibility);
            }
        });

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

        // Status filter change
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', function() {
                const params = { status: this.value };
                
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
                form.reset();
                fetchTable({});
            });
        }

        // Handle approve account button
        document.addEventListener('click', function(e) {
            const approveBtn = e.target.closest('.approve-account-btn');
            if (approveBtn) {
                const userId = approveBtn.dataset.userId;
                const userName = approveBtn.dataset.userName;
                
                Swal.fire({
                    title: 'Setujui Permintaan?',
                    html: `Apakah Anda yakin ingin menyetujui permintaan akun untuk <strong>${userName}</strong>?`,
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
                        form.action = `{{ route('admin.account-management.index') }}/${userId}/approve`;
                        form.innerHTML = `@csrf`;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        });

        // Handle reject account button
        document.addEventListener('click', function(e) {
            const rejectBtn = e.target.closest('.reject-account-btn');
            if (rejectBtn) {
                const userId = rejectBtn.dataset.userId;
                const userName = rejectBtn.dataset.userName;
                
                Swal.fire({
                    title: 'Tolak Permintaan?',
                    html: `<p>Masukkan alasan penolakan untuk akun <strong>${userName}</strong>:</p>`,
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
                        form.action = `{{ route('admin.account-management.index') }}/${userId}/reject`;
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
    </script>
@endsection
