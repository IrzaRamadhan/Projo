<?php

namespace App\Http\Controllers\Diskominfo;

use App\Http\Controllers\Controller;
use App\Models\PeraturanRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiskPeraturanController extends Controller
{
    /**
     * Display a listing of peraturan
     */
    public function index()
    {
        $peraturan = PeraturanRisiko::orderBy('created_at', 'desc')->paginate(10);
        
        return view('diskominfo.risk_peraturan.index', compact('peraturan'));
    }

    /**
     * Show the form for creating a new peraturan
     */
    public function create()
    {
        return view('diskominfo.risk_peraturan.create');
    }

    /**
     * Store a newly created peraturan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);
        
        // created_by field removed from migration
        
        PeraturanRisiko::create($validated);
        
        return redirect()->route('diskominfo.risk-peraturan.index')
            ->with('success', 'Peraturan risiko berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified peraturan
     */
    public function edit(PeraturanRisiko $peraturan)
    {
        return view('diskominfo.risk_peraturan.edit', compact('peraturan'));
    }

    /**
     * Update the specified peraturan
     */
    public function update(Request $request, PeraturanRisiko $peraturan)
    {
        $validated = $request->validate([
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);
        
        $peraturan->update($validated);
        
        return redirect()->route('diskominfo.risk-peraturan.index')
            ->with('success', 'Peraturan risiko berhasil diupdate');
    }

    /**
     * Remove the specified peraturan
     */
    public function destroy(PeraturanRisiko $peraturan)
    {
        $peraturan->delete();
        
        return redirect()->route('diskominfo.risk-peraturan.index')
            ->with('success', 'Peraturan risiko berhasil dihapus');
    }
}
