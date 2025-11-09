<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\Dinas;
use App\Models\Vendor;
use App\Models\User;
use App\Services\UserActivityService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssetController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/assets",
     *      operationId="getAssetsList",
     *      tags={"Assets"},
     *      summary="Ambil daftar semua aset",
     *      description="Mengembalikan daftar aset beserta relasi terkait",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="kategori",
     *          description="Filter assets by category (ti or non-ti)",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", enum={"ti", "non-ti"})
     *      ),
     *      @OA\Parameter(
     *          name="sub_kategori_id",
     *          description="Filter assets by sub-category ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="lokasi_id",
     *          description="Filter assets by location ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="penanggungjawab",
     *          description="Filter assets by person in charge (user ID)",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="dinas_id",
     *          description="Filter assets by dinas ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="vendor_id",
     *          description="Filter assets by vendor ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="status",
     *          description="Filter assets by status",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", enum={"aktif", "maintenance", "end-of-life", "akan-dihapus", "pending", "reject"})
     *      ),
     *      @OA\Parameter(
     *          name="search",
     *          description="Search assets by name, kode_bmd, or nomor_seri",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="Laptop")
     *      ),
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
    public function index(Request $request): JsonResponse
    {
        // For 'barang' assets the details (subKategori, penanggungJawab, vendor)
        // are stored on the related AssetBarang model. Eager-load those relations
        // under assetBarang to avoid calling undefined relationships on Asset.
        $query = Asset::with([
            'assetBarang.subKategori',
            'lokasi',
            'assetBarang.penanggungJawab',
            'dinas',
            'assetBarang.vendor'
        ]);

        // Apply filters if provided
        // Full-text-ish search across key fields
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_aset', 'like', "%{$search}%")
                    ->orWhere('kode_bmd', 'like', "%{$search}%")
                    ->orWhere('nomor_seri', 'like', "%{$search}%");
            });
        }
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->has('sub_kategori_id')) {
            $query->whereHas('assetBarang', function ($q) use ($request) {
                $q->where('sub_kategori_id', $request->sub_kategori_id);
            });
        }

        if ($request->has('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if ($request->has('penanggungjawab')) {
            $query->whereHas('assetBarang', function ($q) use ($request) {
                // asset_barangs.penanggung_jawab column
                $q->where('penanggung_jawab', $request->penanggungjawab);
            });
        }
        // Note: unit_kerja filtering is related to SDM assets (assetSdm).
        // Per request, do not include SDM-related filters here (only barang).

        if ($request->has('vendor_id')) {
            $query->whereHas('assetBarang', function ($q) use ($request) {
                $q->where('vendor_id', $request->vendor_id);
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        $assets = $query->get();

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
     *      summary="Buat aset baru",
     *      description="Membuat aset baru beserta informasi relasi terkait",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(required={"nama_aset"},
     *                  required={"nama_aset", "kategori", "sub_kategori_id", "lokasi_id", "penanggungjawab", "dinas_id", "vendor_id", "tanggal_perolehan", "periode_pemeliharaan", "nilai_perolehan", "kondisi"},
     *                  @OA\Property(property="kode_bmd", type="string", example="BMD001", description="Asset BMD code (optional)"),
     *                  @OA\Property(property="nomor_seri", type="string", example="SN12345", description="Asset serial number (optional)"),
     *                  @OA\Property(property="nama_aset", type="string", example="Laptop Dell XPS 13", description="Asset name"),
     *                  @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category: IT or Non-IT"),
     *                  @OA\Property(property="sub_kategori_id", type="integer", example=1, description="Asset sub-category ID reference"),
     *                  @OA\Property(property="lokasi_id", type="integer", example=1, description="Asset location ID reference"),
     *                  @OA\Property(property="penanggungjawab", type="integer", example=1, description="Person in charge (user ID)"),
     *                  @OA\Property(property="dinas_id", type="integer", example=1, description="Dinas ID reference"),
     *                  @OA\Property(property="vendor_id", type="integer", example=1, description="Vendor ID reference"),
     *                  @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-01-15", description="Acquisition date"),
     *                  @OA\Property(property="periode_pemeliharaan", type="string", example="6", description="Periode pemeliharaan dalam bulan (3,6,12)", enum={"3","6","12"}),
     *                  @OA\Property(property="nilai_perolehan", type="integer", example=15000000, description="Acquisition value in IDR"),
     *                  @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="baik", description="Asset condition"),
     *                  @OA\Property(property="status", type="string", enum={"aktif", "maintenance", "end-of-life", "akan-dihapus", "pending", "reject"}, example="aktif", description="Asset status"),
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
     *                          @OA\Property(property="dinas_id", type="integer", example=1),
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
            'dinas_id' => 'required|exists:dinas,id',
            'vendor_id' => 'required|exists:vendors,id',
            'tanggal_perolehan' => 'required|date|before_or_equal:today',
            // tanggal_pemeliharaan akan dihitung otomatis berdasarkan periode_pemeliharaan
            'periode_pemeliharaan' => ['required', Rule::in(['3', '6', '12'])],
            'nilai_perolehan' => 'required|integer|min:0',
            'kondisi' => ['required', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['nullable', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus', 'pending', 'ditolak'])], // Made nullable, auto-set by system
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url',
            'keterangan' => 'nullable|string',
        ]);

        // Handle file upload
        if ($request->hasFile('lampiran_file')) {
            $file = $request->file('lampiran_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images/lampiran_aset', $filename, 'public');
            $validated['lampiran_file'] = $path;
        }

        // Tentukan tanggal_pemeliharaan otomatis berdasarkan periode jika tersedia
        if (isset($validated['periode_pemeliharaan'])) {
            $validated['tanggal_pemeliharaan'] = now()->addMonths((int)$validated['periode_pemeliharaan']);
        }

        // Check if user is diskominfo or OPD - auto set status and verification
        $user = $request->user();
        if ($user && $user->role && $user->role->name === 'diskominfo') {
            // Diskominfo: auto aktif dan terverifikasi
            $validated['status'] = 'aktif';
            $validated['status_verifikasi'] = 'disetujui';
            $validated['verifikator_id'] = $user->id; // Self-verified
            $validated['tanggal_verifikasi'] = now();
        } else {
            // OPD dan role lain: pending dan menunggu verifikasi
            $validated['status'] = 'pending';
            $validated['status_verifikasi'] = 'menunggu_verifikasi';
        }

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        $asset = Asset::create($validated);

        // Log aktivitas create asset
        UserActivityService::logCreateAsset($asset, Auth::user());

        // Determine success message
        $message = ($user && $user->role && $user->role->name === 'diskominfo')
            ? 'Asset berhasil dibuat dan terverifikasi otomatis'
            : 'Asset berhasil dibuat';

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $asset->load([
                'assetBarang.subKategori',
                'lokasi',
                'assetBarang.penanggungJawab',
                'dinas',
                'assetBarang.vendor'
            ])
        ], 201);
    }

    /**
     * @OA\Get(
     *      path="/api/assets/{asset}",
     *      operationId="getAssetDetail",
     *      tags={"Assets"},
     *      summary="Ambil detail aset",
     *      description="Mengembalikan informasi detail untuk aset tertentu",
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
     *          description="Aset tidak ditemukan",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=false),
     *              @OA\Property(property="message", type="string", example="Aset dengan id {id} tidak ditemukan")
     *          )
     *      )
     * )
     *
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        // Eager load assetBarang relations for barang assets and lokasi/dinas
        $asset = Asset::with([
            'assetBarang.subKategori',
            'lokasi',
            'assetBarang.penanggungJawab',
            'dinas',
            'assetBarang.vendor'
        ])->find($id);

        if (!$asset) {
            return response()->json([
                'success' => false,
                'message' => "Aset dengan id {$id} tidak ditemukan"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $asset
        ]);
    }

    /**
     * @OA\Put(
     *      path="/api/assets/{asset}",
     *      operationId="updateAsset",
     *      tags={"Assets"},
     *      summary="Perbarui aset",
     *      description="Memperbarui informasi aset termasuk lampiran",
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
     *                  @OA\Property(property="dinas_id", type="integer", example=2, description="Updated dinas ID reference"),
     *                  @OA\Property(property="vendor_id", type="integer", example=2, description="Updated vendor ID reference"),
     *                  @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2025-02-20", description="Updated acquisition date"),
     *                  @OA\Property(property="periode_pemeliharaan", type="string", example="6", description="Periode pemeliharaan dalam bulan (3,6,12)", enum={"3","6","12"}),
     *                  @OA\Property(property="nilai_perolehan", type="integer", example=18000000, description="Updated acquisition value in IDR"),
     *                  @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="rusak-ringan", description="Updated asset condition"),
     *                  @OA\Property(property="status", type="string", enum={"aktif", "maintenance", "end-of-life", "akan-dihapus", "pending", "reject"}, example="maintenance", description="Updated asset status"),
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
     *                          @OA\Property(property="dinas_id", type="integer", example=2),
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
            'dinas_id' => 'sometimes|exists:dinas,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'tanggal_perolehan' => 'sometimes|date|before_or_equal:today',
            // jika periode_pemeliharaan diberikan, kita akan menghitung tanggal_pemeliharaan otomatis
            'periode_pemeliharaan' => ['sometimes', Rule::in(['3', '6', '12'])],
            'nilai_perolehan' => 'sometimes|integer|min:0',
            'kondisi' => ['sometimes', Rule::in(['baik', 'rusak-ringan', 'rusak-berat'])],
            'status' => ['sometimes', Rule::in(['aktif', 'maintenance', 'end-of-life', 'akan-dihapus', 'pending', 'reject'])],
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'lampiran_link' => 'nullable|url',
            'keterangan' => 'nullable|string',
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

        // Simpan perubahan untuk logging
        $changes = $asset->getDirty();

        // Jika periode_pemeliharaan disertakan pada update, hitung ulang tanggal_pemeliharaan
        if (isset($validated['periode_pemeliharaan'])) {
            $validated['tanggal_pemeliharaan'] = now()->addMonths((int)$validated['periode_pemeliharaan']);
        }

        $validated['updated_by'] = Auth::id();

        $asset->update($validated);

        // Log aktivitas update asset
        UserActivityService::logUpdateAsset($asset, Auth::user(), $changes);

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil diupdate',
            'data' => $asset->load([
                'assetBarang.subKategori',
                'lokasi',
                'assetBarang.penanggungJawab',
                'dinas',
                'assetBarang.vendor',
                'verifikator'
            ])
        ]);
    }

    /**
     * @OA\Delete(
     *      path="/api/assets/{asset}",
     *      operationId="deleteAsset",
     *      tags={"Assets"},
     *      summary="Tandai aset untuk dihapus (soft delete)",
     *      description="Menandai aset untuk dihapus dengan mengubah status menjadi 'akan-dihapus' (bukan penghapusan permanen)",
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
     *          description="Asset soft deleted successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil ditandai untuk dihapus"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="status", type="string", example="akan-dihapus")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Asset not found"
     *      )
     * )
     *
     * Soft delete - Change status to 'akan-dihapus' instead of permanent deletion
     */
    public function destroy(Asset $asset): JsonResponse
    {
        // Log aktivitas delete asset
        UserActivityService::logDeleteAsset($asset, Auth::user());

        // Soft delete: Change status to 'akan-dihapus'
        $asset->status = 'akan-dihapus';
        $asset->save();

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil ditandai untuk dihapus. Status diubah menjadi "Akan Dihapus".',
            'data' => [
                'id' => $asset->id,
                'status' => $asset->status,
                'nama_aset' => $asset->nama_aset
            ]
        ]);
    }

    /**
     * @OA\Delete(
     *      path="/api/assets/{asset}/force",
     *      operationId="forceDeleteAsset",
     *      tags={"Assets"},
     *      summary="Hapus aset permanen",
     *      description="Menghapus aset secara permanen beserta lampirannya dari database",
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
     *          description="Asset permanently deleted successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil dihapus permanen")
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Asset not found"
     *      )
     * )
     *
     * Permanently delete asset from database (hard delete)
     */
    public function forceDelete(Asset $asset): JsonResponse
    {
        // Delete file if exists
        if ($asset->lampiran_file && Storage::disk('public')->exists($asset->lampiran_file)) {
            Storage::disk('public')->delete($asset->lampiran_file);
        }

        $assetName = $asset->nama_aset;
        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => "Asset '{$assetName}' berhasil dihapus permanen dari database"
        ]);
    }

    /**
     * @OA\Post(
     *      path="/api/assets/{asset}/approve",
     *      operationId="approveAsset",
     *      tags={"Assets"},
     *      summary="Approve asset",
     *      description="Approve an asset by updating its status to 'aktif'",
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
     *          description="Asset approved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil disetujui"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  allOf={
     *                      @OA\Schema(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="status", type="string", example="aktif")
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
     *          description="Asset cannot be approved"
     *      )
     * )
     *
     * Approve the asset.
     */
    public function approve(Asset $asset): JsonResponse
    {
        try {
            // Validate if asset can be approved (e.g. if it's in menunggu_verifikasi status)
            if ($asset->status_verifikasi !== 'menunggu_verifikasi') {
                throw new ValidationException(validator([], []), [
                    'status_verifikasi' => ['Hanya aset yang menunggu verifikasi yang dapat disetujui']
                ]);
            }

            // Update asset status_verifikasi to 'disetujui' and status to 'aktif'
            $asset->status_verifikasi = 'disetujui';
            $asset->status = 'aktif';
            $asset->verifikator_id = auth('api')->id();
            $asset->tanggal_verifikasi = now();
            $asset->save();

            return response()->json([
                'success' => true,
                'message' => 'Asset berhasil disetujui dan status diubah menjadi aktif',
                'data' => $asset->load([
                    'assetBarang.subKategori',
                    'lokasi',
                    'assetBarang.penanggungJawab',
                    'dinas',
                    'assetBarang.vendor',
                    'verifikator'
                ])
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Asset tidak dapat disetujui',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyetujui aset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/assets/{asset}/reject",
     *      operationId="rejectAsset",
     *      tags={"Assets"},
     *      summary="Reject asset",
     *      description="Reject an asset by updating its status to 'reject'",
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
     *          description="Asset rejected successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", type="string", example="Asset berhasil ditolak"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  allOf={
     *                      @OA\Schema(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="status", type="string", example="reject")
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
     *          description="Asset cannot be rejected"
     *      )
     * )
     *
     * Reject the asset.
     */
    public function reject(Asset $asset): JsonResponse
    {
        try {
            // Validate if asset can be rejected (e.g. if it's in menunggu_verifikasi status)
            if ($asset->status_verifikasi !== 'menunggu_verifikasi') {
                throw new ValidationException(validator([], []), [
                    'status_verifikasi' => ['Hanya aset yang menunggu verifikasi yang dapat ditolak']
                ]);
            }

            // Update asset status_verifikasi to 'ditolak' and status to 'ditolak'
            $asset->status_verifikasi = 'ditolak';
            $asset->status = 'ditolak';
            $asset->verifikator_id = auth('api')->id();
            $asset->tanggal_verifikasi = now();
            $asset->save();

            return response()->json([
                'success' => true,
                'message' => 'Asset berhasil ditolak',
                'data' => $asset->load([
                    'assetBarang.subKategori',
                    'lokasi',
                    'assetBarang.penanggungJawab',
                    'dinas',
                    'assetBarang.vendor',
                    'verifikator'
                ])
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Asset tidak dapat ditolak',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menolak aset',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
