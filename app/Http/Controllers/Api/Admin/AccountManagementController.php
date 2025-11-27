<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AccountManagementController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/account-management",
     *      operationId="getUsers",
     *      tags={"Account Management"},
     *      summary="Get all users",
     *      description="Get paginated list of all users with their roles and search functionality",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="per_page",
     *          description="Number of users per page",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=10)
     *      ),
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by name, email, or username",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="john")
     *      ),
     *      @OA\Parameter(
     *          name="role_id",
     *          description="Filter by role ID (1=diskominfo, 2=opd, 3=verificator, 4=auditor)",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Parameter(
     *          name="status",
     *          description="Filter by status",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", enum={"Active", "Inactive", "Suspended"}, example="Active")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Users retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Users retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="users",
     *                      type="object",
     *                      @OA\Property(property="current_page", type="integer", example=1),
     *                      @OA\Property(property="per_page", type="integer", example=10),
     *                      @OA\Property(property="total", type="integer", example=4, description="Based on UserSeeder: 4 users total"),
     *                      @OA\Property(
     *                          property="data",
     *                          type="array",
     *                          @OA\Items(
     *                              @OA\Property(property="id", type="integer", example=1),
     *                              @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                              @OA\Property(property="email", type="string", example="diskominfo@example.com"),
     *                              @OA\Property(property="username", type="string", example="diskominfo"),
     *                              @OA\Property(property="status", type="string", example="Active"),
     *                              @OA\Property(property="role_id", type="integer", example=1),
     *                              @OA\Property(
     *                                  property="role",
     *                                  type="object",
     *                                  @OA\Property(property="id", type="integer", example=1),
     *                                  @OA\Property(property="name", type="string", example="diskominfo")
     *                              )
     *                          )
     *                      )
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized"
     *      )
     * )
     *
     * Display a listing of users
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            // Eager load role and dinas so we can include dinas in the response when present
            $query = User::with(['role', 'dinas']);

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            }

            // Filter by role
            if ($request->filled('role_id')) {
                $query->where('role_id', $request->get('role_id'));
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }

            // Role-based access: allow diskoninfo and auditor to view all; admin dinas only their dinas
            $current = Auth::user();
            $currentRole = $current->role->nama ?? '';
            if (strtolower($currentRole) === 'admin dinas' && $current->dinas_id) {
                // $query->where('dinas_id', $current->dinas_id); // TODO: Field removed from migration
            } elseif (!in_array(strtolower($currentRole), ['diskominfo', 'admin dinas', 'auditor'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki akses untuk melihat daftar akun.'
                ], 403);
            }

            $users = $query->paginate($perPage);

            // Transform paginated collection to include `dinas` only when dinas_id is set
            $users->getCollection()->transform(function ($user) {
                $item = $user->toArray();
                if (empty($user->dinas_id)) {
                    // remove dinas key when user has no dinas
                    unset($item['dinas']);
                }
                return $item;
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Users retrieved successfully',
                'data' => [
                    'users' => $users,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/account-management/{id}",
     *      operationId="getUserDetail",
     *      tags={"Account Management"},
     *      summary="Get specific user details",
     *      description="Returns detailed information for a specific user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="User ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="User retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="User retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Diskominfo User"),
     *                  @OA\Property(property="email", type="string", example="diskominfo@example.com"),
     *                  @OA\Property(property="username", type="string", example="diskominfo"),
     *                  @OA\Property(property="status", type="string", example="Active"),
     *                  @OA\Property(property="role_id", type="integer", example=1),
     *                  @OA\Property(
     *                      property="role",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="diskominfo")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="User not found"
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized"
     *      )
     * )
     *
     * Display the specified user
     */
    public function show($id)
    {
        try {
            // Load role and dinas relations so we can include dinas when available
            $user = User::with(['role', 'dinas'])->findOrFail($id);

            $current = Auth::user();
            $currentRole = $current->role->nama ?? '';

            // Admin Dinas can only view users in their dinas
            if (strtolower($currentRole) === 'admin dinas' && $current->dinas_id && $user->dinas_id !== $current->dinas_id) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }

            // OPD and verifikator cannot view other users
            if (in_array(strtolower($currentRole), ['opd', 'verifikator']) && $user->id !== $current->id) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }

            $data = $user->toArray();
            if (empty($user->dinas_id)) {
                unset($data['dinas']);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User retrieved successfully',
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/account-management",
     *      operationId="createUser",
     *      tags={"Account Management"},
     *      summary="Create new user",
     *      description="Create a new user account",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"name","username","email","password","role_id"},
     *              @OA\Property(property="name", type="string", example="New User", description="User full name"),
     *              @OA\Property(property="username", type="string", example="newuser", description="Unique username"),
     *              @OA\Property(property="email", type="string", format="email", example="newuser@example.com", description="Unique email address"),
     *              @OA\Property(property="password", type="string", format="password", example="password", description="Password (default 'password' for seeder users)"),
     *              @OA\Property(property="role_id", type="integer", example=1, description="Role ID: 1=diskominfo, 2=opd, 3=verificator, 4=auditor")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Account created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Account created successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=5),
     *                  @OA\Property(property="name", type="string", example="New User"),
     *                  @OA\Property(property="email", type="string", example="newuser@example.com"),
     *                  @OA\Property(property="username", type="string", example="newuser"),
     *                  @OA\Property(property="status", type="string", example="Active"),
     *                  @OA\Property(property="role_id", type="integer", example=1),
     *                  @OA\Property(
     *                      property="role",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="diskominfo")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed"
     *      )
     * )
     *
     * Store a newly created user
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'role_id' => 'required|in:1,2,3,4',
                'profile' => 'nullable|string',
                'alamat' => 'nullable|string',
            ]);

            // Only Diskominfo and Admin Dinas can create accounts via API
            $current = Auth::user();
            $currentRole = $current->role->nama ?? '';
            if (!in_array(strtolower($currentRole), ['diskominfo', 'admin dinas'])) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }

            // If role requires dinas, validate and enforce admin dinas scope
            $selectedRole = Role::find($request->role_id);
            $dinasId = null;
            if ($selectedRole) {
                $roleName = strtolower($selectedRole->name);
                if (!in_array($roleName, ['diskominfo', 'auditor'])) {
                    $request->validate([
                        // 'dinas_id' => 'required|exists:dinas,id' // TODO: Field removed from migration
                    ]);
                    $dinasId = $request->dinas_id;
                }
            }

            if (strtolower($currentRole) === 'admin dinas') {
                // Admin dinas can only create users for their own dinas
                if ($dinasId && $dinasId != $current->dinas_id) {
                    return response()->json(['status' => 'error', 'message' => 'Admin Dinas hanya dapat membuat akun untuk dinasnya sendiri.'], 422);
                }
                $dinasId = $current->dinas_id;
            }

            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => $request->role_id,
                'dinas_id' => $dinasId,
                'status' => 'Active',
                'profile' => $request->profile,
                'alamat' => $request->alamat,
            ]);

            // Load the role relationship
            $user->load('role');

            return response()->json([
                'status' => 'success',
                'message' => 'Account created successfully',
                'data' => $user
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while creating the account',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/account-management/{id}",
     *      operationId="updateUser",
     *      tags={"Account Management"},
     *      summary="Update existing user",
     *      description="Update a user's information including role and status",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="User ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="name", type="string", example="Updated User Name"),
     *              @OA\Property(property="email", type="string", format="email", example="updated@example.com"),
     *              @OA\Property(property="password", type="string", format="password", example="newpassword"),
     *              @OA\Property(property="password_confirmation", type="string", format="password", example="newpassword"),
     *              @OA\Property(property="role_id", type="integer", example=2, description="Role ID: 1=diskominfo, 2=opd, 3=verificator, 4=auditor"),
     *              @OA\Property(property="status", type="string", example="Active", description="User status: Active, Inactive, or Suspended")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Account updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Account updated successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Updated User Name"),
     *                  @OA\Property(property="email", type="string", example="updated@example.com"),
     *                  @OA\Property(property="username", type="string", example="diskominfo"),
     *                  @OA\Property(property="status", type="string", example="Active"),
     *                  @OA\Property(property="role_id", type="integer", example=2),
     *                  @OA\Property(
     *                      property="role",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=2),
     *                      @OA\Property(property="name", type="string", example="opd")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="User not found"
     *      )
     * )
     *
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $current = Auth::user();
            $currentRole = $current->role->nama ?? '';
            if (strtolower($currentRole) === 'admin dinas' && $current->dinas_id && $user->dinas_id !== $current->dinas_id) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }

            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
                'role_id' => 'sometimes|required|in:1,2,3,4',
                'status' => 'required|in:Active,Inactive,Suspended',
                'profile' => 'nullable|string',
                'alamat' => 'nullable|string',
            ]);

            $user->name = $request->name ?? $user->name;
            $user->email = $request->email ?? $user->email;
            $user->role_id = $request->role_id ?? $user->role_id;
            $user->status = $request->status ?? $user->status;
            
            if ($request->has('profile')) {
                $user->profile = $request->profile;
            }
            
            if ($request->has('alamat')) {
                $user->alamat = $request->alamat;
            }

            if ($request->filled('password')) {
                $request->validate([
                    'password' => 'required|string|min:8|confirmed',
                ]);
                $user->password = bcrypt($request->password);
            }

            $user->save();
            $user->load('role');

            return response()->json([
                'status' => 'success',
                'message' => 'Account updated successfully',
                'data' => $user
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found or update failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/account-management/{id}",
     *      operationId="deleteUser",
     *      tags={"Account Management"},
     *      summary="Delete user",
     *      description="Delete an existing user account (cannot delete own account)",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="User ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=5)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Account deleted successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Account 'New User' has been deleted successfully")
     *          )
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Cannot delete own account",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="error"),
     *              @OA\Property(property="message", type="string", example="You cannot delete your own account")
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="User not found"
     *      )
     * )
     *
     * Remove the specified user
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent users from deleting their own account
            if ($user->id === Auth::id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You cannot delete your own account'
                ], 403);
            }

            $current = Auth::user();
            $currentRole = $current->role->nama ?? '';
            if (strtolower($currentRole) === 'admin dinas' && $current->dinas_id && $user->dinas_id !== $current->dinas_id) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }

            $userName = $user->name;
            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Account '{$userName}' has been deleted successfully"
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found or deletion failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/account-management/roles",
     *      operationId="getAccountRoles",
     *      tags={"Account Management"},
     *      summary="Get all roles for account management",
     *      description="Get list of all available roles that can be assigned to users",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Roles retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Roles retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="diskominfo"),
     *                      @OA\Property(property="description", type="string", example="Administrator role", nullable=true)
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized"
     *      )
     * )
     *
     * Get all roles
     */
    public function getRoles()
    {
        try {
            $roles = Role::all();

            return response()->json([
                'status' => 'success',
                'message' => 'Roles retrieved successfully',
                'data' => $roles
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/account-management/penanggung-jawab",
     *      operationId="getPenanggungJawabList",
     *      tags={"Account Management"},
     *      summary="Get list of eligible users for penanggung jawab (person in charge)",
     *      description="Get list of users that can be assigned as penanggung jawab, excluding verificator and diskominfo roles",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Users retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Penanggung jawab list retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=2),
     *                      @OA\Property(property="name", type="string", example="OPD User"),
     *                      @OA\Property(property="email", type="string", example="opd@example.com"),
     *                      @OA\Property(property="role_id", type="integer", example=2),
     *                      @OA\Property(
     *                          property="role",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=2),
     *                          @OA\Property(property="name", type="string", example="opd")
     *                      )
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized"
     *      )
     * )
     *
     * Get list of users eligible for penanggung jawab (excluding verificator and diskominfo roles)
     */
    public function getPenanggungJawab()
    {
        try {
            // Get IDs of verificator and diskominfo roles
            $verificatorRole = Role::where('name', 'verificator')->first();
            $diskomInfoRole = Role::where('name', 'diskominfo')->first();

            $excludeRoleIds = [];
            if ($verificatorRole) {
                $excludeRoleIds[] = $verificatorRole->id;
            }
            if ($diskomInfoRole) {
                $excludeRoleIds[] = $diskomInfoRole->id;
            }

            // Get active users excluding verificator and diskominfo roles
            $users = User::with('role')
                ->whereNotIn('role_id', $excludeRoleIds)
                ->where('status', 'Active')
                ->select('id', 'name', 'email', 'role_id')
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Penanggung jawab list retrieved successfully',
                'data' => $users
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve penanggung jawab list',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
