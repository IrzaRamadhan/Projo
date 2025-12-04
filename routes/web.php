<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GlobalSearchController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/check-token', [AuthController::class, 'checkToken'])->name('check.token');

// Forgot Password routes (public)
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('send-otp');
Route::get('/verify-otp', [AuthController::class, 'verifyOtpForm'])->name('verify-otp');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp.post');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend-otp');
Route::get('/reset-password-form', [AuthController::class, 'resetPasswordForm'])->name('reset-password-form');
Route::post('/reset-password', [AuthController::class, 'resetPasswordPost'])->name('reset-password.post');

// Test Email Route (Remove in production)
Route::get('/test-email', function () {
    $to = request('to', 'test@example.com');

    try {
        Mail::raw('🎉 Selamat! Email configuration Anda sudah bekerja dengan baik.\n\nIni adalah test email dari Arise Digital App.\n\nTanggal: ' . now()->format('d M Y H:i:s'), function ($message) use ($to) {
            $message->to($to)
                ->subject('Test Email - Arise Digital App');
        });

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil dikirim ke ' . $to,
            'note' => 'Cek inbox atau spam folder Anda',
            'config' => [
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'from' => config('mail.from.address'),
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim email',
            'error' => $e->getMessage(),
            'help' => 'Cek file EMAIL_SETUP_GUIDE.md untuk troubleshooting'
        ], 500);
    }
})->name('test-email');


// Preview OTP Email Template (Remove in production)
Route::get('/preview-otp-email', function () {
    $user = (object) [
        'name' => 'John Doe',
        'email' => 'johndoe@example.com'
    ];
    $otp = '123456';

    return view('emails.otp', compact('user', 'otp'));
})->name('preview-otp-email');

// Send Test OTP Email (Remove in production)
Route::get('/send-test-otp', function () {
    $to = request('to', 'test@example.com');

    try {
        $user = (object) [
            'name' => 'Test User',
            'email' => $to
        ];
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Mail::send('emails.otp', ['otp' => $otp, 'user' => $user], function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Kode OTP Reset Password - Test');
        });

        return response()->json([
            'success' => true,
            'message' => 'Email OTP berhasil dikirim ke ' . $to,
            'otp' => $otp,
            'note' => 'Cek inbox atau spam folder Anda. OTP untuk testing: ' . $otp
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim email OTP',
            'error' => $e->getMessage()
        ], 500);
    }
})->name('send-test-otp');

// Google OAuth routes (Session-based untuk web traditional)
Route::get('/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/google/logout', [\App\Http\Controllers\Auth\GoogleController::class, 'logout'])->name('google.logout');

// Dashboard routes (protected)
Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [GlobalSearchController::class, 'search'])->name('search.global');
    Route::get('/profile-user', [DashboardController::class, 'profileUser'])->name('profile.user');
    Route::get('/change-password', [DashboardController::class, 'changePassword'])->name('change.password');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password/update', [DashboardController::class, 'updatePassword'])->name('profile.password.update');

    // Notification routes
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Change Log routes
    Route::get('/changelog', [App\Http\Controllers\ChangeLogController::class, 'index'])->name('changelog.index');
    Route::get('/changelog/{id}', [App\Http\Controllers\ChangeLogController::class, 'show'])->name('changelog.show');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
});

// Include account-management routes before catch-all
require __DIR__ . '/account-management/web.php';

// Include faq-bantuan routes before catch-all
require __DIR__ . '/faq-bantuan/web.php';

// Include assets routes before catch-all
require __DIR__ . '/asset/web.php';

// Include SDM routes before catch-all
require __DIR__ . '/sdm/web.php';

require __DIR__ . '/lokasi/web.php';

require __DIR__ . '/vendor/web.php';

require __DIR__ . '/sub-kategori/web.php';

// Include risk management routes
require __DIR__ . '/risk-management.php';

// User Logs routes (protected)
Route::group(['middleware' => 'auth', 'prefix' => 'user-logs'], function () {
    Route::get('/', [App\Http\Controllers\UserLogController::class, 'index'])->name('user-logs.index');
    Route::get('/pending', [App\Http\Controllers\UserLogController::class, 'pending'])->name('user-logs.pending');
    Route::get('/export', [App\Http\Controllers\UserLogController::class, 'export'])->name('user-logs.export');
    Route::get('/{userLog}', [App\Http\Controllers\UserLogController::class, 'show'])->name('user-logs.show');
    Route::post('/{userLog}/approve', [App\Http\Controllers\UserLogController::class, 'approve'])->name('user-logs.approve');
    Route::post('/{userLog}/reject', [App\Http\Controllers\UserLogController::class, 'reject'])->name('user-logs.reject');
});

// API Documentation routes
Route::get('/api-docs', function () {
    return view('api-documentation');
})->name('api.docs');

Route::get('/swagger', function () {
    return view('l5-swagger::index');
})->name('api.swagger');

// Catch-all route for SPA routing (must be last)
Route::get('{any}', [DashboardController::class, 'spa'])->where('any', '.*');
