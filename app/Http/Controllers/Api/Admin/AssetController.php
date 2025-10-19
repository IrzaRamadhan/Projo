<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\Dinas;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $assets = Asset::with([
            'subKategori',
            'lokasi',
            'penanggungJawab',
            'dinas',
            'vendor'
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $assets
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_bmd' => 'nullable|string|max:255',
            'nomor_seri' => 'nullable|string|max:255',
            'nama_aset' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'required|exists:sub_kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggungjawab' => 'required|exists:users,id',
            'dinas_id' => 'required|exists:dinas,id',
            'vendor_id' => 'required|exists:vendors,id',
            'tanggal_perolehan' => 'required|date',
            'nilai_perolehan' => 'required|integer|min:0',
            'kondisi' => ['required', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['required', Rule::in(['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak'])],
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url',
        ]);

        // Handle file upload
        if ($request->hasFile('lampiran_file')) {
            $file = $request->file('lampiran_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images/lampiran_aset', $filename, 'public');
            $validated['lampiran_file'] = $path;
        }

        $asset = Asset::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil dibuat',
            'data' => $asset->load([
                'subKategori',
                'lokasi',
                'penanggungJawab',
                'dinas',
                'vendor'
            ])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Asset $asset): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $asset->load([
                'subKategori',
                'lokasi',
                'penanggungJawab',
                'dinas',
                'vendor'
            ])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asset $asset): JsonResponse
    {
        $validated = $request->validate([
            'kode_bmd' => 'sometimes|nullable|string|max:255',
            'nomor_seri' => 'sometimes|nullable|string|max:255',
            'nama_aset' => 'sometimes|string|max:255',
            'kategori' => ['sometimes', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'sometimes|exists:sub_kategoris,id',
            'lokasi_id' => 'sometimes|exists:lokasis,id',
            'penanggungjawab' => 'sometimes|exists:users,id',
            'dinas_id' => 'sometimes|exists:dinas,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'tanggal_perolehan' => 'sometimes|date',
            'nilai_perolehan' => 'sometimes|integer|min:0',
            'kondisi' => ['sometimes', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['sometimes', Rule::in(['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak'])],
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url',
        ]);

        // Handle file upload
        if ($request->hasFile('lampiran_file')) {
            // Delete old file if exists
            if ($asset->lampiran_file && Storage::disk('public')->exists($asset->lampiran_file)) {
                Storage::disk('public')->delete($asset->lampiran_file);
            }

            $file = $request->file('lampiran_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images/lampiran_aset', $filename, 'public');
            $validated['lampiran_file'] = $path;
        }

        $asset->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil diupdate',
            'data' => $asset->load([
                'subKategori',
                'lokasi',
                'penanggungJawab',
                'dinas',
                'vendor'
            ])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asset $asset): JsonResponse
    {
        // Delete file if exists
        if ($asset->lampiran_file && Storage::disk('public')->exists($asset->lampiran_file)) {
            Storage::disk('public')->delete($asset->lampiran_file);
        }

        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil dihapus'
        ]);
    }
}
