<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Services\UserActivityService;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     */
    public function __construct()
    {
        // Constructor can be empty, we'll handle auth in middleware
    }

    /**
     * @OA\Post(
     *      path="/api/login",
     *      operationId="login",
     *      tags={"Authentication"},
     *      summary="User login",
     *      description="Login user with email/username and password. All seeder users use password: 'password'",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"login","password"},
     *              @OA\Property(
     *                  property="login", 
     *                  type="string", 
     *                  example="diskominfo@diskominfo.go.id", 
     *                  description="Email or username. Available test accounts: diskominfo@diskominfo.go.id (or username: diskominfo), opd@dinkominfo.go.id (opd_kominfo), opd@dinkes.go.id (opd_kesehatan), verifikator@dinkominfo.go.id (verif_kominfo), verifikator@dinkes.go.id (verif_kesehatan), auditor@example.com (auditor), admin@dinkominfo.go.id (admin_kominfo), admin@dinkes.go.id (admin_kesehatan), teknisi@dinkominfo.go.id (teknisi_kominfo), bidang@dinkes.go.id (bidang_kesehatan), seksi@dinkominfo.go.id (seksi_kominfo)"
     *              ),
     *              @OA\Property(property="password", type="string", format="password", example="password", description="Default password for all seeder users is 'password'")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Login successful",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Login successful"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="user",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                      @OA\Property(property="email", type="string", example="diskominfo@diskominfo.go.idd"),
     *                      @OA\Property(property="username", type="string", example="diskominfo"),
     *                      @OA\Property(property="status", type="string", example="Active"),
     *                      @OA\Property(property="role_id", type="integer", example=1)
     *                  ),
     *                  @OA\Property(property="access_token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."),
     *                  @OA\Property(property="token_type", type="string", example="bearer"),
     *                  @OA\Property(property="expires_in", type="integer", example=604800, description="Token expiration in seconds (7 days)")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Invalid credentials",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Invalid credentials")
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Validation failed"),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  @OA\Property(
     *                      property="login",
     *                      type="array",
     *                      @OA\Items(type="string", example="The login field is required.")
     *                  )
     *              )
     *          )
     *      )
     * )
     *
     * Get a JWT via given credentials.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Log aktivitas login
        $user = Auth::guard('api')->user();
        UserActivityService::logLogin($user);

        return $this->respondWithToken($token);
    }

    /**
     * @OA\Post(
     *      path="/api/register",
     *      operationId="register",
     *      tags={"Authentication"},
     *      summary="User registration",
     *      description="Register a new user account",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"name","email","password","password_confirmation","role"},
     *              @OA\Property(property="name", type="string", example="John Doe", description="User full name"),
     *              @OA\Property(property="email", type="string", format="email", example="john@example.com", description="Unique email address"),
     *              @OA\Property(property="password", type="string", format="password", example="password123", description="Password (min 6 characters)"),
     *              @OA\Property(property="password_confirmation", type="string", format="password", example="password123", description="Password confirmation"),
     *              @OA\Property(property="role", type="string", enum={"opd", "verificator", "diskominfo", "auditor"}, example="opd", description="User role")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="User created successfully"),
     *              @OA\Property(
     *                  property="user",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=5),
     *                  @OA\Property(property="name", type="string", example="John Doe"),
     *                  @OA\Property(property="email", type="string", example="john@example.com"),
     *                  @OA\Property(property="role", type="string", example="opd"),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Validation failed"),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  @OA\Property(
     *                      property="email",
     *                      type="array",
     *                      @OA\Items(type="string", example="The email has already been taken.")
     *                  )
     *              )
     *          )
     *      )
     * )
     *
     * Register a User.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|confirmed|min:6',
            'role' => 'required|in:opd,verificator,diskominfo,auditor',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    /**
     * @OA\Post(
     *      path="/api/forgot-password",
     *      operationId="forgotPassword",
     *      tags={"Authentication"},
     *      summary="Request password reset OTP",
     *      description="Send a one-time OTP to the user's email for password reset",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"email"},
     *              @OA\Property(property="email", type="string", format="email", example="user@example.com")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="OTP sent",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="OTP sent to email if account exists")
     *          )
     *      ),
     *      @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->input('email');
        $user = User::where('email', $email)->first();

        // Always return success message to avoid revealing account existence
        if (!$user) {
            return response()->json([
                'status' => 'success',
                'message' => 'If the account exists, an OTP has been sent to the email.'
            ], 200);
        }

        // Throttle: last sent less than 60 seconds
        if ($user->otp_last_sent_at && Carbon::parse($user->otp_last_sent_at)->gt(Carbon::now()->subMinute())) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please wait before requesting another OTP.'
            ], 429);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(5);
        $user->otp_last_sent_at = Carbon::now();
        $user->otp_attempts = 0;
        $user->save();

        try {
            // Use Mail::raw to avoid Mime type issues with setBody on newer Symfony Mailer
            // Mail::raw("Kode OTP Anda: {$otp}", function ($message) use ($user) {
            //     $message->to($user->email)
            //         ->subject('Kode OTP reset password');
            // });
            Mail::send('emails.otp', ['otp' => $otp, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Kode OTP Reset Password');
            });
        } catch (\Exception $e) {
            // Log the error for debugging but still return success to avoid account enumeration
            Log::error('Failed to send OTP email: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'If the account exists, an OTP has been sent to the email.'
        ], 200);
    }

    /**
     * @OA\Post(
     *      path="/api/verify-otp",
     *      operationId="verifyOtp",
     *      tags={"Authentication"},
     *      summary="Verify OTP and return a reset token",
     *      description="Verify the OTP sent to email. Returns a short-lived reset token to change password.",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"email","otp"},
     *              @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *              @OA\Property(property="otp", type="string", example="123456")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="OTP verified",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="reset_token", type="string", example="randomtoken..."),
     *              @OA\Property(property="expires_in", type="integer", example=900)
     *          )
     *      ),
     *      @OA\Response(response=422, description="Validation failed"),
     *      @OA\Response(response=400, description="Invalid or expired OTP")
     * )
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP or email'], 400);
        }

        if (!$user->otp_code || !$user->otp_expires_at) {
            return response()->json(['status' => 'error', 'message' => 'No OTP requested or OTP expired'], 400);
        }

        if (Carbon::parse($user->otp_expires_at)->lt(Carbon::now())) {
            return response()->json(['status' => 'error', 'message' => 'OTP has expired'], 400);
        }

        if ($user->otp_attempts >= 5) {
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->otp_attempts = 0;
            $user->save();
            return response()->json(['status' => 'error', 'message' => 'Too many attempts, request a new OTP'], 400);
        }

        if ($user->otp_code !== $request->input('otp')) {
            $user->otp_attempts = ($user->otp_attempts ?? 0) + 1;
            $user->save();
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP'], 400);
        }

        // OTP verified: create a short-lived reset token and store email in cache keyed by token
        $resetToken = Str::random(64);
        Cache::put('password_reset_' . $resetToken, $user->email, now()->addMinutes(15));

        // Clear OTP fields
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->otp_attempts = 0;
        $user->save();

        return response()->json([
            'status' => 'success',
            'reset_token' => $resetToken,
            'expires_in' => 15 * 60
        ], 200);
    }

    /**
     * @OA\Post(
     *      path="/api/reset-password",
     *      operationId="resetPassword",
     *      tags={"Authentication"},
     *      summary="Reset password using reset token",
     *      description="Reset password using the reset_token obtained from verifying OTP",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"reset_token","email","password","password_confirmation"},
     *              @OA\Property(property="reset_token", type="string", example="randomtoken..."),
     *              @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *              @OA\Property(property="password", type="string", format="password", example="newpassword"),
     *              @OA\Property(property="password_confirmation", type="string", format="password", example="newpassword")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Password reset successful"),
     *      @OA\Response(response=422, description="Validation failed"),
     *      @OA\Response(response=400, description="Invalid or expired reset token")
     * )
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reset_token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $resetToken = $request->input('reset_token');
        $cachedEmail = Cache::get('password_reset_' . $resetToken);
        if (!$cachedEmail || $cachedEmail !== $request->input('email')) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired reset token'], 400);
        }

        $user = User::where('email', $cachedEmail)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        // Remove cache token
        Cache::forget('password_reset_' . $resetToken);

        return response()->json(['status' => 'success', 'message' => 'Password has been reset'], 200);
    }

    /**
     * @OA\Post(
     *      path="/api/resend-otp",
     *      operationId="resendOtp",
     *      tags={"Authentication"},
     *      summary="Resend OTP to email",
     *      description="Resend a previously requested OTP to the user's email",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"email"},
     *              @OA\Property(property="email", type="string", format="email", example="user@example.com")
     *          )
     *      ),
     *      @OA\Response(response=200, description="OTP resent if account exists"),
     *      @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function resendOtp(Request $request)
    {
        return $this->forgotPassword($request);
    }

    /**
     * @OA\Post(
     *      path="/api/logout",
     *      operationId="logout",
     *      tags={"Authentication"},
     *      summary="User logout",
     *      description="Logout user and invalidate JWT token",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Logout successful",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Successfully logged out")
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Unauthorized")
     *          )
     *      )
     * )
     *
     * Log the user out (Invalidate the token).
     */
    public function logout()
    {
        $user = Auth::guard('api')->user();

        // Log aktivitas logout
        if ($user) {
            UserActivityService::logLogout($user);
        }

        Auth::guard('api')->logout();

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/refresh",
     *      operationId="refresh",
     *      tags={"Authentication"},
     *      summary="Refresh JWT token",
     *      description="Refresh the JWT token to get a new one",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Token refreshed successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="access_token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."),
     *              @OA\Property(property="token_type", type="string", example="bearer"),
     *              @OA\Property(property="expires_in", type="integer", example=604800, description="Token expiration in seconds (7 days)"),
     *              @OA\Property(
     *                  property="user",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                  @OA\Property(property="email", type="string", example="diskominfo@diskominfo.go.id"),
     *                  @OA\Property(property="username", type="string", example="diskominfo"),
     *                  @OA\Property(property="role_id", type="integer", example=1)
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Token refresh failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Token refresh failed")
     *          )
     *      )
     * )
     *
     * Refresh a token.
     */
    public function refresh()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
            return $this->respondWithToken($newToken);
        } catch (JWTException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token refresh failed'
            ], 401);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/me",
     *      operationId="me",
     *      tags={"Authentication"},
     *      summary="Get current user",
     *      description="Get the authenticated user information",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="User information retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(
     *                  property="user",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                  @OA\Property(property="email", type="string", example="diskominfo@diskominfo.go.id"),
     *                  @OA\Property(property="username", type="string", example="diskominfo"),
     *                  @OA\Property(property="status", type="string", example="Active"),
     *                  @OA\Property(property="role_id", type="integer", example=1)
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Unauthorized")
     *          )
     *      )
     * )
     *
     * Get the authenticated User.
     */
    public function me()
    {
        return response()->json([
            'status' => 'success',
            'user' => Auth::guard('api')->user()
        ]);
    }

    /**
     * @OA\Patch(
     *      path="/api/profile",
     *      operationId="updateProfile",
     *      tags={"Authentication"},
     *      summary="Update user profile",
     *      description="Update authenticated user profile information including name, username, email, password, role and unit kerja",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"name","username","email","role_id","unit_kerja_id"},
     *              @OA\Property(property="name", type="string", example="Bayu Saputra", description="Full name"),
     *              @OA\Property(property="username", type="string", example="bayu28739", description="Username (must be unique)"),
     *              @OA\Property(property="email", type="string", format="email", example="bayusaputra563@gmail.com", description="Email address (must be unique)"),
     *              @OA\Property(property="password", type="string", format="password", example="newpassword123", description="New password (optional - if empty, password won't be changed)"),
     *              @OA\Property(property="role_id", type="integer", example=3, description="Role ID (1=admin, 2=opd, 3=verifikator, etc.)"),
     *              @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Unit kerja/dinas ID")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Profile updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Profile updated successfully"),
     *              @OA\Property(
     *                  property="user",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Bayu Saputra"),
     *                  @OA\Property(property="email", type="string", example="bayusaputra563@gmail.com"),
     *                  @OA\Property(property="username", type="string", example="bayu28739"),
     *                  @OA\Property(property="role_id", type="integer", example=3),
     *                  @OA\Property(property="unit_kerja_id", type="integer", example=1),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Validation failed"),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  @OA\Property(
     *                      property="email",
     *                      type="array",
     *                      @OA\Items(type="string", example="The email has already been taken.")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="Unauthorized")
     *          )
     *      )
     * )
     *
     * Update authenticated user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:100|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|integer|exists:roles,id',
            'unit_kerja_id' => 'required|integer|exists:unit_kerjas,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update user data
        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'unit_kerja_id' => $request->unit_kerja_id,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Refresh user data from database to get updated values
        $user->refresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'user' => $user
        ], 200);
    }

    /**
     * Get the token array structure.
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'status' => 'success',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60, // TTL in seconds
            'user' => Auth::guard('api')->user()
        ]);
    }
}
