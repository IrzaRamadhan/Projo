<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Asset;

class DashboardController extends Controller
{
    public function spa(Request $request)
    {
        $user = Auth::user();        
        if (view()->exists($request->path())) {
            return view($request->path(), compact('user'));
        } else {
            abort(404);
        }
    }

    public function index()
    {
        $user = Auth::user();
        $userRole = $user->role->name ?? null;

        // Build query based on user role
        $assetQuery = Asset::query();
        
        // Auditor dan Diskominfo bisa lihat semua aset
        // OPD dan Verifikator hanya bisa lihat aset dari dinas mereka
        if (in_array($userRole, ['opd', 'verifikator']) && $user->dinas_id) {
            $assetQuery->where('dinas_id', $user->dinas_id);
        }

        // Define what counts as "aktif" (active) based on the enum in migration
        // assets.status in ['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak']
        // The requirement is "Aset Aktif" -> we interpret as status = 'aktif'
        $totalAktif = (clone $assetQuery)->where('status', 'aktif')->count();

        // Count per kategori (the enum is ['ti','non-ti']) for active assets
        $perKategori = (clone $assetQuery)
            ->selectRaw('kategori, COUNT(*) as total')
            ->where('status', 'aktif')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        // Get unread notifications count
        $unreadNotifications = $user->unreadNotifications()->count();

        return view('dashboard.index', [
            'user' => $user,
            'totalAktif' => $totalAktif,
            'perKategori' => $perKategori,
            'unreadNotifications' => $unreadNotifications,
        ]);
    }

    public function profileUser()
    {
        $user = Auth::user();
        return view('dashboard.profile-user', compact('user'));
    }

    public function changePassword()
    {
        $user = Auth::user();
        return view('dashboard.change-password', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'dinas_id' => ['nullable', 'exists:dinas,id'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'profile' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        // Update user
        $user->update($validated);

        return redirect()->route('profile.user')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Current password is required',
            'current_password.current_password' => 'The current password is incorrect',
            'password.required' => 'New password is required',
            'password.min' => 'New password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        // Update password
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully!'
            ]);
        }

        return redirect()->route('profile.user')->with('success', 'Password updated successfully!');
    }
}
