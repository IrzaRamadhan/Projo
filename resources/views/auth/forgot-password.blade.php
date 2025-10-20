@extends('partials.layouts.master_auth')

@section('title', 'Lupa Password | Arise Digital App')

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
                            <h5 class="mb-3 fw-semibold text-center">Lupa Password</h5>
                            <p class="mb-8 text-center text-muted">Masukkan email Anda untuk menerima kode OTP</p>
                            
                            <form action="{{ route('send-otp') }}" method="POST">
                                @csrf
                                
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
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
                                    </div>
                                    
                                    <div class="col-12 mt-8">
                                        <button type="submit" class="btn btn-primary w-full mb-4">
                                            Kirim Kode OTP
                                            <i class="bi bi-send ms-1 fs-16"></i>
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