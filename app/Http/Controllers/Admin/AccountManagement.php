<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dinas;
use App\Models\UserLog;
use App\Events\ActionVerified;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ActionVerificationRequested;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class AccountManagement extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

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
                ->orderBy('roles.nama', $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Apply role-based filtering: Admin Dinas should only see users within their dinas
        $currentRole = Auth::user()->role->nama ?? '';
        if (strtolower($currentRole) === 'admin dinas' && Auth::user()->unitKerja) {
            $query->whereHas('unitKerja', function ($q) {
                $q->where('dinas_id', Auth::user()->unitKerja->dinas_id);
            });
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
        $roles = Role::all();
        $dinas = Dinas::all();
        return view('admin.account-management.create', compact('roles', 'dinas'));
    }

    public function show($id)
    {
        $user = User::with(['unitKerja.dinas', 'role'])->findOrFail($id);
        $current = Auth::user();
        $currentRole = $current->role->nama ?? '';

        // Admin Dinas can only view users in their unit kerja's dinas
        if (
            strtolower($currentRole) === 'admin dinas' &&
            $user->unitKerja && $current->unitKerja &&
            $user->unitKerja->dinas_id !== $current->unitKerja->dinas_id
        ) {
            abort(403, 'Anda tidak memiliki akses untuk melihat akun ini.');
        }

        // OPD and Verifikator should not access account-management show for other users
        if (in_array(strtolower($currentRole), ['opd', 'verifikator']) && $user->id !== $current->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat akun ini.');
        }

        return view('admin.account-management.show', compact('user'));
    }

    public function store(Request $request)
    {
        // return $request;
        // dd($request->all());
        try {
            // Basic validation
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|integer',
            ]);

            // Determine if selected role requires a unit kerja
            $selectedRole = Role::find($request->role);
            $unitKerjaId = null;
            if ($selectedRole) {
                $roleName = strtolower($selectedRole->nama);
                if (!in_array($roleName, ['diskominfo', 'auditor'])) {
                    // Roles that require unit kerja
                    $currentRole = Auth::user()->role->nama ?? '';

                    // Admin Dinas: validate unit_kerja_id from request (must be within their dinas)
                    if (strtolower($currentRole) === 'admin dinas') {
                        $request->validate([
                            'unit_kerja_id' => 'required|exists:unit_kerja,id',
                        ]);

                        // Verify unit kerja belongs to admin's dinas
                        $unitKerja = \App\Models\UnitKerja::find($request->unit_kerja_id);
                        if (!$unitKerja || $unitKerja->dinas_id !== Auth::user()->unitKerja->dinas_id) {
                            return back()->withInput()->withErrors(['unit_kerja_id' => 'Admin Dinas hanya dapat membuat akun untuk unit kerja dalam dinasnya sendiri.']);
                        }
                        $unitKerjaId = $request->unit_kerja_id;
                    }
                    // Diskominfo: validate unit_kerja_id from request
                    else {
                        $request->validate([
                            'unit_kerja_id' => 'required|exists:unit_kerja,id',
                        ]);
                        $unitKerjaId = $request->unit_kerja_id;
                    }
                }
            }            // Authorization: only Diskominfo and Admin Dinas can create accounts
            $currentRole = Auth::user()->role->nama ?? '';
            if (!in_array(strtolower($currentRole), ['diskominfo', 'admin dinas'])) {
                abort(403, 'Anda tidak memiliki izin untuk membuat akun.');
            }

            $newUser = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => $request->role,
                'unit_kerja_id' => $unitKerjaId,
                'status' => 'Active',
                'status_verifikasi' => 'disetujui',
                'aksi_type' => 'tambah',
                // 'created_by' => Auth::id(), // TODO: Field removed from migration
                // 'updated_by' => Auth::id(), // TODO: Field removed from migration
            ]);

            // Kirim notifikasi ke admin untuk verifikasi
            // Pass the created user so we can create a UserLog and notify admins
            $this->sendVerificationNotification('tambah', $newUser);

            return redirect()->route('admin.account-management.index')->with('success', 'Pembuatan akun baru berhasil.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi. ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'sometimes|required|in:1,2,3,4,5,6',
            'status' => 'required|in:Active,Inactive,Suspended',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'alamat' => 'nullable|string',
        ]);

        // Authorization: Admin Dinas can only update users within their unit kerja's dinas
        $currentRole = Auth::user()->role->nama ?? '';
        if (strtolower($currentRole) === 'admin dinas' && $user->unitKerja && $user->unitKerja->dinas_id !== Auth::user()->unitKerja->dinas_id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah akun ini.');
        }

        $user->name = $request->name ?? $user->name;
        $user->email = $request->email ?? $user->email;
        $user->role_id = $request->role_id ?? $user->role_id;
        $user->status = $request->status ?? $user->status;
        $user->alamat = $request->alamat ?? $user->alamat;
        $user->unit_kerja_id = $request->unit_kerja_id ?? $user->unit_kerja_id;
        // $user->updated_by = Auth::id(); // TODO: Field removed from migration

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $user->password = bcrypt($request->password);
        }

        // Unit kerja is already set above, no need for separate dinas_id since it's derived from unit_kerja relationship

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

            // Authorization: Admin Dinas can only delete users within their dinas
            $currentRole = Auth::user()->role->nama ?? '';
            if (
                strtolower($currentRole) === 'admin dinas' &&
                $user->unitKerja && Auth::user()->unitKerja &&
                $user->unitKerja->dinas_id !== Auth::user()->unitKerja->dinas_id
            ) {
                return redirect()->route('admin.account-management.index')
                    ->with('error', 'Anda tidak memiliki izin untuk menghapus akun ini.');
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

    /**
     * Approve (Setujui) permintaan akun
     */
    public function approve($id)
    {
        try {
            $user = User::findOrFail($id);

            $user->status_verifikasi = 'disetujui';
            $user->verifikator_id = Auth::id();
            $user->tanggal_verifikasi = now();

            // Ubah status sesuai dengan jenis aksi
            if ($user->aksi_type === 'tambah' || $user->aksi_type === 'ubah') {
                $user->status = 'Active';
            } elseif ($user->aksi_type === 'hapus') {
                // Jika aksi hapus disetujui, hapus user
                $user->delete();
                return redirect()->route('admin.account-management.index')
                    ->with('success', 'Permintaan penghapusan akun telah disetujui dan akun berhasil dihapus.');
            }

            $user->save();

            // Kirim notifikasi ke pemohon
            event(new ActionVerified($user, 'disetujui'));

            return redirect()->back()
                ->with('success', 'Permintaan akun berhasil disetujui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui permintaan. Silakan coba lagi.');
        }
    }

    /**
     * Reject (Tolak) permintaan akun
     */
    public function reject(Request $request, $id)
    {
        try {
            $request->validate([
                'catatan_verifikasi' => 'required|string|max:1000',
            ]);

            $user = User::findOrFail($id);

            $user->status_verifikasi = 'ditolak';
            $user->verifikator_id = Auth::id();
            $user->tanggal_verifikasi = now();
            $user->catatan_verifikasi = $request->catatan_verifikasi;
            $user->save();

            // Kirim notifikasi ke pemohon
            event(new ActionVerified($user, 'ditolak'));

            return redirect()->back()
                ->with('success', 'Permintaan akun telah ditolak.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak permintaan. Silakan coba lagi.');
        }
    }

    /**
     * Request reset akses (reset password/permissions)
     */
    public function requestResetAkses(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $user->status_verifikasi = 'menunggu_verifikasi';
            $user->aksi_type = 'reset_akses';
            $user->save();

            // Kirim notifikasi ke admin
            $this->sendVerificationNotification('reset_akses', $user);

            return redirect()->back()
                ->with('success', 'Permintaan reset akses berhasil dikirim. Menunggu verifikasi dari Admin.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengirim permintaan reset akses.');
        }
    }

    /**
     * Kirim notifikasi verifikasi ke Admin Kota/Diskominfo
     */
    private function sendVerificationNotification($aksiType, $user = null)
    {
        // Cari user dengan role Admin Kota/Diskominfo
        $admins = User::whereHas('role', function ($query) {
            $query->where('name', 'diskominfo');
        })->get();

        if ($admins->count() > 0) {
            // Buat UserLog yang merepresentasikan aksi yang perlu diverifikasi
            $initiator = Auth::user();
            $target = $user ?? Auth::user();

            $log = UserLog::create([
                'user_id' => $initiator?->id,
                'action_type' => $aksiType,
                'target_type' => User::class,
                'target_id' => $target?->id,
                'description' => 'Permintaan ' . $aksiType . ' untuk user: ' . ($target?->name ?? 'N/A'),
                'requires_verification' => false,
                'status' => 'approved',
            ]);

            Notification::send($admins, new ActionVerificationRequested($log));
        }
    }

    /**
     * Export users to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'users_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new UsersExport($request), $fileName);
    }
}
