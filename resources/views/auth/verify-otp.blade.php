@extends('partials.layouts.master_auth')

@section('title', 'Verifikasi OTP | Arise Digital App')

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
                            <h5 class="mb-3 fw-semibold text-center">Verifikasi Kode OTP</h5>
                            <p class="mb-4 text-center text-muted">Masukkan kode 6 digit yang telah dikirim ke</p>
                            <p class="mb-8 text-center fw-semibold">{{ $email }}</p>
                            
                            <form action="{{ route('verify-otp.post') }}" method="POST">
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
                                        <label for="otp" class="form-label">Kode OTP <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control text-center fs-20 letter-spacing-4" 
                                               id="otp" name="otp"
                                               placeholder="000000" 
                                               maxlength="6" 
                                               pattern="[0-9]{6}"
                                               value="{{ old('otp') }}" 
                                               required
                                               style="letter-spacing: 0.5em;">
                                        <small class="text-muted">Kode OTP berlaku selama 5 menit</small>
                                    </div>
                                    
                                    <div class="col-12 mt-8">
                                        <button type="submit" class="btn btn-primary w-full mb-3">
                                            Verifikasi Kode OTP
                                            <i class="bi bi-check-circle ms-1 fs-16"></i>
                                        </button>
                                        
                                        <div class="text-center mb-3">
                                            <span class="text-muted">Tidak menerima kode?</span>
                                        </div>
                                        
                                        <button type="button" id="resendBtn" class="btn btn-outline-primary w-full mb-3" disabled>
                                            <span id="resendText">Kirim Ulang (<span id="countdown">60</span>s)</span>
                                        </button>
                                        
                                        <a href="{{ route('forgot-password') }}" class="btn btn-outline-secondary w-full">
                                            <i class="bi bi-arrow-left me-1"></i>
                                            Kembali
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
    // OTP input auto-focus and format
    document.getElementById('otp').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Countdown timer for resend button
    let countdown = 60;
    const resendBtn = document.getElementById('resendBtn');
    const countdownSpan = document.getElementById('countdown');
    const resendText = document.getElementById('resendText');
    
    const timer = setInterval(function() {
        countdown--;
        countdownSpan.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(timer);
            resendBtn.disabled = false;
            resendText.innerHTML = 'Kirim Ulang Kode OTP';
        }
    }, 1000);
    
    // Handle resend OTP
    resendBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Disable button and show loading
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
        
        // Create form data
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('email', '{{ $email }}');
        
        // Send request
        fetch('{{ route("resend-otp") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            // Parse the response to check for errors or success
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const hasError = doc.querySelector('.alert-danger');
            const hasSuccess = doc.querySelector('.alert-success');
            
            if (hasError) {
                // Show error message
                const errorText = hasError.textContent.trim();
                alert(errorText);
                
                // Re-enable button
                resendBtn.disabled = false;
                resendText.innerHTML = 'Kirim Ulang Kode OTP';
            } else {
                // Reload page to show success message and restart timer
                window.location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
            resendBtn.disabled = false;
            resendText.innerHTML = 'Kirim Ulang Kode OTP';
        });
    });
</script>
@endsection
