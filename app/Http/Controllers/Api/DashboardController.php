<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/dashboard",
     *      operationId="getDashboard",
     *      tags={"Dashboard"},
     *      summary="Get dashboard data",
     *      description="Get dashboard data for authenticated user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Dashboard data retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Dashboard data retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="user",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                      @OA\Property(property="email", type="string", example="diskominfo@example.com"),
     *                      @OA\Property(property="username", type="string", example="diskominfo"),
     *                      @OA\Property(property="status", type="string", example="Active"),
     *                      @OA\Property(property="role_id", type="integer", example=1)
     *                  ),
     *                  @OA\Property(
     *                      property="role",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="diskominfo")
     *                  ),
     *                  @OA\Property(
     *                      property="permissions",
     *                      type="object",
     *                      @OA\Property(property="can_manage_users", type="boolean", example=true),
     *                      @OA\Property(property="can_manage_faqs", type="boolean", example=true)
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
     * Get dashboard data for authenticated user
     */
    public function index()
    {
        try {
            $user = Auth::guard('api')->user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Load user with role relationship
            $user = \App\Models\User::with('role')->find($user->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Dashboard data retrieved successfully',
                'data' => [
                    'user' => $user,
                    'role' => $user->role,
                    'permissions' => $this->getUserPermissions($user)
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/dashboard/stats",
     *      operationId="getDashboardStats",
     *      tags={"Dashboard"},
     *      summary="Get dashboard statistics",
     *      description="Get user statistics based on role",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Dashboard statistics retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Dashboard statistics retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="total_users", type="integer", example=4, description="Based on seeder: 4 users (diskominfo, opd, verificator, auditor)"),
     *                  @OA\Property(property="total_faqs", type="integer", example=10, description="Based on FaqBantuanSeeder: 10 FAQ entries"),
     *                  @OA\Property(property="active_users", type="integer", example=4, description="All seeder users are active by default"),
     *                  @OA\Property(property="total_roles", type="integer", example=4, description="Based on RoleSeeder: diskominfo, opd, verificator, auditor")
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
     * Get user statistics based on role
     */
    public function getStats()
    {
        try {
            $user = Auth::guard('api')->user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized'
                ], 401);
            }

            $stats = [];
            
            // Get statistics based on user role
            switch ($user->role->name) {
                case 'diskominfo':
                case 'auditor':
                    // Admin stats - can see all data
                    $stats = [
                        'total_users' => \App\Models\User::count(),
                        'total_faqs' => \App\Models\FaqBantuan::count(),
                        'active_users' => \App\Models\User::where('status', 'Active')->count(),
                        'total_roles' => \App\Models\Role::count(),
                    ];
                    break;
                    
                case 'opd':
                    // OPD specific stats
                    $stats = [
                        'my_faqs' => \App\Models\FaqBantuan::where('role_id', $user->role_id)->count(),
                        'profile_status' => $user->status,
                    ];
                    break;
                    
                case 'verificator':
                    // Verificator specific stats
                    $stats = [
                        'pending_verifications' => 0, // Placeholder for future implementation
                        'completed_verifications' => 0, // Placeholder
                    ];
                    break;
                    
                default:
                    $stats = [
                        'profile_status' => $user->status,
                    ];
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Dashboard statistics retrieved successfully',
                'data' => $stats
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user permissions based on role
     */
    private function getUserPermissions($user)
    {
        $permissions = [];
        
        switch ($user->role->name) {
            case 'diskominfo':
                $permissions = [
                    'can_manage_users' => true,
                    'can_manage_faqs' => true,
                    'can_view_reports' => true,
                    'can_manage_roles' => true,
                ];
                break;
                
            case 'auditor':
                $permissions = [
                    'can_manage_users' => true,
                    'can_manage_faqs' => true,
                    'can_view_reports' => true,
                    'can_manage_roles' => false,
                ];
                break;
                
            case 'opd':
                $permissions = [
                    'can_manage_users' => false,
                    'can_manage_faqs' => false,
                    'can_view_reports' => false,
                    'can_manage_roles' => false,
                ];
                break;
                
            case 'verificator':
                $permissions = [
                    'can_manage_users' => false,
                    'can_manage_faqs' => false,
                    'can_view_reports' => false,
                    'can_manage_roles' => false,
                    'can_verify' => true,
                ];
                break;
                
            default:
                $permissions = [
                    'can_manage_users' => false,
                    'can_manage_faqs' => false,
                    'can_view_reports' => false,
                    'can_manage_roles' => false,
                ];
        }
        
        return $permissions;
    }
}