<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitKerjaController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unit-kerja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if it's an AJAX request
        if ($request->expectsJson()) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'kode' => 'nullable|string|max:50',
                'deskripsi' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            try {
                $unitKerja = UnitKerja::create([
                    'name' => $request->name,
                    'kode' => $request->kode,
                    'deskripsi' => $request->deskripsi,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Unit Kerja berhasil ditambahkan',
                    'unitKerja' => $unitKerja
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan unit kerja: ' . $e->getMessage()
                ], 500);
            }
        }

        // Regular form submission
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        try {
            $unitKerja = UnitKerja::create($validated);

            // Redirect back to the form that opened this page with unit_kerja_id in session
            return redirect()->route('assets.create')
                ->with('success', 'Unit Kerja berhasil ditambahkan!')
                ->with('new_unit_kerja_id', $unitKerja->id);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan unit kerja: ' . $e->getMessage());
        }
    }
}
