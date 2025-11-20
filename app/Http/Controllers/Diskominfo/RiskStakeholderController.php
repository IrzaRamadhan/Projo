<?php

namespace App\Http\Controllers\Diskominfo;

use App\Http\Controllers\Controller;
use App\Models\RiskStakeholder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiskStakeholderController extends Controller
{
    /**
     * Display a listing of stakeholders
     */
    public function index()
    {
        $stakeholders = RiskStakeholder::orderBy('peran')->orderBy('nama')->paginate(15);
        $peranOptions = RiskStakeholder::getPeranOptions();
        
        return view('diskominfo.risk_stakeholder.index', compact('stakeholders', 'peranOptions'));
    }

    /**
     * Show the form for creating a new stakeholder
     */
    public function create()
    {
        $peranOptions = RiskStakeholder::getPeranOptions();
        
        return view('diskominfo.risk_stakeholder.create', compact('peranOptions'));
    }

    /**
     * Store a newly created stakeholder
     */
    public function store(Request $request)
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
        
        RiskStakeholder::create($validated);
        
        return redirect()->route('diskominfo.risk-stakeholder.index')
            ->with('success', 'Stakeholder berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified stakeholder
     */
    public function edit(RiskStakeholder $stakeholder)
    {
        $peranOptions = RiskStakeholder::getPeranOptions();
        
        return view('diskominfo.risk_stakeholder.edit', compact('stakeholder', 'peranOptions'));
    }

    /**
     * Update the specified stakeholder
     */
    public function update(Request $request, RiskStakeholder $stakeholder)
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
        
        return redirect()->route('diskominfo.risk-stakeholder.index')
            ->with('success', 'Stakeholder berhasil diupdate');
    }

    /**
     * Remove the specified stakeholder
     */
    public function destroy(RiskStakeholder $stakeholder)
    {
        $stakeholder->delete();
        
        return redirect()->route('diskominfo.risk-stakeholder.index')
            ->with('success', 'Stakeholder berhasil dihapus');
    }
}
