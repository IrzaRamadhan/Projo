<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class SsoController extends Controller
{
    /**
     * Handle SSO callback from external authentication system
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function callback(Request $request)
    {
        try {
            return $request;
            $sso_token = $request->token;

            return $sso_token;
            

        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan pada proses SSO: ' . $e->getMessage());
        }
    }

    /**
     * Get dashboard URL based on user role
     * 
     * @param User $user
     * @return string
     */
    private function getDashboardUrlByRole(User $user): string
    {
        if (!$user->role) {
            return '/api/dashboard';
        }

        $roleName = strtolower($user->role->nama);

        // Map role names to dashboard URLs
        $dashboardMap = [
            'opd' => '/api/opd/dashboard',
            'verificator' => '/api/verificator/dashboard',
            'verifikator' => '/api/verificator/dashboard',
            'diskominfo' => '/api/diskominfo/dashboard',
            'auditor' => '/api/auditor/dashboard',
            'admin' => '/api/dashboard',
        ];

        return $dashboardMap[$roleName] ?? '/api/dashboard';
    }
}
