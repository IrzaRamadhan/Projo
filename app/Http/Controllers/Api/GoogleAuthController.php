<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    /**
     * @OA\Get(
     *      path="/google/redirect",
     *      operationId="googleRedirect",
     *      tags={"Authentication"},
     *      summary="Redirect to Google OAuth",
     *      description="Redirect user to Google OAuth consent screen",
     *      @OA\Response(
     *          response=302,
     *          description="Redirect to Google"
     *      )
     * )
     *
     * Redirect the user to the Google authentication page.
     */
    public function redirectToGoogle()
    {
        try {
            return Socialite::driver('google')->redirect();
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to redirect to Google',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/google/callback",
     *      operationId="googleCallback",
     *      tags={"Authentication"},
     *      summary="Handle Google OAuth callback",
     *      description="Handle the callback from Google OAuth and authenticate user",
     *      @OA\Parameter(
     *          name="code",
     *          in="query",
     *          description="Authorization code from Google",
     *          required=true,
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Login successful",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="access_token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."),
     *              @OA\Property(property="token_type", type="string", example="bearer"),
     *              @OA\Property(property="expires_in", type="integer", example=3600),
     *              @OA\Property(
     *                  property="user",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="John Doe"),
     *                  @OA\Property(property="email", type="string", example="john@example.com"),
     *                  @OA\Property(property="google_id", type="string", example="1234567890"),
     *                  @OA\Property(property="avatar", type="string", example="https://lh3.googleusercontent.com/...")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Authentication failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Failed to authenticate with Google")
     *          )
     *      )
     * )
     *
     * Obtain the user information from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            // Get user info from Google
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Find or create user
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $googleUser->getEmail())
                        ->first();

            if ($user) {
                // Update existing user with Google info if not already set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->getId();
                }
                if (!$user->avatar) {
                    $user->avatar = $googleUser->getAvatar();
                }
                $user->save();
            } else {
                // Get default role (OPD) or first available role
                $defaultRole = Role::where('name', 'OPD')->first() ?? Role::first();
                
                if (!$defaultRole) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'No roles available in the system. Please contact administrator.'
                    ], 500);
                }

                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'username' => $this->generateUniqueUsername($googleUser->getEmail()),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role_id' => $defaultRole->id,
                    'status' => 'Active',
                    'password' => null, // No password for Google users
                ]);
            }

            // Generate JWT token
            $token = Auth::guard('api')->login($user);

            return response()->json([
                'status' => 'success',
                'message' => 'Login with Google successful',
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
                'user' => $user
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to authenticate with Google',
                'error' => $e->getMessage()
            ], 401);
        }
    }

    /**
     * Generate a unique username from email
     */
    private function generateUniqueUsername($email)
    {
        $username = Str::before($email, '@');
        $originalUsername = $username;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
