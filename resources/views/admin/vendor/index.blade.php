@extends('partials.layouts.master')

@section('title', 'Vendor | Arise Digital App')

@section('title-sub', 'Master Data')
@section('pagetitle', 'Vendor')
@section('css')
    <link rel="stylesheet" href="{{  asset('assets/libs/air-datepicker/air-datepicker.css') }}">
    <link rel="stylesheet" href="{{  asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link href="{{  asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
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

                <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display:none;"></div>

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                Vendor <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $vendors->total() }}</span>
                            </h6>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <a href="{{ route('vendor.create') }}" class="btn btn-light-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Vendor
                                </a>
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
                                        <th scope="col">Nama Vendor</th>
                                        <th scope="col">Dibuat</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vendors as $vendor)
                                    <tr>
                                        <th scope="row">
                                            <div class="form-check">
                                                <input class="form-check-input row-checkbox" type="checkbox" value="{{ $vendor->id }}" data-id="{{ $vendor->id }}">
                                            </div>
                                        </th>
                                        <td>{{ $vendor->nama }}</td>
                                        <td>{{ $vendor->created_at?->format('d M Y H:i') }}</td>
                                        <td>
                                            <div class="hstack gap-2">
                                                <a href="{{ route('vendor.edit', $vendor->id) }}">
                                                    <button type="button" class="btn btn-light-primary icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Edit Vendor">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </a>
                                                <form id="delete-form-{{ $vendor->id }}" action="{{ route('vendor.destroy', $vendor->id) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-light-danger icon-btn-sm delete-vendor-btn"
                                                    data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                    data-bs-placement="top" data-bs-title="Hapus Vendor"
                                                    data-form-id="delete-form-{{ $vendor->id }}" data-vendor-name="{{ $vendor->nama }}">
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
                                Showing {{ $vendors->firstItem() }} - {{ $vendors->lastItem() }} of {{ $vendors->total() }} Entries
                            </div>
                            <div class="ms-auto">
                                {{ $vendors->links('custom-pagination') }}
                            </div>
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
    <script type="module" src="{{  asset('assets/js/app.js') }}"></script>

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
            const deleteButtons = document.querySelectorAll('.delete-vendor-btn');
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
                        title: 'Hapus vendor terpilih?',
                        html: `Anda akan menghapus <strong>${ids.length}</strong> data terpilih.<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="ri-delete-bin-line me-1"></i>Ya, Hapus!',
                        cancelButtonText: '<i class="ri-close-line me-1"></i>Batal',
                        customClass: { confirmButton: 'btn btn-danger', cancelButton: 'btn btn-secondary' },
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `{{ route('admin.vendor.bulk-destroy') }}`;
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
                    const formId = this.getAttribute('data-form-id');
                    const name = this.getAttribute('data-vendor-name');

                    Swal.fire({
                        title: 'Yakin hapus?',
                        html: `Anda akan menghapus vendor <strong>"${name}"</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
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
                ToastMixin.fire({ icon: 'success', title: successMsg });
            }
            if (errorMsg) {
                ToastMixin.fire({ icon: 'error', title: errorMsg });
            }
        }
    </script>
@endsection
