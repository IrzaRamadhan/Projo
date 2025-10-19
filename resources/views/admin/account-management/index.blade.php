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
                                <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                                    data-bs-target="#createContactModal">
                                    <i class="bi bi-plus-lg me-1"></i>Create Acccount
                                </button>
                                <button id="bulkDeleteBtn" type="button" class="btn btn-light-danger d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Delete Selected
                                    <span class="badge bg-white text-danger rounded-pill ms-2 d-none" id="selectedCount">0</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-box table-responsive">
                            <table class="table text-nowrap align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                                            </div>
                                        </th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $user)
                                    <tr>
                                        <th scope="row">
                                            <div class="form-check">
                                                <input class="form-check-input row-checkbox" type="checkbox" value="{{ $user->id }}" data-id="{{ $user->id }}">
                                            </div>
                                        </th>
                                        <td>{{ $user->name }}</td>
                                        <td><i class="bi bi-envelope me-2 text-muted"></i>{{ $user->email }}</td>
                                        <td class="font-uppercase">{{ $user->role->name }}</td>
                                        <td>
                                            <span @class([
                                                'badge', // Kelas dasar untuk semua badge
                                                'rounded-pill', // Opsional: Untuk tampilan badge yang lebih bulat (pill style)

                                                // Conditional Background Classes
                                                'badge bg-success-subtle text-success' => $user->status === 'Active',
                                                'badge bg-danger-subtle text-danger' => $user->status === 'Inactive',
                                                'badge bg-warning-subtle text-warning' => $user->status === 'Suspended'
                                            ])>
                                                {{ $user->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="hstack gap-2">
                                                <a href="{{  route('admin.account-management.show', $user->id) }}">
                                                    <button type="button" class="btn btn-light-primary icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Edit Contact">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </a>
                                                <button type="button" class="btn btn-light-danger icon-btn-sm delete-account-btn"
                                                    data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                    data-bs-placement="top" data-bs-title="Delete Contact"
                                                    data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>   
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap gap-3 align-items-center m-5">
                            <div class="fw-medium"> 
                                Showing {{ $data->firstItem() }} - {{ $data->lastItem() }} of {{ $data->total() }} Entries
                            </div>
                            <div class="ms-auto">
                                {{ $data->links('custom-pagination') }}
                            </div>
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
                                            <option value="{{ $role->id }}" style="text-transform: capitalize!important;">{{ $role->name }}</option>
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
    </script>
@endsection
