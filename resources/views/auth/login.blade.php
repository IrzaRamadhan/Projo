@extends('partials.layouts.master_auth')

@section('title', 'Sign In| Arise Digital App')

@section('content')

    <!-- START -->
    <div>
        <img src="assets/images/auth/login_bg.jpg" alt="Auth Background"
            class="auth-bg light w-full h-full opacity-60 position-absolute top-0">
        <img src="assets/images/auth/auth_bg_dark.jpg" alt="Auth Background" class="auth-bg d-none dark">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-10">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card mx-xxl-8">
                        <div class="card-body py-12 px-8">
                            <!-- <img src="assets/images/logo-dark.png" alt="Logo Dark" height="90"
                                class="mb-4 mx-auto d-block"> -->
                            <img src="{{  asset('assets/images/logo.png')  }}" alt="Logo Light" height="90"
                                class="mb-4 mx-auto d-block">
                            <h6 class="mb-3 mb-8 fw-medium text-center">Welcome back, please fill in your credentials!</h6>
                            <form action="{{ route('login.post') }}" method="POST">
                                @csrf
                                @if ($errors->any())
                                    <div class="alert alert-danger mb-4">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                {{ $error }}
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Display session error messages -->
                                @if (session('error'))
                                    <div class="alert alert-danger mb-4">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success mb-4">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                
                                <div id="errorMessage" class="alert alert-danger d-none mb-4"></div>
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="login" class="form-label">Email or Username <span
                                                class="text-danger">*</span></label>

                                        <input type="text" class="form-control" id="login" name="login"
                                            placeholder="Enter your email or username" value="{{ old('login') }}" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">Password <span
                                                class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Enter your password" required>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="rememberMe">
                                                <label class="form-check-label" for="rememberMe">Remember me</label>
                                            </div>
                                            <div class="form-text">
                                                <a href="{{ route('forgot-password') }}"
                                                    class="link link-primary text-muted text-decoration-underline">Forgot
                                                    password?</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-8">
                                        <button type="submit" id="loginBtn" class="btn btn-primary w-full mb-4">
                                            <span id="loginBtnText">Sign In</span>
                                            <span id="loginBtnLoader" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                                            <i class="bi bi-box-arrow-in-right ms-1 fs-16" id="loginIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                <a href="{{ route('google.redirect') }}"
                                    class="mb-10 btn btn-outline-light w-full mb-4 d-flex align-items-center gap-2 justify-content-center text-muted"><img
                                        src="assets/images/google.png" alt="Google Image" class="h-20px w-20px">Sign in with
                                    google
                                </a>
                                
                                <p class="position-relative text-center fs-12 mb-0">© 2025 Arise.</p>
                            </form>
                            <div class="text-center">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
