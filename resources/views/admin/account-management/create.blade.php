@extends('partials.layouts.master')

@section('title', 'Create Account | Arise Digital App')

@section('title-sub', 'Account Management')
@section('pagetitle', 'Create New Account')

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Create New Account</h6>
                        <a href="{{ route('admin.account-management.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                    <div class="card-body">
                        <!-- Flash Messages -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.account-management.store') }}" method="POST" id="createUserForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-bold">Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label fw-bold">Username <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                            id="username" name="username" value="{{ old('username') }}" required>
                                        @error('username')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">Email <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-bold">Password <span
                                                class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror pe-5"
                                                id="password" name="password" required>
                                            <button type="button"
                                                class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent"
                                                onclick="togglePassword('password', this)">
                                                <i class="bi bi-eye text-muted" style="font-size: 16px;"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Minimum 8 characters</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="alamat" class="form-label fw-bold">Address</label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                            placeholder="Enter full address">{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="role_id" class="form-label fw-bold">Role <span
                                                class="text-danger">*</span></label>
                                        @php $roleOptions = $roles->pluck('nama','id')->toArray(); @endphp
                                        <select class="form-select @error('role') is-invalid @enderror" id="role_id"
                                            name="role" required>
                                            <option value="">Select Role</option>
                                            @foreach ($roleOptions as $id => $nama)
                                                <option value="{{ $id }}"
                                                    {{ old('role') == $id ? 'selected' : '' }}>
                                                    {{ $nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Dinas and Unit Kerja Fields -->
                            <div id="dinasUnitKerjaSection" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="dinas_id" class="form-label fw-bold">Dinas</label>
                                            @php
                                                $currentRole = strtolower(auth()->user()->role->nama ?? '');
                                                $dinasOptions = $dinas->pluck('nama', 'id')->toArray();
                                            @endphp

                                            @if ($currentRole === 'admin dinas')
                                                {{-- Admin Dinas can only create users for their own dinas --}}
                                                <input type="hidden" id="dinas_id" name="dinas_id"
                                                    value="{{ auth()->user()->unitKerja->dinas_id ?? '' }}">
                                                <p class="form-control-plaintext">
                                                    {{ auth()->user()->unitKerja->dinas->nama ?? '-' }}</p>
                                            @else
                                                {{-- Diskominfo can select any dinas --}}
                                                <select class="form-select @error('dinas_id') is-invalid @enderror"
                                                    id="dinas_id" name="dinas_id">
                                                    <option value="">Select Dinas</option>
                                                    @foreach ($dinasOptions as $id => $nama)
                                                        <option value="{{ $id }}"
                                                            {{ old('dinas_id') == $id ? 'selected' : '' }}>
                                                            {{ $nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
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
                                            @if ($currentRole === 'admin dinas')
                                                {{-- Admin Dinas: show their unit kerja options --}}
                                                @php
                                                    $userDinasId = auth()->user()->unitKerja->dinas_id ?? null;
                                                    $unitKerjaOptions = $userDinasId
                                                        ? \App\Models\UnitKerja::where('dinas_id', $userDinasId)
                                                            ->pluck('nama', 'id')
                                                            ->toArray()
                                                        : [];
                                                @endphp
                                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror"
                                                    id="unit_kerja_id" name="unit_kerja_id" required>
                                                    <option value="">Select Unit Kerja</option>
                                                    @foreach ($unitKerjaOptions as $id => $nama)
                                                        <option value="{{ $id }}"
                                                            {{ old('unit_kerja_id') == $id ? 'selected' : '' }}>
                                                            {{ $nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                {{-- Diskominfo: dynamic loading based on selected dinas --}}
                                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror"
                                                    id="unit_kerja_id" name="unit_kerja_id" required>
                                                    <option value="">Select Unit Kerja</option>
                                                    @if (old('unit_kerja_id'))
                                                        @php
                                                            $selectedUnitKerja = \App\Models\UnitKerja::find(
                                                                old('unit_kerja_id'),
                                                            );
                                                        @endphp
                                                        @if ($selectedUnitKerja)
                                                            <option value="{{ $selectedUnitKerja->id }}" selected>
                                                                {{ $selectedUnitKerja->nama }}
                                                            </option>
                                                        @endif
                                                    @endif
                                                </select>
                                            @endif
                                            @error('unit_kerja_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.account-management.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="bi bi-check-circle me-1"></i>Create Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
@endsection

@section('js')
    <script>
        // Password Toggle Script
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

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('createUserForm');
            const submitBtn = document.getElementById('submitBtn');
            const roleSelect = document.getElementById('role_id');
            const dinasUnitKerjaSection = document.getElementById('dinasUnitKerjaSection');
            const dinasSelect = document.getElementById('dinas_id');
            const unitKerjaSelect = document.getElementById('unit_kerja_id');
            const currentUserRole = '{{ strtolower(auth()->user()->role->nama ?? '') }}';

            // Form validation
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Show loading state
                    if (submitBtn) {
                        submitBtn.innerHTML =
                            '<i class="spinner-border spinner-border-sm me-1"></i>Creating...';
                        submitBtn.disabled = true;
                    }
                });
            }

            // Show/hide Dinas and Unit Kerja fields based on selected role
            if (roleSelect && dinasUnitKerjaSection) {
                function updateVisibility() {
                    // For Admin Dinas, always show their dinas and unit kerja options
                    if (currentUserRole === 'admin dinas') {
                        dinasUnitKerjaSection.style.display = 'block';
                        return;
                    }

                    // For Diskominfo, show/hide based on selected role
                    const selectedOption = roleSelect.options[roleSelect.selectedIndex];
                    const selectedText = selectedOption?.text.toLowerCase() || '';

                    // Hide for diskominfo and auditor roles
                    if (selectedText.includes('diskominfo') || selectedText.includes('auditor')) {
                        dinasUnitKerjaSection.style.display = 'none';
                        // Clear selections
                        if (dinasSelect && dinasSelect.tagName === 'SELECT') dinasSelect.value = '';
                        if (unitKerjaSelect) {
                            unitKerjaSelect.innerHTML = '<option value="">Select Unit Kerja</option>';
                            unitKerjaSelect.value = '';
                        }
                    } else {
                        dinasUnitKerjaSection.style.display = 'block';
                    }
                }

                // Handle chained dropdown for Dinas -> Unit Kerja (only for Diskominfo)
                if (dinasSelect && unitKerjaSelect && currentUserRole === 'diskominfo' && dinasSelect.tagName ===
                    'SELECT') {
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
                                        '<option value="">Select Unit Kerja</option>';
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
                            unitKerjaSelect.innerHTML = '<option value="">Select Unit Kerja</option>';
                            unitKerjaSelect.disabled = false;
                        }
                    });
                }

                // Initialize visibility
                updateVisibility();

                // Update on role change
                roleSelect.addEventListener('change', updateVisibility);
            }

            // Load unit kerja options if dinas is pre-selected (for validation errors)
            if (dinasSelect && unitKerjaSelect && dinasSelect.value && currentUserRole === 'diskominfo' &&
                dinasSelect.tagName === 'SELECT') {
                const dinasId = dinasSelect.value;
                fetch(`/api/unit-kerja/by-dinas/${dinasId}`)
                    .then(response => response.json())
                    .then(data => {
                        const currentValue = unitKerjaSelect.value;
                        unitKerjaSelect.innerHTML = '<option value="">Select Unit Kerja</option>';
                        data.forEach(unitKerja => {
                            const option = document.createElement('option');
                            option.value = unitKerja.id;
                            option.textContent = unitKerja.nama;
                            if (unitKerja.id == currentValue) {
                                option.selected = true;
                            }
                            unitKerjaSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching unit kerja:', error);
                    });
            }
        });
    </script>
@endsection
