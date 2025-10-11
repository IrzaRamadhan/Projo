<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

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
}
