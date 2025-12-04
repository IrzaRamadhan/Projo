@extends('partials.layouts.master')

@section('title', 'Edit User | Arise Digital App')

@section('title-sub', 'Account Management')
@section('pagetitle', 'Edit User')

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Edit User</h6>
                        <a href="{{ route('admin.account-management.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                    <div class="card-body">
                        @php
                            $currentRole = strtolower(auth()->user()->role->nama ?? '');
                            $canEdit = false;

                            // Diskominfo can edit all users
                            if ($currentRole === 'diskominfo') {
                                $canEdit = true;
                            }
                            // Admin Dinas can edit users in their dinas
                            elseif ($currentRole === 'admin dinas' && $user->dinas_id === auth()->user()->dinas_id) {
                                $canEdit = true;
                            }
                        @endphp

                        @if ($canEdit)
                            <form action="{{ route('admin.account-management.update', $user->id) }}" method="POST"
                                id="editUserForm">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label fw-bold">Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" value="{{ old('name', $user->name) }}"
                                                required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label fw-bold">Email <span
                                                    class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" value="{{ old('email', $user->email) }}"
                                                required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label fw-bold">Alamat</label>
                                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                                placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                                            @error('alamat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="mb-3">
                                        <label for="role" class="form-label fw-bold">Role <span
                                                class="text-danger">*</span></label>
                                        @php
                                            // Build role options from Role model
                                            $roleOptions = \App\Models\Role::pluck('nama', 'id')->toArray();
                                        @endphp
                                        @include('partials.searchable-select', [
                                            'name' => 'role_id',
                                            'id' => 'role',
                                            'options' => $roleOptions,
                                            'selected' => old('role_id', $user->role->id ?? ''),
                                        ])
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="dinas_id" class="form-label fw-bold">Dinas</label>
                                        @if ($currentRole === 'diskominfo')
                                            @php
                                                $dinasList = \App\Models\Dinas::pluck('nama', 'id')->toArray();
                                                $currentDinasId = $user->unitKerja->dinas_id ?? '';
                                            @endphp
                                            <select class="form-select" id="dinas_id" name="dinas_id">
                                                <option value="">Pilih Dinas</option>
                                                @foreach ($dinasList as $id => $nama)
                                                    <option value="{{ $id }}"
                                                        {{ old('dinas_id', $currentDinasId) == $id ? 'selected' : '' }}>
                                                        {{ $nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            <p class="form-control-plaintext">{{ $user->unitKerja->dinas->nama ?? '-' }}
                                            </p>
                                        @endif
                                        @error('dinas_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="unit_kerja_id" class="form-label fw-bold">Unit Kerja <span
                                                class="text-danger">*</span></label>
                                        @if ($currentRole === 'diskominfo')
                                            <select class="form-select" id="unit_kerja_id" name="unit_kerja_id" required>
                                                <option value="">Pilih Unit Kerja</option>
                                                @if ($user->unitKerja)
                                                    <option value="{{ $user->unitKerja->id }}" selected>
                                                        {{ $user->unitKerja->nama }}
                                                    </option>
                                                @endif
                                            </select>
                                        @else
                                            <p class="form-control-plaintext">{{ $user->unitKerja->nama ?? '-' }}</p>
                                            <input type="hidden" name="unit_kerja_id"
                                                value="{{ $user->unitKerja->id ?? '' }}">
                                        @endif
                                        @error('unit_kerja_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label fw-bold">Status <span
                                                class="text-danger">*</span></label>
                                        @include('partials.searchable-select', [
                                            'name' => 'status',
                                            'id' => 'status',
                                            'options' => [
                                                'Active' => 'Active',
                                                'Inactive' => 'Inactive',
                                                'Suspended' => 'Suspended',
                                            ],
                                            'selected' => old('status', $user->status),
                                        ])
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-bold">New Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password"
                                            placeholder="Leave blank to keep current password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Minimum 8 characters. Leave blank if you don't want to change
                                            password.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label fw-bold">Confirm New
                                            Password</label>
                                        <input type="password" class="form-control" id="password_confirmation"
                                            name="password_confirmation" placeholder="Confirm new password">
                                        <div class="form-text">Required only if you enter a new password.</div>
                                    </div>
                                </div>
                    </div>
                @else
                    <!-- Read-only view for non-authorized users -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <p class="form-control-plaintext">{{ $user->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <p class="form-control-plaintext">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Profile</label>
                                <p class="form-control-plaintext">{{ $user->profile ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <p class="form-control-plaintext">{{ $user->alamat ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Role</label>
                                <p class="form-control-plaintext">{{ ucfirst($user->role->nama) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Dinas</label>
                                <p class="form-control-plaintext">{{ $user->unitKerja->dinas->nama ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Unit Kerja</label>
                                <p class="form-control-plaintext">{{ $user->unitKerja->nama ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <p class="form-control-plaintext">{{ $user->status }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Verifikasi -->
                    @if ($user->status_verifikasi)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div
                                    class="card border-{{ $user->status_verifikasi === 'disetujui' ? 'success' : ($user->status_verifikasi === 'ditolak' ? 'danger' : 'warning') }}">
                                    <div
                                        class="card-header bg-{{ $user->status_verifikasi === 'disetujui' ? 'success' : ($user->status_verifikasi === 'ditolak' ? 'danger' : 'warning') }}-subtle">
                                        <h6 class="mb-0">
                                            <i class="ri-shield-check-line me-2"></i>Informasi Verifikasi
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <p class="text-muted mb-1">Status Verifikasi</p>
                                                @if ($user->status_verifikasi === 'menunggu_verifikasi')
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        <i class="ri-time-line me-1"></i>Menunggu Verifikasi
                                                    </span>
                                                @elseif($user->status_verifikasi === 'disetujui')
                                                    <span class="badge bg-success-subtle text-success">
                                                        <i class="ri-checkbox-circle-line me-1"></i>Disetujui
                                                    </span>
                                                @elseif($user->status_verifikasi === 'ditolak')
                                                    <span class="badge bg-danger-subtle text-danger">
                                                        <i class="ri-close-circle-line me-1"></i>Ditolak
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <p class="text-muted mb-1">Jenis Aksi</p>
                                                <p class="fw-semibold mb-0">
                                                    {{ $user->aksi_type ? ucfirst(str_replace('_', ' ', $user->aksi_type)) : '-' }}
                                                </p>
                                            </div>
                                            @if ($user->verifikator)
                                                <div class="col-md-4">
                                                    <p class="text-muted mb-1">Diverifikasi Oleh</p>
                                                    <p class="fw-semibold mb-0">{{ $user->verifikator->name }}</p>
                                                </div>
                                            @endif
                                            @if ($user->tanggal_verifikasi)
                                                <div class="col-md-4 mt-3">
                                                    <p class="text-muted mb-1">Tanggal Verifikasi</p>
                                                    <p class="fw-semibold mb-0">
                                                        {{ $user->tanggal_verifikasi->format('d M Y H:i') }}</p>
                                                </div>
                                            @endif
                                            @if ($user->catatan_verifikasi)
                                                <div class="col-12 mt-3">
                                                    <p class="text-muted mb-1">Catatan Verifikasi</p>
                                                    <div
                                                        class="alert alert-{{ $user->status_verifikasi === 'ditolak' ? 'danger' : 'info' }} mb-0">
                                                        {{ $user->catatan_verifikasi }}
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        @if (auth()->user()->role->nama === 'diskominfo' && $user->status_verifikasi === 'menunggu_verifikasi')
                                            <div class="row mt-4">
                                                <div class="col-12">
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-success" id="approveBtn"
                                                            data-user-id="{{ $user->id }}">
                                                            <i class="ri-checkbox-line me-1"></i>Setujui
                                                        </button>
                                                        <button type="button" class="btn btn-danger" id="rejectBtn"
                                                            data-user-id="{{ $user->id }}">
                                                            <i class="ri-close-line me-1"></i>Tolak
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.account-management.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </a>
                        @if ($canEdit)
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle me-1"></i>Update User
                            </button>
                        @endif
                    </div>
                    @if ($canEdit)
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
    </main>
@endsection

@section('css')
    <style>
        .form-label.fw-bold {
            font-weight: 600 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }

        .form-text {
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #6c757d;
        }

        .btn {
            transition: all 0.15s ease-in-out;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .card {
            box-shadow: 0 0 35px 0 rgba(154, 161, 171, 0.15);
            border: 1px solid #e9ecef;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
    <!-- Selector Css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('js')
    <!-- Selector Js -->
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editUserForm');
            const submitBtn = document.getElementById('submitBtn');
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('password_confirmation');

            // Form validation
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Validate password confirmation if password is provided
                    if (passwordField && passwordField.value && passwordField.value !== confirmPasswordField
                        .value) {
                        e.preventDefault();
                        alert('Password and confirm password do not match!');
                        return false;
                    }

                    // Show loading state
                    if (submitBtn) {
                        submitBtn.innerHTML =
                            '<i class="spinner-border spinner-border-sm me-1"></i>Updating...';
                        submitBtn.disabled = true;
                    }
                });
            }

            // Password confirmation validation
            if (confirmPasswordField) {
                confirmPasswordField.addEventListener('input', function() {
                    if (passwordField && passwordField.value && this.value !== passwordField.value) {
                        this.setCustomValidity('Passwords do not match');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }

            if (passwordField) {
                passwordField.addEventListener('input', function() {
                    if (this.value === '') {
                        confirmPasswordField && confirmPasswordField.removeAttribute('required');
                    } else {
                        confirmPasswordField && confirmPasswordField.setAttribute('required', 'required');
                    }
                });
            }

            // Handle approve button
            const approveBtn = document.getElementById('approveBtn');
            if (approveBtn) {
                approveBtn.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    if (confirm('Apakah Anda yakin ingin menyetujui permintaan akun ini?')) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `{{ route('admin.account-management.index') }}/${userId}/approve`;
                        form.innerHTML = `@csrf`;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Handle reject button
            const rejectBtn = document.getElementById('rejectBtn');
            if (rejectBtn) {
                rejectBtn.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const catatan = prompt('Masukkan catatan penolakan:');
                    if (catatan) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `{{ route('admin.account-management.index') }}/${userId}/reject`;
                        form.innerHTML =
                            `\n                        @csrf\n                        <input type="hidden" name="catatan_verifikasi" value="${catatan}">\n                    `;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Initialize Choices on selects
            document.querySelectorAll('.choices-select').forEach(function(el) {
                try {
                    new Choices(el, {
                        searchEnabled: true,
                        shouldSort: false
                    });
                } catch (e) {
                    console.error(e);
                }
            });

            // Handle chained dropdown for Dinas -> Unit Kerja
            const dinasSelect = document.getElementById('dinas_id');
            const unitKerjaSelect = document.getElementById('unit_kerja_id');

            if (dinasSelect && unitKerjaSelect) {
                dinasSelect.addEventListener('change', function() {
                    const dinasId = this.value;

                    // Clear unit kerja options
                    unitKerjaSelect.innerHTML = '<option value="">Loading...</option>';
                    unitKerjaSelect.disabled = true;

                    if (dinasId) {
                        // Fetch unit kerja based on selected dinas
                        fetch(`/api/unit-kerja/by-dinas/${dinasId}`)
                            .then(response => response.json())
                            .then(data => {
                                unitKerjaSelect.innerHTML =
                                '<option value="">Pilih Unit Kerja</option>';
                                data.forEach(unitKerja => {
                                    const option = document.createElement('option');
                                    option.value = unitKerja.id;
                                    option.textContent = unitKerja.nama;
                                    unitKerjaSelect.appendChild(option);
                                });
                                unitKerjaSelect.disabled = false;
                            })
                            .catch(error => {
                                console.error('Error fetching unit kerja:', error);
                                unitKerjaSelect.innerHTML =
                                    '<option value="">Error loading data</option>';
                                unitKerjaSelect.disabled = false;
                            });
                    } else {
                        unitKerjaSelect.innerHTML = '<option value="">Pilih Unit Kerja</option>';
                        unitKerjaSelect.disabled = false;
                    }
                });
            }
        });
    </script>
@endsection
