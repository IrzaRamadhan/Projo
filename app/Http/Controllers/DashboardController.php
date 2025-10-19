<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        // Define what counts as "aktif" (active) based on the enum in migration
        // assets.status in ['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak']
        // The requirement is "Aset Aktif" -> we interpret as status = 'aktif'
        $totalAktif = Asset::where('status', 'aktif')->count();

        // Count per kategori (the enum is ['ti','non-ti']) for active assets
        $perKategori = Asset::selectRaw('kategori, COUNT(*) as total')
            ->where('status', 'aktif')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('dashboard.index', [
            'user' => $user,
            'totalAktif' => $totalAktif,
            'perKategori' => $perKategori,
        ]);
    }
}
