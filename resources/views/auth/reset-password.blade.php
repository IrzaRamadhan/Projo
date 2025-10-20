@extends('partials.layouts.master_auth')

@section('title', 'Reset Password | Arise Digital App')

@section('content')

    <!-- START -->
    <div>
        <img src="{{ asset('assets/images/auth/login_bg.jpg') }}" alt="Auth Background"
            class="auth-bg light w-full h-full opacity-60 position-absolute top-0">
        <img src="{{ asset('assets/images/auth/auth_bg_dark.jpg') }}" alt="Auth Background" class="auth-bg d-none dark">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-10">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card mx-xxl-8">
                        <div class="card-body py-12 px-8">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Light" height="90"
                                class="mb-4 mx-auto d-block">
                            <h5 class="mb-3 fw-semibold text-center">Reset Password</h5>
                            <p class="mb-8 text-center text-muted">Masukkan password baru untuk akun Anda</p>
                            
                            <form action="{{ route('reset-password.post') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">
                                
                                @if ($errors->any())
                                    <div class="alert alert-danger mb-4">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success mb-4">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="email_display" class="form-label">Email</label>
                                        <input type="text" class="form-control" id="email_display"
                                            value="{{ $email }}" disabled>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Masukkan password baru" required minlength="8">
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="bi bi-eye" id="eyeIcon"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted">Minimal 8 karakter</small>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                                placeholder="Konfirmasi password baru" required minlength="8">
                                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                                                <i class="bi bi-eye" id="eyeIconConfirmation"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 mt-8">
                                        <button type="submit" class="btn btn-primary w-full mb-3">
                                            Reset Password
                                            <i class="bi bi-check-circle ms-1 fs-16"></i>
                                        </button>
                                        
                                        <a href="{{ route('login') }}" class="btn btn-outline-secondary w-full">
                                            <i class="bi bi-arrow-left me-1"></i>
                                            Kembali ke Login
                                        </a>
                                    </div>
                                </div>
                                
                                <p class="position-relative text-center fs-12 mb-0 mt-8">© 2025 Arise.</p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    });
    
    document.getElementById('togglePasswordConfirmation').addEventListener('click', function() {
        const passwordInput = document.getElementById('password_confirmation');
        const eyeIcon = document.getElementById('eyeIconConfirmation');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    });
    
    // Validate password match on submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;
        
        if (password !== passwordConfirmation) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok!');
        }
    });
</script>
@endsection
