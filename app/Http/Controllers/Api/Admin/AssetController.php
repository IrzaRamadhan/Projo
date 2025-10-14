<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/assets",
     *      operationId="getAssetsList",
     *      tags={"Assets"},
     *      summary="Get list of all assets",
     *      description="Returns list of assets with all related information",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Assets retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="kode_bmd", type="string", example="BMD001", nullable=true),
     *                      @OA\Property(property="nomor_seri", type="string", example="SN12345", nullable=true),
     *                      @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 13"),
     *                      @OA\Property(property="kategori", type="string", example="ti"),
     *                      @OA\Property(property="sub_kategori_id", type="integer", example=1),
     *                      @OA\Property(property="lokasi_id", type="integer", example=1),
     *                      @OA\Property(property="penanggungjawab", type="integer", example=1),
     *                      @OA\Property(property="unit_kerja_id", type="integer", example=1),
     *                      @OA\Property(property="vendor_id", type="integer", example=1),
     *                      @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-01-15"),
     *                      @OA\Property(property="nilai_perolehan", type="integer", example=15000000),
     *                      @OA\Property(property="kondisi", type="string", example="baik"),
     *                      @OA\Property(property="status", type="string", example="aktif"),
     *                      @OA\Property(property="lampiran_file", type="string", example="images/lampiran_aset/1635123456_dokumen.pdf", nullable=true),
     *                      @OA\Property(property="lampiran_link", type="string", example="https://drive.google.com/file/document", nullable=true),
     *                      @OA\Property(
     *                          property="sub_kategori",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Laptop")
     *                      ),
     *                      @OA\Property(
     *                          property="lokasi",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Gedung Utama Lt.3")
     *                      ),
     *                      @OA\Property(
     *                          property="penanggung_jawab",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="name", type="string", example="Ahmad Rizal")
     *                      ),
     *                      @OA\Property(
     *                          property="unit_kerja",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Bidang Infrastruktur")
     *                      ),
     *                      @OA\Property(
     *                          property="vendor",
     *                          type="object",
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="PT Maju Teknologi")
     *                      )
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized"
     *      )
     * )
     *
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $assets = Asset::with([
            'subKategori',
            'lokasi',
            'penanggungJawab',
            'unitKerja',
            'vendor'
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $assets
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/assets",
     *      operationId="createAsset",
     *      tags={"Assets"},
     *      summary="Create new asset",
     *      description="Create a new asset with all related information",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  required={"nama_aset", "kategori", "sub_kategori_id", "lokasi_id", "penanggungjawab", "unit_kerja_id", "vendor_id", "tanggal_perolehan", "nilai_perolehan", "kondisi", "status"},
     *                  @OA\Property(property="kode_bmd", type="string", example="BMD001", description="Asset BMD code (optional)"),
     *                  @OA\Property(property="nomor_seri", type="string", example="SN12345", description="Asset serial number (optional)"),
     *                  @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 13", description="Asset name"),
     *                  @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category: IT or Non-IT"),
     *                  @OA\Property(property="sub_kategori_id", type="integer", example=1, description="Asset sub-category ID reference"),
     *                  @OA\Property(property="lokasi_id", type="integer", example=1, description="Asset location ID reference"),
     *                  @OA\Property(property="penanggungjawab", type="integer", example=1, description="Person in charge (user ID)"),
     *                  @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Work unit ID reference"),
     *                  @OA\Property(property="vendor_id", type="integer", example=1, description="Vendor ID reference"),
     *                  @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-01-15", description="Acquisition date"),
     *                  @OA\Property(property="nilai_perolehan", type="integer", example=15000000, description="Acquisition value in IDR"),
     *                  @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="baik", description="Asset condition"),
     *                  @OA\Property(property="status", type="string", enum={"aktif", "maintenance", "end-of-life", "akan-dihapus"}, example="aktif", description="Asset status"),
     *                  @OA\Property(property="lampiran_file", type="string", format="binary", description="Attachment file (optional)"),
     *                  @OA\Property(property="lampiran_link", type="string", format="url", example="https://drive.google.com/file/document", description="Attachment link (optional)")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Asset created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil dibuat"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  allOf={
     *                      @OA\Schema(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="kode_bmd", type="string", example="BMD001", nullable=true),
     *                          @OA\Property(property="nomor_seri", type="string", example="SN12345", nullable=true),
     *                          @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 13"),
     *                          @OA\Property(property="kategori", type="string", example="ti"),
     *                          @OA\Property(property="sub_kategori_id", type="integer", example=1),
     *                          @OA\Property(property="lokasi_id", type="integer", example=1),
     *                          @OA\Property(property="penanggungjawab", type="integer", example=1),
     *                          @OA\Property(property="unit_kerja_id", type="integer", example=1),
     *                          @OA\Property(property="vendor_id", type="integer", example=1),
     *                          @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-01-15"),
     *                          @OA\Property(property="nilai_perolehan", type="integer", example=15000000),
     *                          @OA\Property(property="kondisi", type="string", example="baik"),
     *                          @OA\Property(property="status", type="string", example="aktif"),
     *                          @OA\Property(property="lampiran_file", type="string", example="images/lampiran_aset/1635123456_dokumen.pdf", nullable=true),
     *                          @OA\Property(property="lampiran_link", type="string", example="https://drive.google.com/file/document", nullable=true)
     *                      )
     *                  }
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  @OA\Property(property="nama_aset", type="array", @OA\Items(type="string", example="The nama aset field is required."))
     *              )
     *          )
     *      )
     * )
     *
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_bmd' => 'nullable|string|max:50|unique:assets,kode_bmd,',
            'nomor_seri' => 'nullable|string|max:100|unique:assets,nomor_seri,',
            'nama_aset' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'required|exists:sub_kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggungjawab' => 'required|exists:users,id',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'vendor_id' => 'required|exists:vendors,id',
            'tanggal_perolehan' => 'required|date',
            'nilai_perolehan' => 'required|integer|min:0',
            'kondisi' => ['required', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['required', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus'])],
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
                'unitKerja',
                'vendor'
            ])
        ], 201);
    }

    /**
     * @OA\Get(
     *      path="/api/assets/{asset}",
     *      operationId="getAssetDetail",
     *      tags={"Assets"},
     *      summary="Get specific asset details",
     *      description="Returns detailed information for a specific asset",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="asset",
     *          description="Asset ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Asset retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="kode_bmd", type="string", example="BMD001", nullable=true),
     *                  @OA\Property(property="nomor_seri", type="string", example="SN12345", nullable=true),
     *                  @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 13"),
     *                  @OA\Property(property="kategori", type="string", example="ti"),
     *                  @OA\Property(property="sub_kategori_id", type="integer", example=1),
     *                  @OA\Property(property="lokasi_id", type="integer", example=1),
     *                  @OA\Property(property="penanggungjawab", type="integer", example=1),
     *                  @OA\Property(property="unit_kerja_id", type="integer", example=1),
     *                  @OA\Property(property="vendor_id", type="integer", example=1),
     *                  @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-01-15"),
     *                  @OA\Property(property="nilai_perolehan", type="integer", example=15000000),
     *                  @OA\Property(property="kondisi", type="string", example="baik"),
     *                  @OA\Property(property="status", type="string", example="aktif"),
     *                  @OA\Property(property="lampiran_file", type="string", example="images/lampiran_aset/1635123456_dokumen.pdf", nullable=true),
     *                  @OA\Property(property="lampiran_link", type="string", example="https://drive.google.com/file/document", nullable=true),
     *                  @OA\Property(
     *                      property="sub_kategori",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Laptop")
     *                  ),
     *                  @OA\Property(
     *                      property="lokasi",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Gedung Utama Lt.3")
     *                  ),
     *                  @OA\Property(
     *                      property="penanggung_jawab",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="Ahmad Rizal")
     *                  ),
     *                  @OA\Property(
     *                      property="unit_kerja",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Bidang Infrastruktur")
     *                  ),
     *                  @OA\Property(
     *                      property="vendor",
     *                      type="object",
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="PT Maju Teknologi")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Asset not found"
     *      )
     * )
     *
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
                'unitKerja',
                'vendor'
            ])
        ]);
    }

    /**
     * @OA\Put(
     *      path="/api/assets/{asset}",
     *      operationId="updateAsset",
     *      tags={"Assets"},
     *      summary="Update existing asset",
     *      description="Update an asset's information including attachments",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="asset",
     *          description="Asset ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(property="kode_bmd", type="string", example="BMD002", description="Updated BMD code"),
     *                  @OA\Property(property="nomor_seri", type="string", example="SN54321", description="Updated serial number"),
     *                  @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 15", description="Updated asset name"),
     *                  @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category: IT or Non-IT"),
     *                  @OA\Property(property="sub_kategori_id", type="integer", example=2, description="Updated asset sub-category ID reference"),
     *                  @OA\Property(property="lokasi_id", type="integer", example=2, description="Updated asset location ID reference"),
     *                  @OA\Property(property="penanggungjawab", type="integer", example=2, description="Updated person in charge (user ID)"),
     *                  @OA\Property(property="unit_kerja_id", type="integer", example=2, description="Updated work unit ID reference"),
     *                  @OA\Property(property="vendor_id", type="integer", example=2, description="Updated vendor ID reference"),
     *                  @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-02-20", description="Updated acquisition date"),
     *                  @OA\Property(property="nilai_perolehan", type="integer", example=18000000, description="Updated acquisition value in IDR"),
     *                  @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="rusak-ringan", description="Updated asset condition"),
     *                  @OA\Property(property="status", type="string", enum={"aktif", "maintenance", "end-of-life", "akan-dihapus"}, example="maintenance", description="Updated asset status"),
     *                  @OA\Property(property="lampiran_file", type="string", format="binary", description="Updated attachment file (optional)"),
     *                  @OA\Property(property="lampiran_link", type="string", format="url", example="https://drive.google.com/file/new-document", description="Updated attachment link (optional)")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Asset updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil diupdate"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  allOf={
     *                      @OA\Schema(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="kode_bmd", type="string", example="BMD002", nullable=true),
     *                          @OA\Property(property="nomor_seri", type="string", example="SN54321", nullable=true),
     *                          @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 15"),
     *                          @OA\Property(property="kategori", type="string", example="ti"),
     *                          @OA\Property(property="sub_kategori_id", type="integer", example=2),
     *                          @OA\Property(property="lokasi_id", type="integer", example=2),
     *                          @OA\Property(property="penanggungjawab", type="integer", example=2),
     *                          @OA\Property(property="unit_kerja_id", type="integer", example=2),
     *                          @OA\Property(property="vendor_id", type="integer", example=2),
     *                          @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-02-20"),
     *                          @OA\Property(property="nilai_perolehan", type="integer", example=18000000),
     *                          @OA\Property(property="kondisi", type="string", example="rusak-ringan"),
     *                          @OA\Property(property="status", type="string", example="maintenance"),
     *                          @OA\Property(property="lampiran_file", type="string", example="images/lampiran_aset/1635654321_dokumen.pdf", nullable=true),
     *                          @OA\Property(property="lampiran_link", type="string", example="https://drive.google.com/file/new-document", nullable=true)
     *                      )
     *                  }
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Asset not found"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed"
     *      )
     * )
     *
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asset $asset): JsonResponse
    {
        $validated = $request->validate([
            'kode_bmd' => 'nullable|string|max:50|unique:assets,kode_bmd,',
            'nomor_seri' => 'nullable|string|max:100|unique:assets,nomor_seri,',
            'nama_aset' => 'required|string|max:255',
            'kategori' => ['sometimes', Rule::in(['ti', 'non-ti'])],
            'sub_kategori_id' => 'sometimes|exists:sub_kategoris,id',
            'lokasi_id' => 'sometimes|exists:lokasis,id',
            'penanggungjawab' => 'sometimes|exists:users,id',
            'unit_kerja_id' => 'sometimes|exists:unit_kerjas,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'tanggal_perolehan' => 'sometimes|date',
            'nilai_perolehan' => 'sometimes|integer|min:0',
            'kondisi' => ['sometimes', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['sometimes', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus'])],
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
                'unitKerja',
                'vendor'
            ])
        ]);
    }

    /**
     * @OA\Delete(
     *      path="/api/assets/{asset}",
     *      operationId="deleteAsset",
     *      tags={"Assets"},
     *      summary="Delete asset",
     *      description="Delete an existing asset and its attachments",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="asset",
     *          description="Asset ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Asset deleted successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil dihapus")
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Asset not found"
     *      )
     * )
     *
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
