<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth page
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->redirectUrl(route('google.callback'))
            ->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cek apakah user dengan Google ID sudah ada
            $user = User::where('google_id', $googleUser->getId())->first();
            
            if ($user) {
                // User sudah ada, langsung login
                Auth::login($user);
                return redirect()->intended('/dashboard');
            }
            
            // Cek apakah email sudah terdaftar
            $existingUser = User::where('email', $googleUser->getEmail())->first();
            
            if ($existingUser) {
                // Update user dengan Google ID
                $existingUser->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
                
                Auth::login($existingUser);
                return redirect()->intended('/dashboard');
            }
            
            // Buat user baru
            // Generate username dari email
            $username = Str::before($googleUser->getEmail(), '@');
            $baseUsername = $username;
            $counter = 1;
            
            // Pastikan username unique
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }
            
            // Dapatkan role_id default (misalnya role user biasa)
            // Sesuaikan dengan role yang ada di database Anda
            $defaultRoleId = 1; // Ganti dengan ID role yang sesuai
            
            $newUser = User::create([
                'name' => $googleUser->getName(),
                'username' => $username,
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(16)), // Random password
                'role_id' => $defaultRoleId,
                'status' => 'Active',
                'email_verified_at' => now(), // Email sudah verified via Google
            ]);
            
            Auth::login($newUser);
            return redirect()->intended('/dashboard');
            
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
