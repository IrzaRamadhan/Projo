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
        $userRole = $user->role->nama ?? null;

        // Build query based on user role
        $assetQuery = Asset::query();
        
        // Auditor dan Diskominfo bisa lihat semua aset
        // OPD dan Verifikator hanya bisa lihat aset dari unit kerja mereka
        if (in_array($userRole, ['opd', 'verifikator']) && $user->unit_kerja_id) {
            $assetQuery->where('unit_kerja_id', $user->unit_kerja_id);
        }

        // Define what counts as "aktif" (active) based on the enum in migration
        // assets.status in ['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak']
        // The requirement is "Aset Aktif" -> we interpret as status = 'aktif'
        // 1. Total Aset Aktif
        // assets.status = 'aktif'
        $totalAktif = (clone $assetQuery)->where('status', 'aktif')->count();
        $totalAktifTi = (clone $assetQuery)->where('status', 'aktif')->where('kategori', 'ti')->count();
        $totalAktifNonTi = (clone $assetQuery)->where('status', 'aktif')->where('kategori', 'non-ti')->count();

        // 2. Due Maintenance (Next 30 Days)
        // Using 'tanggal_pemeliharaan'
        $next30Days = now()->addDays(30);
        $dueMaintenanceQuery = (clone $assetQuery)
            ->where('status', 'aktif')
            ->whereNotNull('tanggal_pemeliharaan')
            ->whereDate('tanggal_pemeliharaan', '<=', $next30Days)
            ->whereDate('tanggal_pemeliharaan', '>=', now());
            
        $dueMaintenance = $dueMaintenanceQuery->count();
        $dueMaintenanceTi = (clone $dueMaintenanceQuery)->where('kategori', 'ti')->count();
        $dueMaintenanceNonTi = (clone $dueMaintenanceQuery)->where('kategori', 'non-ti')->count();

        // 3. Residual Risk
        // Count total risks identified
        $riskQuery = \App\Models\RisikoPenilaian::query();
        $residualRisk = $riskQuery->count();
        // Breakdown by asset category (requires join with assets)
        $residualRiskTi = $riskQuery->whereHas('asset', function($q) {
            $q->where('kategori', 'ti');
        })->count();
        $residualRiskNonTi = $riskQuery->whereHas('asset', function($q) {
            $q->where('kategori', 'non-ti');
        })->count();

        // 4. End-of-Life / Non Aktif
        // assets.status in ['non_aktif', 'dihapus']
        $eolQuery = (clone $assetQuery)->whereIn('status', ['non_aktif', 'dihapus']);
        $eolTotal = $eolQuery->count();
        $eolTi = (clone $eolQuery)->where('kategori', 'ti')->count();
        $eolNonTi = (clone $eolQuery)->where('kategori', 'non-ti')->count();

        // 5. Lists
        // Top 10 Due Maintenance
        $topDueMaintenance = (clone $dueMaintenanceQuery)
            ->orderBy('tanggal_pemeliharaan', 'asc')
            ->limit(10)
            ->with(['unitKerja', 'assetBarang.lokasi']) 
            ->get();

        // Top 10 Risk Priority (Highest Risk Score)
        // We need to join with level tables to calculate score or use the accessor if loading all (inefficient for sorting)
        // Better to join and sort.
        $topRisks = \App\Models\RisikoPenilaian::with(['asset.unitKerja', 'levelKemungkinan', 'levelDampak'])
            ->join('level_kemungkinan_risiko', 'risiko_penilaian.level_kemungkinan_id', '=', 'level_kemungkinan_risiko.id')
            ->join('level_dampak_risiko', 'risiko_penilaian.level_dampak_id', '=', 'level_dampak_risiko.id')
            ->select('risiko_penilaian.*', \DB::raw('level_kemungkinan_risiko.nilai * level_dampak_risiko.nilai as risk_score'))
            ->orderByDesc('risk_score')
            ->limit(10)
            ->get();

        // 6. Map Data
        $mapAssets = \DB::table('assets')
            ->join('asset_barang', 'assets.id', '=', 'asset_barang.asset_id')
            ->join('lokasi', 'asset_barang.lokasi_id', '=', 'lokasi.id')
            ->whereNotNull('lokasi.latitude')
            ->whereNotNull('lokasi.longitude')
            ->select('assets.id', 'assets.nama_asset', 'assets.status', 'lokasi.latitude as lat', 'lokasi.longitude as long')
            ->limit(100)
            ->get();

        // 7. Charts Data
        
        // Maintenance Trend (Last 6 Months)
        // Group MaintenanceBarang by month
        $maintenanceTrend = \App\Models\MaintenanceBarang::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();
            
        // Fill missing months with 0
        $months = [];
        $trendData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthNum = $date->month;
            $months[] = $date->format('M');
            $trendData[] = $maintenanceTrend[$monthNum] ?? 0;
        }

        // Risk Heatmap Data
        // Group by Likelihood (y) and Impact (x)
        // We need to map this to the heatmap format: [{x: 'Impact 1', y: count}, ...] for each Likelihood series
        $riskHeatmapRaw = \App\Models\RisikoPenilaian::select('level_kemungkinan_id', 'level_dampak_id', \DB::raw('count(*) as total'))
            ->groupBy('level_kemungkinan_id', 'level_dampak_id')
            ->get();

        // Initialize 5x5 matrix (assuming 5 levels)
        $heatmapData = [];
        for ($l = 5; $l >= 1; $l--) { // Likelihood 5 down to 1
            $data = [];
            for ($d = 1; $d <= 5; $d++) { // Impact 1 to 5
                // Find count
                $item = $riskHeatmapRaw->where('level_kemungkinan_id', $l)->where('level_dampak_id', $d)->first();
                $count = $item ? $item->total : 0;
                $data[] = ['x' => "Impact $d", 'y' => $count];
            }
            $heatmapData[] = ['name' => "Likelihood $l", 'data' => $data];
        }

        // Get unread notifications count
        $unreadNotifications = $user->unreadNotifications()->count();

        return view('dashboard.index', [
            'user' => $user,
            'totalAktif' => $totalAktif,
            'totalAktifTi' => $totalAktifTi,
            'totalAktifNonTi' => $totalAktifNonTi,
            'dueMaintenance' => $dueMaintenance,
            'dueMaintenanceTi' => $dueMaintenanceTi,
            'dueMaintenanceNonTi' => $dueMaintenanceNonTi,
            'residualRisk' => $residualRisk,
            'residualRiskTi' => $residualRiskTi,
            'residualRiskNonTi' => $residualRiskNonTi,
            'eolTotal' => $eolTotal,
            'eolTi' => $eolTi,
            'eolNonTi' => $eolNonTi,
            'topDueMaintenance' => $topDueMaintenance,
            'topRisks' => $topRisks,
            'mapAssets' => $mapAssets,
            'unreadNotifications' => $unreadNotifications,
            'trendMonths' => $months,
            'trendData' => $trendData,
            'heatmapData' => $heatmapData,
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
            'unit_kerja_id' => ['nullable', 'exists:unit_kerja,id'],
            'profile' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
        ]);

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
