<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dinas;

class AccountManagement extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role_id', $request->get('role'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'name',
            'email',
            'created_at'
        ];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } elseif ($sortField === 'role') {
            // Special handling for role sorting (join with roles table)
            $query->join('roles', 'users.role_id', '=', 'roles.id')
                  ->select('users.*')
                  ->orderBy('roles.name', $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $data = $query->paginate(10);
    $roles = Role::all();
    $dinas = Dinas::all();
        
        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.account-management.partials.table', compact('data'));
        }
        
        return view('admin.account-management.index', compact('data', 'roles', 'dinas'));
    }

    public function create()
    {
        return view('admin.account-management.create');
    }
    
    public function show($id)
    {
        $user = User::findOrFail($id);
        // return $user->role;
        return view('admin.account-management.show', compact('user'));
    }

    public function store(Request $request)
    {
        // return $request;
        try {
            // Basic validation
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|integer',
            ]);

            // Determine if selected role requires a dinas
            $selectedRole = Role::find($request->role);
            $dinasId = null;
            if ($selectedRole) {
                $roleName = strtolower($selectedRole->name);
                if (!in_array($roleName, ['diskominfo', 'auditor'])) {
                    // require dinas_id for non-diskominfo and non-auditor roles
                    $request->validate([
                        'dinas_id' => 'required|exists:dinas,id',
                    ]);
                    $dinasId = $request->dinas_id;
                }
            }

            User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => $request->role,
                'dinas_id' => $dinasId,
                'status' => 'Active',
            ]);

            return redirect()->back()->with('success', 'Account created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while creating the account. Please try again.']);
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'sometimes|required|in:1,2,3,4',
            'status' => 'required|in:Active,Inactive,Suspended',
        ]);

        $user->name = $request->name ?? $user->name;
        $user->email = $request->email ?? $user->email;
        $user->role_id = $request->role_id ?? $user->role_id;
        $user->status = $request->status ?? $user->status;

        if($request->filled('password')){
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('admin.account-management.index')->with('success', 'Account updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent users from deleting their own account
            if ($user->id === Auth::id()) {
                return redirect()->route('admin.account-management.index')
                    ->with('error', 'You cannot delete your own account.');
            }
            
            $userName = $user->name;
            $user->delete();

            return redirect()->route('admin.account-management.index')
                ->with('success', "Account '{$userName}' has been deleted successfully.");
                
        } catch (\Exception $e) {
            return redirect()->route('admin.account-management.index')
                ->with('error', 'An error occurred while deleting the account. Please try again.');
        }
    }

    /**
     * Bulk delete selected users
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:users,id',
        ]);

        // prevent deleting yourself in bulk
        $ids = collect($validated['ids'])->filter(fn($id) => (int)$id !== (int)Auth::id())->values();
        if ($ids->isEmpty()) {
            return redirect()->route('admin.account-management.index')
                ->with('error', 'Tidak ada akun yang bisa dihapus.');
        }

        $count = User::whereIn('id', $ids)->count();
        User::whereIn('id', $ids)->delete();

        return redirect()->route('admin.account-management.index')
            ->with('success', $count . ' akun berhasil dihapus.');
    }
}
