@extends('partials.layouts.master')

@section('title', 'Profile User | Arise Digital App')

@section('title-sub', 'Profile')
@section('pagetitle', 'Profile User')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">
        <!-- Profile Header Card -->
        <div class="card overflow-hidden mb-4">
            <div class="card-body h-176px"
                style="background-image: url('{{ asset('assets/images/background.png') }}');background-repeat: no-repeat;background-position: right;">
            </div>
            <div class="mt-2">
                <div class="card-body p-5">
                    <div class="d-flex flex-wrap align-items-start gap-5">
                        <div class="mt-n12 flex-shrink-0">
                            <div class="position-relative d-inline-block">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar Image"
                                        class="h-128px w-128px shadow-lg rounded-circle" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="Avatar Image"
                                        class="h-128px w-128px  shadow-lg rounded-circle">
                                @endif
                                <span class="position-absolute profile-dot bg-success rounded-circle">
                                    <span class="visually-hidden">online</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-4">
                                <h5 class="mb-1">{{ $user->name }} 
                                    <!-- @if($user->email_verified_at)
                                        <i class="bi bi-patch-check-fill fs-16 ms-1 text-info"></i>
                                    @endif -->
                                </h5>
                                <p class="text-muted fs-12 mb-0">
                                    {{ $user->role ? $user->role->nama : 'User' }} 
                                    @if($user->unitKerja)
                                        - {{ $user->unitKerja->nama }}
                                    @endif
                                </p>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-person fs-16"></i>
                                        <p class="text-muted mb-0 small">Username</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->username }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-envelope fs-16"></i>
                                        <p class="text-muted mb-0 small">Email</p>
                                    </div>
                                    <h6 class="mb-0 text-break">{{ $user->email }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-building fs-16"></i>
                                        <p class="text-muted mb-0 small">Dinas</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->unitKerja ? $user->unitKerja->nama : '-' }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <i class="bi bi-shield-check fs-16"></i>
                                        <p class="text-muted mb-0 small">Status</p>
                                    </div>
                                    <h6 class="mb-0">
                                        <span class="badge bg-{{ $user->status == 'aktif' ? 'success' : 'secondary' }}-subtle text-{{ $user->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($user->status ?? 'Active') }}
                                        </span>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Rubah Kata Sandi</h5>
                        
                        <form id="changePasswordForm" action="{{ route('profile.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="current_password" class="form-label fw-medium">Kata Sandi Sekarang</label>
                                    <div class="position-relative">
                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                               id="current_password" name="current_password" 
                                               value="{{ old('current_password') }}"
                                               placeholder="Masukkan kata sandi sekarang" required>
                                        <button type="button" class="btn btn-link position-absolute end-0 top-0 text-decoration-none" 
                                                style="z-index: 10;" onclick="togglePassword('current_password')">
                                            <i class="bi bi-eye" id="current_password-icon"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ __('Kata sandi salah') }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-medium">Kata Sandi Baru</label>
                                    <div class="position-relative">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" 
                                               value="{{ old('password') }}"
                                               placeholder="Masukkan kata sandi baru" required>
                                        <button type="button" class="btn btn-link position-absolute end-0 top-0 text-decoration-none" 
                                                style="z-index: 10;" onclick="togglePassword('password')">
                                            <i class="bi bi-eye" id="password-icon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Kata Sandi Baru</label>
                                    <div class="position-relative">
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" 
                                               value="{{ old('password_confirmation') }}"
                                               placeholder="Konfirmasi kata sandi baru" required>
                                        <button type="button" class="btn btn-link position-absolute end-0 top-0 text-decoration-none" 
                                                style="z-index: 10;" onclick="togglePassword('password_confirmation')">
                                            <i class="bi bi-eye" id="password_confirmation-icon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-key me-1"></i>Perbarui Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->
@endsection

