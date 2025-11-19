<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        $loginField = $request->login;
        $password = $request->password;

        // Determine if login field is email or username
        $credentials = [];
        if (filter_var($loginField, FILTER_VALIDATE_EMAIL)) {
            // It's an email
            $credentials = [
                'email' => $loginField,
                'password' => $password
            ];
        } else {
            // It's a username
            $credentials = [
                'username' => $loginField,
                'password' => $password
            ];
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = JWTAuth::fromUser($user);

            return redirect()->route('dashboard')->with('jwt_token', $token);
        }

        return redirect()->back()->withErrors(['login' => 'Invalid credentials'])->withInput();
    }

    public function logout(Request $request)
    {
        try {
            // Invalidate JWT token if exists
            $token = JWTAuth::getToken();
            if ($token) {
                JWTAuth::invalidate($token);
            }
            
            // Logout from Laravel session
            Auth::logout();
            
            // Invalidate the session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('success', 'Successfully logged out');
        } catch (\Exception $e) {
            // Force logout even if JWT invalidation fails
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('success', 'Successfully logged out');
        }
    }

    /**
     * Check if JWT token is still valid
     */
    public function checkToken(Request $request)
    {
        try {
            // Check Laravel session first
            if (!Auth::check()) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Not authenticated via session',
                    'redirect' => route('login')
                ], 401);
            }

            // Try to get and validate JWT token
            $token = JWTAuth::getToken();
            if (!$token) {
                return response()->json([
                    'valid' => false,
                    'message' => 'No JWT token found',
                    'session_valid' => true,
                    'user' => Auth::user()
                ], 200);
            }

            // Validate JWT token
            $user = JWTAuth::parseToken()->authenticate();
            
            if (!$user) {
                return response()->json([
                    'valid' => false,
                    'message' => 'JWT token is invalid',
                    'session_valid' => true,
                    'user' => Auth::user()
                ], 200);
            }

            return response()->json([
                'valid' => true,
                'message' => 'Both session and JWT token are valid',
                'session_valid' => true,
                'jwt_valid' => true,
                'user' => $user,
                'token_payload' => JWTAuth::getPayload()
            ], 200);

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json([
                'valid' => false,
                'message' => 'JWT token has expired',
                'session_valid' => Auth::check(),
                'user' => Auth::check() ? Auth::user() : null
            ], 401);

        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json([
                'valid' => false,
                'message' => 'JWT token is invalid',
                'session_valid' => Auth::check(),
                'user' => Auth::check() ? Auth::user() : null
            ], 401);

        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'valid' => false,
                'message' => 'JWT token error: ' . $e->getMessage(),
                'session_valid' => Auth::check(),
                'user' => Auth::check() ? Auth::user() : null
            ], 401);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
                'session_valid' => Auth::check(),
                'user' => Auth::check() ? Auth::user() : null
            ], 500);
        }
    }

    public function forgotPassword(Request $request)
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->withErrors(['email' => 'Email tidak ditemukan'])->withInput();
        }

        // Check if OTP was sent less than 1 minute ago
        if ($user->otp_last_sent_at && Carbon::now()->lt($user->otp_last_sent_at->addMinute())) {
            $remainingSeconds = Carbon::now()->diffInSeconds($user->otp_last_sent_at->addMinute());
            Log::warning('OTP rate limit hit', [
                'email' => $user->email,
                'remaining_seconds' => $remainingSeconds,
                'last_sent' => $user->otp_last_sent_at
            ]);
            return redirect()->back()->withErrors(['email' => "Mohon tunggu {$remainingSeconds} detik sebelum mengirim ulang kode OTP"])->withInput();
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save OTP to user (expires in 5 minutes)
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(5);
        $user->otp_last_sent_at = Carbon::now();
        $user->otp_attempts = 0; // Reset counter percobaan
        $user->save();

        // Send OTP via email
        try {
            Log::info('Attempting to send OTP', [
                'email' => $user->email,
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host')
            ]);
            
            Mail::send('emails.otp', ['otp' => $otp, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Kode OTP Reset Password');
            });

            Log::info('OTP email sent successfully', ['email' => $user->email]);

            return redirect()->route('verify-otp')->with([
                'email' => $user->email,
                'success' => 'Kode OTP telah dikirim ke email Anda'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email', [
                'email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'mailer_config' => [
                    'driver' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'from' => config('mail.from.address')
                ]
            ]);
            return redirect()->back()->withErrors(['email' => 'Gagal mengirim email. Silakan coba lagi. Error: ' . $e->getMessage()])->withInput();
        }
    }

    public function verifyOtpForm(Request $request)
    {
        $email = session('email');
        if (!$email) {
            return redirect()->route('forgot-password')->withErrors(['error' => 'Session expired. Silakan ulangi proses.']);
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()
                ->with('email', $request->email)
                ->withErrors(['otp' => 'Email tidak ditemukan'])
                ->withInput();
        }

        if (!$user->otp_code || !$user->otp_expires_at) {
            return redirect()->back()
                ->with('email', $request->email)
                ->withErrors(['otp' => 'Kode OTP tidak valid atau belum diminta'])
                ->withInput();
        }

        // Check if OTP has expired
        if ($user->otp_expires_at->lt(Carbon::now())) {
            return redirect()->back()
                ->with('email', $request->email)
                ->withErrors(['otp' => 'Kode OTP telah kadaluarsa. Silakan minta kode baru.'])
                ->withInput();
        }

        // Check if too many attempts (max 5 attempts)
        if ($user->otp_attempts >= 5) {
            // Clear OTP and force user to request new one
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->otp_attempts = 0;
            $user->save();
            
            return redirect()->route('forgot-password')
                ->withErrors(['error' => 'Terlalu banyak percobaan gagal. Silakan minta kode OTP baru.']);
        }

        // Verify OTP
        if ($user->otp_code !== $request->otp) {
            // Increment attempt counter
            $user->otp_attempts += 1;
            $user->save();
            
            $remainingAttempts = 5 - $user->otp_attempts;
            
            if ($remainingAttempts > 0) {
                return redirect()->back()
                    ->with('email', $request->email)
                    ->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$remainingAttempts}x"])
                    ->withInput();
            } else {
                return redirect()->back()
                    ->with('email', $request->email)
                    ->withErrors(['otp' => 'Kode OTP tidak sesuai. Ini adalah percobaan terakhir Anda.'])
                    ->withInput();
            }
        }

        // OTP verified successfully! Clear OTP data and redirect to reset password page
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->otp_attempts = 0;
        $user->save();

        return redirect()->route('reset-password-form')->with([
            'email' => $user->email,
            'otp_verified' => true,
            'success' => 'Kode OTP berhasil diverifikasi'
        ]);
    }


    public function resetPasswordForm(Request $request)
    {
        $email = session('email');
        $otpVerified = session('otp_verified');

        if (!$email || !$otpVerified) {
            return redirect()->route('forgot-password')->withErrors(['error' => 'Session expired atau OTP belum diverifikasi. Silakan ulangi proses.']);
        }

        return view('auth.reset-password', ['email' => $email])->with([
            'email' => $email,
            'otp_verified' => $otpVerified,
        ]);
    }

    public function resetPasswordPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify session
        if (session('email') !== $request->email || !session('otp_verified')) {
            return redirect()->route('forgot-password')
                ->withErrors(['error' => 'Session invalid. Silakan ulangi proses.']);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()
                ->with('email', $request->email)
                ->withErrors(['email' => 'Email tidak ditemukan'])
                ->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear session data
        session()->forget(['email', 'otp_verified']);

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        return $this->sendOtp($request);
    }
}
