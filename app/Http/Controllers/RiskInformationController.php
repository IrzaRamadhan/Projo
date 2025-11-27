<?php

namespace App\Http\Controllers;

use App\Models\PeraturanRisiko;
use App\Models\RisikoPemangkuKebijakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiskInformationController extends Controller
{
    /**
     * Display informasi umum risiko (read-only untuk semua, edit untuk Diskominfo)
     */
    public function index()
    {
        $peraturan = PeraturanRisiko::orderBy('created_at', 'desc')->get();
        $stakeholders = RisikoPemangkuKebijakan::where('is_active', true)->orderBy('peran')->orderBy('nama')->get();
        
        $canManage = Auth::user()->hasRole('diskominfo');
        
        return view('risk_information.index', compact('peraturan', 'stakeholders', 'canManage'));
    }

    /**
     * Show form untuk create peraturan
     */
    public function createPeraturan()
    {
        return view('risk_information.peraturan.create');
    }

    /**
     * Store peraturan baru
     */
    public function storePeraturan(Request $request)
    {
        $validated = $request->validate([
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);
        
        $validated['created_by'] = Auth::id();
        
        PeraturanRisiko::create($validated);
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Peraturan risiko berhasil ditambahkan');
    }

    /**
     * Show form edit peraturan
     */
    public function editPeraturan(PeraturanRisiko $peraturan)
    {
        return view('risk_information.peraturan.edit', compact('peraturan'));
    }

    /**
     * Update peraturan
     */
    public function updatePeraturan(Request $request, PeraturanRisiko $peraturan)
    {
        $validated = $request->validate([
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);
        
        $peraturan->update($validated);
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Peraturan risiko berhasil diupdate');
    }

    /**
     * Delete peraturan
     */
    public function destroyPeraturan(PeraturanRisiko $peraturan)
    {
        $peraturan->delete();
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Peraturan risiko berhasil dihapus');
    }

    /**
     * Show form create stakeholder
     */
    public function createStakeholder()
    {
        $peranOptions = ['Pemilik Risiko', 'Pengelola Risiko', 'Tim Manajemen Risiko', 'Auditor Internal'];
        
        return view('risk_information.stakeholder.create', compact('peranOptions'));
    }

    /**
     * Store stakeholder baru
     */
    public function storeStakeholder(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'unit_organisasi' => 'nullable|string|max:255',
            'peran' => 'required|in:pemilik_risiko,koordinator,pelaksana,pengawas,konsultan',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'tanggung_jawab' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        $validated['created_by'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');
        
        RisikoPemangkuKebijakan::create($validated);
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Stakeholder berhasil ditambahkan');
    }

    /**
     * Show form edit stakeholder
     */
    public function editStakeholder(RisikoPemangkuKebijakan $stakeholder)
    {
        $peranOptions = ['Pemilik Risiko', 'Pengelola Risiko', 'Tim Manajemen Risiko', 'Auditor Internal'];
        
        return view('risk_information.stakeholder.edit', compact('stakeholder', 'peranOptions'));
    }

    /**
     * Update stakeholder
     */
    public function updateStakeholder(Request $request, RisikoPemangkuKebijakan $stakeholder)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'unit_organisasi' => 'nullable|string|max:255',
            'peran' => 'required|in:pemilik_risiko,koordinator,pelaksana,pengawas,konsultan',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'tanggung_jawab' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        $validated['updated_by'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');
        
        $stakeholder->update($validated);
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Stakeholder berhasil diupdate');
    }

    /**
     * Delete stakeholder
     */
    public function destroyStakeholder(RisikoPemangkuKebijakan $stakeholder)
    {
        $stakeholder->delete();
        
        return redirect()->route('risk-information.index')
            ->with('success', 'Stakeholder berhasil dihapus');
    }
}