@section('js')
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    
    <style>
        /* Style for password toggle button */
        .position-relative .btn-link {
            padding: 0.375rem 0.75rem;
            color: #6c757d;
        }
        .position-relative .btn-link:hover {
            color: #495057;
        }
        .position-relative .btn-link:focus {
            box-shadow: none;
        }
        /* Add padding to input to prevent text overlap with icon */
        .position-relative input[type="password"],
        .position-relative input[type="text"] {
            padding-right: 2.5rem;
        }
    </style>
    
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('avatar-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Toggle password visibility
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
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

        // Handle change password form submission with AJAX
        document.addEventListener('DOMContentLoaded', function() {
            const changePasswordForm = document.getElementById('changePasswordForm');
            
            if (changePasswordForm) {
                // Client-side validation function
                function validateForm() {
                    let isValid = true;
                    const errors = {};
                    
                    // Get form values
                    const currentPassword = changePasswordForm.querySelector('[name="current_password"]').value;
                    const password = changePasswordForm.querySelector('[name="password"]').value;
                    const passwordConfirmation = changePasswordForm.querySelector('[name="password_confirmation"]').value;
                    
                    // Clear previous errors
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                    document.querySelectorAll('.alert').forEach(el => el.remove());
                    
                    // Validate current password
                    if (!currentPassword) {
                        errors.current_password = ['Current password is required'];
                        isValid = false;
                    }
                    
                    // Validate new password
                    if (!password) {
                        errors.password = ['New password is required'];
                        isValid = false;
                    } else if (password.length < 8) {
                        errors.password = ['New password must be at least 8 characters'];
                        isValid = false;
                    }
                    
                    // Validate password confirmation
                    if (!passwordConfirmation) {
                        errors.password_confirmation = ['Password confirmation is required'];
                        isValid = false;
                    } else if (password && passwordConfirmation !== password) {
                        errors.password_confirmation = ['Password confirmation does not match'];
                        isValid = false;
                    }
                    
                    // Display errors if any
                    if (!isValid) {
                        displayErrors(errors);
                    }
                    
                    return isValid;
                }
                
                // Function to display errors
                function displayErrors(errors) {
                    // Clear previous errors first
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                    
                    Object.keys(errors).forEach(field => {
                        const input = changePasswordForm.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'invalid-feedback d-block';
                            errorDiv.textContent = errors[field][0];
                            input.parentNode.appendChild(errorDiv);
                        }
                    });
                    
                    
                    // Scroll to top to show alert
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
                
                // Real-time validation on input
                const passwordInput = changePasswordForm.querySelector('[name="password"]');
                const passwordConfirmInput = changePasswordForm.querySelector('[name="password_confirmation"]');
                
                // Validate password length on input
                passwordInput.addEventListener('input', function() {
                    const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                    if (this.value.length > 0 && this.value.length < 8) {
                        this.classList.add('is-invalid');
                        if (!errorDiv) {
                            const newErrorDiv = document.createElement('div');
                            newErrorDiv.className = 'invalid-feedback';
                            newErrorDiv.textContent = 'New password must be at least 8 characters';
                            this.parentNode.appendChild(newErrorDiv);
                        }
                    } else {
                        this.classList.remove('is-invalid');
                        if (errorDiv) {
                            errorDiv.remove();
                        }
                    }
                    
                    // Re-validate confirmation if already filled
                    if (passwordConfirmInput.value) {
                        validatePasswordConfirmation();
                    }
                });
                
                // Validate password confirmation on input
                function validatePasswordConfirmation() {
                    const errorDiv = passwordConfirmInput.parentNode.querySelector('.invalid-feedback');
                    if (passwordConfirmInput.value && passwordConfirmInput.value !== passwordInput.value) {
                        passwordConfirmInput.classList.add('is-invalid');
                        if (!errorDiv) {
                            const newErrorDiv = document.createElement('div');
                            newErrorDiv.className = 'invalid-feedback';
                            newErrorDiv.textContent = 'Password confirmation does not match';
                            passwordConfirmInput.parentNode.appendChild(newErrorDiv);
                        } else {
                            errorDiv.textContent = 'Password confirmation does not match';
                        }
                    } else {
                        passwordConfirmInput.classList.remove('is-invalid');
                        if (errorDiv) {
                            errorDiv.remove();
                        }
                    }
                }
                
                passwordConfirmInput.addEventListener('input', validatePasswordConfirmation);
                
                changePasswordForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get CSRF token first
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfToken || !csrfToken.content) {
                        console.error('CSRF token not found!');
                        alert('CSRF token not found. Please reload the page.');
                        return;
                    }
                    
                    // Validate form first
                    if (!validateForm()) {
                        return; // Stop if validation fails
                    }
                    
                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    
                    // Disable button and show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Updating...';
                    
                    // Clear alerts (keep input values)
                    document.querySelectorAll('.alert').forEach(el => el.remove());
                    
                    // Send AJAX request
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken.content,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response ok:', response.ok);
                        
                        // Clone response to read it twice
                        const clonedResponse = response.clone();
                        
                        if (!response.ok) {
                            return clonedResponse.json()
                                .then(data => {
                                    console.log('Error response data:', data);
                                    throw { response: data, status: response.status };
                                })
                                .catch(jsonError => {
                                    console.log('Failed to parse error JSON:', jsonError);
                                    // If can't parse JSON, create generic error
                                    if (jsonError.response) {
                                        throw jsonError; // Re-throw if already formatted
                                    }
                                    throw { 
                                        response: { 
                                            message: `Server error (${response.status})`,
                                            errors: {}
                                        }, 
                                        status: response.status 
                                    };
                                });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Success data:', data);
                        if (data.success) {
                            // Show success message
                            const alertHtml = `
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle me-2"></i>${data.message}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            `;
                            changePasswordForm.insertAdjacentHTML('beforebegin', alertHtml);
                            
                            // Reset form only on success
                            changePasswordForm.reset();
                            
                            // Scroll to top to show success message
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }
                    })
                    .catch(error => {
                        console.error('Error caught:', error);
                        
                        // Clear previous errors first
                        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                        document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                        
                        if (error.response) {
                            const data = error.response;
                            console.log('Error response data:', data);
                            
                            if (data.errors) {
                                // Display field-specific validation errors
                                console.log('Displaying field errors:', data.errors);
                                displayErrors(data.errors);
                                
                                // Also show alert at top
                                const alertHtml = `
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Update password gagal
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                `;
                                changePasswordForm.insertAdjacentHTML('beforebegin', alertHtml);
                            } else if (data.message) {
                                // Show general error message (like wrong current password)
                                console.log('Displaying error message:', data.message);
                                const alertHtml = `
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle me-2"></i>${data.message}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                `;
                                changePasswordForm.insertAdjacentHTML('beforebegin', alertHtml);
                            } else {
                                // Fallback error message
                                const alertHtml = `
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-triangle me-2"></i>An error occurred. Please try again.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                `;
                                changePasswordForm.insertAdjacentHTML('beforebegin', alertHtml);
                            }
                            
                            // Scroll to top to show error
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        } else {
                            // Network or other error
                            console.error('Network error:', error);
                            const alertHtml = `
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Network error. Please check your connection and try again.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            `;
                            changePasswordForm.insertAdjacentHTML('beforebegin', alertHtml);
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }
                    })
                    .finally(() => {
                        console.log('Finally block - restoring button');
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    });
                });
            }
        });
    </script>
@endsection