<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetBarang;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\Dinas;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Exception;

/**
 * @OA\Schema(
 *     schema="Lokasi",
 *     title="Lokasi",
 *     description="Lokasi model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Gedung Utama Lantai 1 - Lobby & Front Office"),
 *     @OA\Property(property="alamat", type="string", example="Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia"),
 *     @OA\Property(property="latitude", type="string", example="-6.200000"),
 *     @OA\Property(property="longitude", type="string", example="106.816666")
 * )
 */
/**
 * @OA\Schema(
 *     schema="Dinas",
 *     title="Dinas",
 *     description="Dinas model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Dinas Kesehatan")
 * )
 */
/**
 * @OA\Schema(
 *     schema="SubKategori",
 *     title="SubKategori",
 *     description="Sub Kategori model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Server"),
 *     @OA\Property(property="kategori_id", type="integer", example=1, description="Kategori ID")
 * )
 */
/**
 * @OA\Schema(
 *     schema="User",
 *     title="User",
 *     description="User model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Diskominfo"),
 *     @OA\Property(property="username", type="string", example="diskominfo"),
 *     @OA\Property(property="email", type="string", example="diskominfo@diskominfo.go.id")
 * )
 */
/**
 * @OA\Schema(
 *     schema="Vendor",
 *     title="Vendor",
 *     description="Vendor model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="PT Dell Indonesia"),
 *     @OA\Property(property="alamat", type="string", example="Jakarta"),
 *     @OA\Property(property="no_telp", type="string", example="021-1234567")
 * )
 */
/**
 * @OA\Schema(
 *     schema="AssetBarang",
 *     title="Asset Barang Model",
 *     description="Asset Barang model with relationships",
 *     @OA\Property(property="id", type="integer", example=1, description="Asset ID"),
 *     @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Unit Kerja ID"),
 *     @OA\Property(property="nama_asset", type="string", maxLength=255, example="Laptop Dell Latitude 5420", description="Asset name"),
 *     @OA\Property(property="kode_bmd", type="string", maxLength=255, example="BRG-2024-001", description="BMD code"),
 *     @OA\Property(property="nomor_seri", type="string", maxLength=255, example="DELL5420SN001", description="Serial number"),
 *     @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category"),
 *     @OA\Property(property="jenis", type="string", enum={"barang", "sdm"}, example="barang", description="Asset type"),
 *     @OA\Property(property="tanggal_pemeliharaan", type="string", format="date-time", example="2024-12-01T00:00:00Z", description="Maintenance date"),
 *     @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=12, description="Maintenance period in months"),
 *     @OA\Property(property="status", type="string", enum={"pending", "ditolak", "aktif", "pemeliharaan", "non_aktif", "dihapus"}, example="pending", description="Asset status"),
 *     @OA\Property(property="penanggung_jawab", type="string", example="John Doe", description="Person in charge"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Last update timestamp"),
 *     @OA\Property(property="unitKerja", type="object", description="Unit Kerja relationship"),
 *     @OA\Property(property="assetBarang", type="object", description="Asset Barang detail relationship")
 * )
 */
/**
 * @OA\Schema(
 *     schema="AssetBarangDetail",
 *     title="Asset Barang Detail Model",
 *     description="Detailed Asset Barang information",
 *     @OA\Property(property="id", type="integer", example=1, description="Asset Barang detail ID"),
 *     @OA\Property(property="asset_id", type="integer", example=1, description="Main Asset ID"),
 *     @OA\Property(property="sub_kategori_id", type="integer", example=1, description="Sub-category ID"),
 *     @OA\Property(property="vendor_id", type="integer", example=1, description="Vendor ID"),
 *     @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID"),
 *     @OA\Property(property="nilai_perolehan", type="number", format="decimal", example=15000000.00, description="Acquisition value"),
 *     @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2023-01-15", description="Acquisition date"),
 *     @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="baik", description="Asset condition"),
 *     @OA\Property(property="lampiran_file", type="string", example="asset-barang/lampiran/document.pdf", description="File path"),
 *     @OA\Property(property="lampiran_link", type="string", example="https://www.arise.com/", description="External link URL"),
 *     @OA\Property(property="keterangan", type="string", example="Laptop untuk keperluan administrasi kantor", description="Notes"),
 *     @OA\Property(property="asset_parent_id", type="integer", example=2, description="Parent Asset Barang ID (not asset ID)"),
 *     @OA\Property(property="is_parent", type="boolean", example=false, description="Is this a parent asset"),
 *     @OA\Property(property="is_child", type="boolean", example=false, description="Is this a child asset"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-15T10:30:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-15T10:30:00Z"),
 *     @OA\Property(property="subKategori", type="object", description="Sub Kategori relationship"),
 *     @OA\Property(property="lokasi", type="object", description="Lokasi relationship"),
 *     @OA\Property(property="vendor", type="object", description="Vendor relationship"),
 *     @OA\Property(property="parent", type="object", description="Parent asset barang if is_child=true"),
 *     @OA\Property(property="children", type="array", @OA\Items(type="object"), description="Child assets if is_parent=true")
 * )
 */

