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
     *      description="Get user statistics based on role, includes asset aggregates",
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
     *                  @OA\Property(property="total_users", type="integer", example=4, description="Total users (global)") ,
     *                  @OA\Property(property="total_faqs", type="integer", example=10, description="Total FAQ entries"),
     *                  @OA\Property(property="total_roles", type="integer", example=4, description="Total roles"),
     *                  @OA\Property(
     *                      property="assets",
     *                      type="object",
     *                      @OA\Property(property="grand_total", type="integer", example=123, description="Grand total of assets (scoped by role/dinas where applicable)"),
     *                      @OA\Property(property="aktif", type="integer", example=80, description="Jumlah aset dengan status 'aktif'"),
     *                      @OA\Property(property="maintenance", type="integer", example=10, description="Jumlah aset dengan status 'maintenance'"),
     *                      @OA\Property(property="nonaktif", type="integer", example=30, description="Jumlah aset dengan status 'nonaktif'"),
     *                      @OA\Property(property="akan_dihapus", type="integer", example=3, description="Jumlah aset dengan status 'akan-dihapus'")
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

            // Build base asset query scoped by user role (same logic as web DashboardController)
            $assetQuery = \App\Models\Asset::query();
            $userRole = strtolower($user->role->nama ?? '');
            if (in_array($userRole, ['opd', 'verificator', 'verifikator']) && $user->dinas_id) {
                // $assetQuery->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
            }

            // Common stats (available to all roles but scoped where appropriate)
            $totalUsers = \App\Models\User::count();
            $totalFaqs = \App\Models\FaqBantuan::count();
            $totalRoles = \App\Models\Role::count();

            // Asset-specific stats requested: grand total and by status
            $assetGrandTotal = (clone $assetQuery)->count();
            $assetActive = (clone $assetQuery)->where('status', 'aktif')->count();
            $assetMaintenance = (clone $assetQuery)->where('status', 'maintenance')->count();
            $assetNonaktif = (clone $assetQuery)->where('status', 'nonaktif')->count();
            $assetAkanDihapus = (clone $assetQuery)->where('status', 'akan-dihapus')->count();

            // Get role-specific extras if needed
            switch ($userRole) {
                case 'diskominfo':
                case 'auditor':
                    // Admin-level stats
                    $stats = [
                        'total_users' => $totalUsers,
                        'total_faqs' => $totalFaqs,
                        'total_roles' => $totalRoles,
                        // asset stats
                        'assets' => [
                            'grand_total' => $assetGrandTotal,
                            'aktif' => $assetActive,
                            'maintenance' => $assetMaintenance,
                            'nonaktif' => $assetNonaktif,
                            'akan_dihapus' => $assetAkanDihapus,
                        ],
                    ];
                    break;

                case 'opd':
                    // OPD sees scoped asset numbers and their profile status
                    $stats = [
                        'total_faqs' => \App\Models\FaqBantuan::count(),
                        'profile_status' => $user->status,
                        'assets' => [
                            'grand_total' => $assetGrandTotal,
                            'aktif' => $assetActive,
                            'maintenance' => $assetMaintenance,
                            'nonaktif' => $assetNonaktif,
                            'akan_dihapus' => $assetAkanDihapus,
                        ],
                    ];
                    break;

                case 'verificator':
                case 'verifikator':
                    $stats = [
                        'pending_verifications' => 0, // Placeholder for future implementation
                        'completed_verifications' => 0, // Placeholder
                        'assets' => [
                            'grand_total' => $assetGrandTotal,
                            'aktif' => $assetActive,
                            'maintenance' => $assetMaintenance,
                            'nonaktif' => $assetNonaktif,
                            'akan_dihapus' => $assetAkanDihapus,
                        ],
                    ];
                    break;

                default:
                    $stats = [
                        'profile_status' => $user->status,
                        'assets' => [
                            'grand_total' => $assetGrandTotal,
                            'aktif' => $assetActive,
                            'maintenance' => $assetMaintenance,
                            'nonaktif' => $assetNonaktif,
                            'akan_dihapus' => $assetAkanDihapus,
                        ],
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

        $roleName = strtolower($user->role->nama ?? '');

        switch ($roleName) {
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
            case 'verifikator':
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