class AssetBarangController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/asset-barang",
     *      operationId="getAssetBarangList",
     *      tags={"Asset Barang"},
     *      summary="Ambil daftar semua asset barang",
     *      description="Mengembalikan daftar asset barang beserta relasi terkait",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by nama_aset, kode_bmd, or nomor_seri",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Parameter(
     *          name="unit_kerja_id",
     *          description="Filter by unit kerja ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="sub_kategori_id",
     *          description="Filter by sub-category ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="vendor_id",
     *          description="Filter by vendor ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="status",
     *          description="Filter by status",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", enum={"pending", "aktif", "non_aktif", "pemeliharaan", "dihapus"})
     *      ),
     *      @OA\Parameter(
     *          name="per_page",
     *          description="Items per page",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", default=10)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Assets retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Assets retrieved successfully"),
     *              @OA\Property(property="data", type="object")
     *          )
     *      ),
     *      @OA\Response(response=401, description="Unauthorized"),
     *      @OA\Response(response=500, description="Server Error")
     * )
     *
     * Display a listing of Barang assets
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $query = Asset::with([
                'unitKerja.dinas',
                'assetBarang.lokasi',
                'assetBarang.vendor',
                'assetBarang.subKategori'
            ])->whereHas('assetBarang'); // Only assets that have assetBarang relationship

            $user = Auth::user();
            $userRole = $user->role->nama ?? null;

            // Role-based filtering
            if (in_array($userRole, ['admin dinas', 'opd', 'verifikator']) && $user->dinas_id) {
                // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
            }

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('kode_bmd', 'like', "%{$search}%")
                        ->orWhere('nomor_seri', 'like', "%{$search}%")
                        ->orWhere('nama_asset', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        // ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                        //     $lokQ->where('nama', 'like', "%{$search}%");
                        // })
                        ->orWhereHas('unitKerja.dinas', function ($dinQ) use ($search) {
                            $dinQ->where('nama', 'like', "%{$search}%");
                        });
                    // ->orWhereHas('assetBarang.penanggungJawab', function ($userQ) use ($search) {
                    //     $userQ->where('name', 'like', "%{$search}%");
                    // });
                });
            }

            // Filter by unit_kerja_id
            if ($request->filled('unit_kerja_id')) {
                $query->where('unit_kerja_id', $request->get('unit_kerja_id'));
            }

            // Filter by sub_kategori_id
            if ($request->filled('sub_kategori_id')) {
                $query->whereHas('assetBarang', function ($q) use ($request) {
                    $q->where('sub_kategori_id', $request->get('sub_kategori_id'));
                });
            }

            // Filter by vendor_id
            if ($request->filled('vendor_id')) {
                $query->whereHas('assetBarang', function ($q) use ($request) {
                    $q->where('vendor_id', $request->get('vendor_id'));
                });
            }

            // Filter by kategori
            if ($request->filled('kategori')) {
                $query->where('kategori', $request->get('kategori'));
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }

            // Sorting functionality
            $sortField = $request->get('sort', 'created_at');
            $sortOrder = $request->get('order', 'desc');

            $allowedSorts = [
                'kode_bmd' => 'kode_bmd',
                'nama_asset' => 'nama_asset',
                'kategori' => 'kategori',
                'status' => 'status',
                'created_at' => 'created_at'
            ];

            if (array_key_exists($sortField, $allowedSorts)) {
                $query->orderBy($allowedSorts[$sortField], $sortOrder);
            } else {
                $query->latest();
            }

            $assets = $query->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset Barang retrieved successfully',
                'data' => $assets
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve asset barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang",
     *     operationId="storeAssetBarang",
     *     tags={"Asset Barang"},
     *     summary="Create new barang asset",
     *     description="Create a new barang asset with pending status. File uploads supported.",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"unit_kerja_id", "lokasi_id", "nama_asset", "kategori"},
     *                 @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Work unit ID (required)"),
     *                 @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID (required)"),
     *                 @OA\Property(property="nama_asset", type="string", maxLength=255, example="Laptop Dell Latitude 5420", description="Asset name (required)"),
     *                 @OA\Property(property="kode_bmd", type="string", maxLength=255, example="BRG-001", description="BMD code (unique)"),
     *                 @OA\Property(property="nomor_seri", type="string", maxLength=255, example="DL5420-001", description="Serial number"),
     *                 @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category (required)"),
     *                 @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=12, description="Maintenance period (months, auto-calculates tanggal_pemeliharaan)"),
     *                 @OA\Property(property="sub_kategori_id", type="integer", example=1, description="Sub-category ID"),
     *                 @OA\Property(property="penanggung_jawab", type="integer", example=5, description="Responsible person user ID (use this OR penanggung_jawab_manual)"),
     *                 @OA\Property(property="penanggung_jawab_manual", type="string", maxLength=255, example="John Doe", description="Manual responsible person name (use this OR penanggung_jawab)"),
     *                 @OA\Property(property="vendor_id", type="integer", example=3, description="Vendor ID"),
     *                 @OA\Property(property="nilai_perolehan", type="integer", minimum=0, example=15000000, description="Acquisition value in IDR"),
     *                 @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2024-01-15", description="Acquisition date"),
     *                 @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="baik", description="Asset condition"),
     *                 @OA\Property(property="keterangan", type="string", example="Asset untuk keperluan development", description="Notes/remarks"),
     *                 @OA\Property(property="lampiran_link", type="string", format="url", example="https://example.com/spec.pdf", description="Attachment URL"),
     *                 @OA\Property(property="lampiran_file", type="string", format="binary", description="Attachment file (PDF, JPG, JPEG, PNG, max 5MB)"),
     *                 @OA\Property(property="asset_parent_id", type="integer", example=1, description="Parent asset_barang ID (from asset_barang table, not assets table)")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Asset created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset Barang berhasil dibuat"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Store a newly created Barang asset in storage
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'unit_kerja_id' => 'required|exists:unit_kerja,id',
                'lokasi_id' => 'required|exists:lokasi,id',
                'nama_asset' => 'required|string|max:255',
                'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd',
                'nomor_seri' => 'nullable|string|max:255',
                'kategori' => 'required|in:ti,non-ti',
                'periode_pemeliharaan' => 'nullable|in:3,6,12',

                // AssetBarang specific fields
                'sub_kategori_id' => 'nullable|exists:sub_kategori,id',
                'penanggung_jawab' => 'nullable', // Can be user ID or manual string
                'penanggung_jawab_manual' => 'nullable|string|max:255',
                'vendor_id' => 'nullable|exists:vendor,id',
                'nilai_perolehan' => 'nullable|integer|min:0',
                'tanggal_perolehan' => 'nullable|date',
                'lampiran_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'lampiran_link' => 'nullable|url',
                'asset_parent_id' => 'nullable|exists:assets,id',
                'keterangan' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $user = Auth::user();

            $penanggungJawabValue = null;
            if ($request->penanggung_jawab !== "" && $request->penanggung_jawab_manual == "") {
                $dataPenanggungJawab = User::find($request->penanggung_jawab);
                $penanggungJawabValue = $dataPenanggungJawab ? $dataPenanggungJawab->name : null;
            } else {
                $penanggungJawabValue = $request->penanggung_jawab_manual;
            }

            // Handle file upload
            $lampiranFilePath = null;
            if ($request->hasFile('lampiran_file')) {
                $lampiranFilePath = $request->file('lampiran_file')->store('asset-barang/lampiran', 'public');
            }

            $calculatedTanggalPemeliharaan = null;
            if ($request->filled('periode_pemeliharaan') && is_numeric($request->periode_pemeliharaan)) {
                try {
                    $months = (int) $request->periode_pemeliharaan;
                    if ($months > 0) {
                        $calculatedTanggalPemeliharaan = Carbon::now()->addMonths($months)->toDateTimeString();
                    }
                } catch (\Exception $e) {
                    $calculatedTanggalPemeliharaan = null;
                }
            }

            // Create Asset with PENDING status
            $asset = Asset::create([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nama_asset' => $request->nama_asset,
                'kode_bmd' => $request->kode_bmd,
                'nomor_seri' => $request->nomor_seri,
                'kategori' => $request->kategori,
                'jenis' => 'barang',
                'periode_pemeliharaan' => $request->periode_pemeliharaan,
                'tanggal_pemeliharaan' => $calculatedTanggalPemeliharaan,
                'status' => 'pending',
                'penanggung_jawab' => $penanggungJawabValue,
            ]);

            // Create AssetBarang
            $assetBarangData = [
                'asset_id' => $asset->id,
                'lokasi_id' => $request->lokasi_id,
                'sub_kategori_id' => $request->sub_kategori_id,
                'vendor_id' => $request->vendor_id,
                'nilai_perolehan' => $request->nilai_perolehan,
                'tanggal_perolehan' => $request->tanggal_perolehan,
                'kondisi' => $request->kondisi ?? 'baik',
                'keterangan' => $request->keterangan,
                'lampiran_file' => $lampiranFilePath,
                'lampiran_link' => $request->lampiran_link,
                'asset_parent_id' => $request->asset_parent_id,
                'is_parent' => false,
                'is_child' => $request->asset_parent_id ? true : false,
            ];

            $assetBarang = AssetBarang::create($assetBarangData);

            // Update parent asset's is_parent flag if this is a child
            if ($request->asset_parent_id) {
                $parentAssetBarang = AssetBarang::find($request->asset_parent_id);
                if ($parentAssetBarang) {
                    $parentAssetBarang->update(['is_parent' => true]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Asset Barang berhasil dibuat',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetBarang.lokasi',
                    'assetBarang.vendor',
                    'assetBarang.subKategori'
                ])
            ], 201);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($lampiranFilePath) && Storage::disk('public')->exists($lampiranFilePath)) {
                Storage::disk('public')->delete($lampiranFilePath);
            }

            Log::error('Failed to create asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan asset barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/asset-barang/{id}",
     *     operationId="showAssetBarang",
     *     tags={"Asset Barang"},
     *     summary="Get specific barang asset",
     *     description="Retrieve detailed information about a specific barang asset including relationships",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset Barang retrieved successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Display the specified Barang asset
     */
    public function show($id): JsonResponse
    {
        try {
            $asset = Asset::with([
                'unitKerja.dinas',
                'assetBarang.lokasi',
                'assetBarang.vendor',
                'assetBarang.subKategori'
            ])->whereHas('assetBarang')->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset Barang retrieved successfully',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Asset Barang not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/asset-barang/{id}",
     *     operationId="updateAssetBarang",
     *     tags={"Asset Barang"},
     *     summary="Update existing barang asset",
     *     description="Update existing barang asset information. All fields are optional - only send fields you want to update. File upload will replace existing file.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Work unit ID"),
     *                 @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID"),
     *                 @OA\Property(property="nama_asset", type="string", maxLength=255, example="Laptop Dell Latitude 5420 Updated", description="Asset name"),
     *                 @OA\Property(property="kode_bmd", type="string", maxLength=255, example="BRG-001", description="BMD code (unique, excluding current)"),
     *                 @OA\Property(property="nomor_seri", type="string", maxLength=255, example="DL5420-001", description="Serial number (unique, excluding current)"),
     *                 @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category"),
     *                 @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=6, description="Maintenance period (months, recalculates tanggal_pemeliharaan)"),
     *                 @OA\Property(property="sub_kategori_id", type="integer", example=2, description="Sub-category ID"),
     *                 @OA\Property(property="penanggung_jawab", type="integer", example=5, description="Responsible person user ID (use this OR penanggung_jawab_manual)"),
     *                 @OA\Property(property="penanggung_jawab_manual", type="string", maxLength=255, example="Jane Smith", description="Manual responsible person name (use this OR penanggung_jawab)"),
     *                 @OA\Property(property="vendor_id", type="integer", example=3, description="Vendor ID"),
     *                 @OA\Property(property="nilai_perolehan", type="integer", minimum=0, example=18000000, description="Acquisition value in IDR"),
     *                 @OA\Property(property="tanggal_perolehan", type="string", format="date", example="2024-02-20", description="Acquisition date"),
     *                 @OA\Property(property="kondisi", type="string", enum={"baik", "rusak-ringan", "rusak-berat"}, example="baik", description="Asset condition"),
     *                 @OA\Property(property="keterangan", type="string", example="Updated specifications", description="Notes/remarks"),
     *                 @OA\Property(property="lampiran_link", type="string", format="url", example="https://example.com/updated-spec.pdf", description="Attachment URL"),
     *                 @OA\Property(property="lampiran_file", type="string", format="binary", description="Attachment file (PDF, JPG, JPEG, PNG, max 5MB, replaces old file)"),
     *                 @OA\Property(property="asset_parent_id", type="integer", example=2, description="Parent asset_barang ID (from asset_barang table, updates parent/child relationships)")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset Barang berhasil diupdate"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Update the specified Barang asset in storage
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);

            $validated = $request->validate([
                'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
                'lokasi_id' => 'nullable|exists:lokasi,id',
                'nama_asset' => 'nullable|string|max:255',
                'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd,' . $id,
                'nomor_seri' => 'nullable|string|max:255|unique:assets,nomor_seri,' . $id,
                'kategori' => 'nullable|in:ti,non-ti',
                'periode_pemeliharaan' => 'nullable|in:3,6,12',

                // AssetBarang specific fields
                'sub_kategori_id' => 'nullable|exists:sub_kategori,id',
                'penanggung_jawab' => 'nullable',
                'penanggung_jawab_manual' => 'nullable|string|max:255',
                'vendor_id' => 'nullable|exists:vendor,id',
                'nilai_perolehan' => 'nullable|integer|min:0',
                'tanggal_perolehan' => 'nullable|date',
                'lampiran_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'lampiran_link' => 'nullable|url',
                'asset_parent_id' => 'nullable|exists:asset_barang,id',
                'keterangan' => 'nullable|string',
                'kondisi' => 'nullable|in:baik,rusak-ringan,rusak-berat',
            ]);

            DB::beginTransaction();

            $user = Auth::user();

            // Prepare Asset update data (only update filled fields)
            $assetUpdateData = [];
            
            if ($request->filled('unit_kerja_id')) {
                $assetUpdateData['unit_kerja_id'] = $request->unit_kerja_id;
            }
            if ($request->filled('nama_asset')) {
                $assetUpdateData['nama_asset'] = $request->nama_asset;
            }
            if ($request->filled('kode_bmd')) {
                $assetUpdateData['kode_bmd'] = $request->kode_bmd;
            }
            if ($request->filled('nomor_seri')) {
                $assetUpdateData['nomor_seri'] = $request->nomor_seri;
            }
            if ($request->filled('kategori')) {
                $assetUpdateData['kategori'] = $request->kategori;
            }
            
            // Handle penanggung_jawab
            if ($request->filled('penanggung_jawab') || $request->filled('penanggung_jawab_manual')) {
                $penanggungJawabValue = null;
                if ($request->filled('penanggung_jawab') && !$request->filled('penanggung_jawab_manual')) {
                    $dataPenanggungJawab = User::find($request->penanggung_jawab);
                    $penanggungJawabValue = $dataPenanggungJawab ? $dataPenanggungJawab->name : null;
                } else if ($request->filled('penanggung_jawab_manual')) {
                    $penanggungJawabValue = $request->penanggung_jawab_manual;
                }
                $assetUpdateData['penanggung_jawab'] = $penanggungJawabValue;
            }
            
            // Handle periode_pemeliharaan and calculate tanggal_pemeliharaan
            if ($request->filled('periode_pemeliharaan')) {
                $assetUpdateData['periode_pemeliharaan'] = $request->periode_pemeliharaan;
                try {
                    $months = (int) $request->periode_pemeliharaan;
                    if ($months > 0) {
                        $assetUpdateData['tanggal_pemeliharaan'] = Carbon::now()->addMonths($months)->toDateTimeString();
                    }
                } catch (\Exception $e) {
                    // Keep existing tanggal_pemeliharaan if calculation fails
                }
            }

            // Update Asset only if there are changes
            if (!empty($assetUpdateData)) {
                $asset->update($assetUpdateData);
            }

            // Prepare AssetBarang update data (only update filled fields)
            $assetBarangUpdateData = [];
            
            if ($request->filled('lokasi_id')) {
                $assetBarangUpdateData['lokasi_id'] = $request->lokasi_id;
            }
            if ($request->filled('sub_kategori_id')) {
                $assetBarangUpdateData['sub_kategori_id'] = $request->sub_kategori_id;
            }
            if ($request->filled('vendor_id')) {
                $assetBarangUpdateData['vendor_id'] = $request->vendor_id;
            }
            if ($request->filled('nilai_perolehan')) {
                $assetBarangUpdateData['nilai_perolehan'] = $request->nilai_perolehan;
            }
            if ($request->filled('tanggal_perolehan')) {
                $assetBarangUpdateData['tanggal_perolehan'] = $request->tanggal_perolehan;
            }
            if ($request->filled('kondisi')) {
                $assetBarangUpdateData['kondisi'] = $request->kondisi;
            }
            if ($request->filled('keterangan')) {
                $assetBarangUpdateData['keterangan'] = $request->keterangan;
            }
            if ($request->filled('lampiran_link')) {
                $assetBarangUpdateData['lampiran_link'] = $request->lampiran_link;
            }
            
            // Handle file upload
            if ($request->hasFile('lampiran_file')) {
                $oldFile = $asset->assetBarang->lampiran_file;
                if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                    Storage::disk('public')->delete($oldFile);
                }
                $assetBarangUpdateData['lampiran_file'] = $request->file('lampiran_file')->store('asset-barang/lampiran', 'public');
            }
            
            // Handle parent-child relationship
            if ($request->filled('asset_parent_id')) {
                $oldParentId = $asset->assetBarang->asset_parent_id;
                
                // Update old parent if it exists and is changing
                if ($oldParentId && $oldParentId != $request->asset_parent_id) {
                    $oldParentAssetBarang = AssetBarang::find($oldParentId);
                    if ($oldParentAssetBarang) {
                        $childCount = AssetBarang::where('asset_parent_id', $oldParentId)->where('id', '!=', $asset->assetBarang->id)->count();
                        if ($childCount == 0) {
                            $oldParentAssetBarang->update(['is_parent' => false]);
                        }
                    }
                }
                
                $assetBarangUpdateData['asset_parent_id'] = $request->asset_parent_id;
                $assetBarangUpdateData['is_child'] = $request->asset_parent_id ? true : false;
                
                // Update new parent
                if ($request->asset_parent_id) {
                    $newParentAssetBarang = AssetBarang::find($request->asset_parent_id);
                    if ($newParentAssetBarang) {
                        $newParentAssetBarang->update(['is_parent' => true]);
                    }
                }
            }

            // Update AssetBarang only if there are changes
            if (!empty($assetBarangUpdateData)) {
                $asset->assetBarang->update($assetBarangUpdateData);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Asset Barang berhasil diupdate',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetBarang.lokasi',
                    'assetBarang.vendor',
                    'assetBarang.subKategori'
                ])
            ], 200);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->hasFile('lampiran_file') && isset($lampiranFilePath) && Storage::disk('public')->exists($lampiranFilePath)) {
                Storage::disk('public')->delete($lampiranFilePath);
            }

            Log::error('Failed to update asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengupdate asset barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/asset-barang/{id}",
     *     operationId="destroyAssetBarang",
     *     tags={"Asset Barang"},
     *     summary="Delete barang asset",
     *     description="Permanently delete barang asset and its file attachments",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset Barang 'Laptop Dell' berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Remove the specified Barang asset from storage
     */
    public function destroy($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);

            DB::beginTransaction();

            // Delete file if exists
            if ($asset->assetBarang && $asset->assetBarang->lampiran_file) {
                $filePath = $asset->assetBarang->lampiran_file;
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            $assetName = $asset->nama_asset;
            $asset->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Asset Barang '{$assetName}' berhasil dihapus"
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghapus asset barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/approve",
     *     operationId="approveAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Approve pending asset",
     *     description="Approve a pending asset and change status to 'aktif'. Only verifikator can approve assets from their dinas.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset approved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Pengajuan asset berhasil disetujui"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in pending status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * APPROVE PENGAJUAN ASSET
     */
    public function approve($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status pending yang dapat disetujui'
                ], 422);
            }

            $asset->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan asset berhasil disetujui',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetBarang.lokasi',
                    'assetBarang.vendor',
                    'assetBarang.subKategori'
                ])
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to approve asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyetujui asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/reject",
     *     operationId="rejectAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Reject pending asset",
     *     description="Reject a pending asset and change status to 'ditolak'. Only verifikator can reject assets from their dinas.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset rejected successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Pengajuan asset ditolak"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in pending status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * REJECT PENGAJUAN ASSET
     */
    public function reject($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status pending yang dapat ditolak'
                ], 422);
            }

            $asset->update([
                'status' => 'ditolak',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan asset ditolak',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetBarang.lokasi',
                    'assetBarang.vendor',
                    'assetBarang.subKategori'
                ])
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to reject asset barang: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menolak asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/maintenance/start",
     *     operationId="startMaintenanceAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Start maintenance for asset",
     *     description="Change asset status from 'aktif' to 'pemeliharaan'. Only active assets can enter maintenance.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Maintenance started successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset berhasil masuk status pemeliharaan"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in active status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * START MAINTENANCE
     */
    public function startMaintenance($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'aktif') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status aktif yang dapat dipelihara'
                ], 422);
            }

            $asset->update([
                'status' => 'pemeliharaan',
                'tanggal_pemeliharaan' => now(),
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset berhasil masuk status pemeliharaan',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to start maintenance: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memulai pemeliharaan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/maintenance/complete",
     *     operationId="completeMaintenanceAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Complete maintenance for asset",
     *     description="Change asset status from 'pemeliharaan' to 'aktif'. Only assets in maintenance can be completed.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Maintenance completed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Pemeliharaan selesai"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in maintenance status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * COMPLETE MAINTENANCE
     */
    public function completeMaintenance(Request $request, $id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'pemeliharaan') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status pemeliharaan yang dapat diselesaikan'
                ], 422);
            }

            $asset->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pemeliharaan selesai',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to complete maintenance: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyelesaikan pemeliharaan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/decommission/propose",
     *     operationId="proposeDecommissionAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Propose asset for decommission",
     *     description="Propose an active asset for decommission and change status to 'non_aktif'. Only active assets can be proposed for decommission.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Decommission proposed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Pengajuan decommission berhasil"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in active status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * PROPOSE DECOMMISSION
     */
    public function proposeDecommission($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'aktif') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status aktif yang dapat diajukan decommission'
                ], 422);
            }

            $asset->update([
                'status' => 'non_aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan decommission berhasil',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to propose decommission: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengajukan decommission',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * APPROVE DECOMMISSION
     */
    public function approveDecommission($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            $asset->update([
                'status' => 'non_aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Decommission asset disetujui',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to approve decommission: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyetujui decommission',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * REJECT DECOMMISSION
     */
    public function rejectDecommission($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            $asset->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan decommission ditolak',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to reject decommission: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menolak decommission',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-barang/{id}/disposal/propose",
     *     operationId="proposeDisposalAssetBarang",
     *     tags={"Asset Barang Workflow"},
     *     summary="Propose asset for disposal",
     *     description="Propose a non-active asset for disposal and change status to 'dihapus'. Only non-active assets can be proposed for disposal.",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Disposal proposed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Pengajuan disposal berhasil"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Asset not in non-active status"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * PROPOSE DISPOSAL
     */
    public function proposeDisposal($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            if ($asset->status !== 'non_aktif') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hanya asset dengan status non-aktif yang dapat diajukan disposal'
                ], 422);
            }

            $asset->update([
                'status' => 'dihapus',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan disposal berhasil',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to propose disposal: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengajukan disposal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * APPROVE DISPOSAL
     */
    public function approveDisposal($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            $asset->update([
                'status' => 'dihapus',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Disposal asset disetujui',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to approve disposal: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyetujui disposal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * REJECT DISPOSAL
     */
    public function rejectDisposal($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetBarang')->findOrFail($id);
            $user = Auth::user();

            $asset->update([
                'status' => 'non_aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan disposal ditolak',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to reject disposal: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menolak disposal',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
