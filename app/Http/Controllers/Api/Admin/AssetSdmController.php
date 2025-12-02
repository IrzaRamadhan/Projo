<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetSdm;
use App\Models\Dinas;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

/**
 * @OA\Schema(
 *     schema="Jabatan",
 *     title="Jabatan",
 *     description="Jabatan model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Kepala Dinas Komunikasi dan Informatika")
 * )
 */
/**
 * @OA\Schema(
 *     schema="Kompetensi",
 *     title="Kompetensi",
 *     description="Kompetensi model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Administrasi Jaringan Komputer")
 * )
 */
/**
 * @OA\Schema(
 *     schema="AssetSdm",
 *     title="Asset SDM Model",
 *     description="Asset SDM model with relationships",
 *     @OA\Property(property="id", type="integer", example=1, description="Asset ID"),
 *     @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID"),
 *     @OA\Property(property="nama_asset", type="string", maxLength=255, example="Dr. Budi Santoso, S.T., M.T.", description="Asset name (person name)"),
 *     @OA\Property(property="kode_bmd", type="string", maxLength=255, example="SDM-001", description="BMD code"),
 *     @OA\Property(property="nomor_seri", type="string", maxLength=255, example="NIP-1985010112345678", description="Serial number/NIP"),
 *     @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category"),
 *     @OA\Property(property="tanggal_pemeliharaan", type="string", format="date", example="2024-12-01", description="Maintenance date"),
 *     @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=12, description="Maintenance period in months"),
 *     @OA\Property(property="status", type="string", enum={"pending", "aktif", "non_aktif", "pemeliharaan", "dihapus", "ditolak"}, example="pending", description="Asset status"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Last update timestamp"),
 *     @OA\Property(
 *         property="lokasi",
 *         type="object"
 *     ),
 *     @OA\Property(
 *         property="dinas",
 *         type="object"
 *     ),
 *     @OA\Property(
 *         property="assetSdm",
 *         type="object"
 *     )
 * )
 */
/**
 * @OA\Schema(
 *     schema="AssetSdmDetail",
 *     title="Asset SDM Detail Model",
 *     description="Detailed Asset SDM information",
 *     @OA\Property(property="id", type="integer", example=1, description="Asset SDM detail ID"),
 *     @OA\Property(property="asset_id", type="integer", example=1, description="Main Asset ID"),
 *     @OA\Property(property="unit_kerja_id", type="integer", example=1, description="Unit kerja ID"),
 *     @OA\Property(property="nip", type="string", maxLength=255, example="1985010112345678", description="NIP"),
 *     @OA\Property(property="jabatan", type="string", maxLength=255, example="Kepala Dinas Komunikasi dan Informatika", description="Position/Jabatan"),
 *     @OA\Property(property="jabatan_id", type="integer", example=1, description="Jabatan ID"),
 *     @OA\Property(property="sdm_parent_id", type="integer", example=2, description="Parent SDM ID"),
 *     @OA\Property(property="catatan", type="string", example="Staf ahli bidang IT", description="Additional notes"),
 *     @OA\Property(property="tanggal_pemeliharaan", type="string", format="date-time", example="2024-12-01T00:00:00Z", description="Maintenance date"),
 *     @OA\Property(property="last_maintenance_date", type="string", format="date-time", example="2024-06-01T00:00:00Z", description="Last maintenance date"),
 *     @OA\Property(property="next_maintenance_date", type="string", format="date-time", example="2025-06-01T00:00:00Z", description="Next maintenance date"),
 *     @OA\Property(
 *         property="sertifikat",
 *         type="array",
 *         @OA\Items(type="object")
 *     ),
 *     @OA\Property(
 *         property="unitKerja",
 *         type="object"
 *     ),
 *     @OA\Property(
 *         property="jabatanDetail",
 *         type="object"
 *     )
 * )
 */
/**
 * @OA\Schema(
 *     schema="AssetSdmSertifikat",
 *     title="Asset SDM Sertifikat Model",
 *     description="Certificate information for SDM assets",
 *     @OA\Property(property="id", type="integer", example=1, description="Certificate ID"),
 *     @OA\Property(property="asset_sdm_id", type="integer", example=1, description="Asset SDM ID"),
 *     @OA\Property(property="kompetensi_id", type="integer", example=1, description="Kompetensi ID"),
 *     @OA\Property(property="nama", type="string", maxLength=255, example="Sertifikat Administrasi Jaringan Komputer", description="Certificate name"),
 *     @OA\Property(property="lampiran", type="string", example="sertifikat/php-cert.pdf", description="File path"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-15T10:30:00Z", description="Last update timestamp"),
 *     @OA\Property(
 *         property="kompetensi",
 *         type="object"
 *     )
 * )
 */

class AssetSdmController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/asset-sdm",
     *      operationId="getAssetSdmList",
     *      tags={"Asset SDM"},
     *      summary="Ambil daftar semua asset SDM",
     *      description="Mengembalikan daftar asset SDM beserta relasi terkait",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by nama_aset, nip, or jabatan",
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
     *          name="lokasi_id",
     *          description="Filter by location ID",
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
     * Display a listing of SDM assets
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $query = Asset::with([
                'unitKerja.dinas',
                'assetSdm.jabatan',
                'assetSdm.sertifikat.kompetensi'
            ])->whereHas('assetSdm'); // Only assets that have assetSdm relationship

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
                        ->orWhere('nama_asset', 'like', "%{$search}%")
                        ->orWhereHas('unitKerja.dinas', function ($dinQ) use ($search) {
                            $dinQ->where('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('assetSdm', function ($sdmQ) use ($search) {
                            $sdmQ->where('nip', 'like', "%{$search}%");
                        })
                        ->orWhereHas('assetSdm.jabatan', function ($jabQ) use ($search) {
                            $jabQ->where('nama', 'like', "%{$search}%");
                        });
                });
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
                'message' => 'Asset SDM retrieved successfully',
                'data' => $assets
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve asset sdm',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-sdm",
     *     operationId="storeAssetSdm",
     *     tags={"Asset SDM"},
     *     summary="Create new SDM asset",
     *     description="Create a new SDM asset with pending status. Includes NIP, position, and competency information.",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID"),
     *             @OA\Property(property="nama_asset", type="string", maxLength=255, example="Dr. Budi Santoso, S.T., M.T.", description="Asset name (person name)"),
     *             @OA\Property(property="kode_bmd", type="string", maxLength=255, example="SDM-001", description="BMD code"),
     *             @OA\Property(property="nomor_seri", type="string", maxLength=255, example="NIP-1985010112345678", description="Serial number/NIP"),
     *             @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category"),
     *             @OA\Property(property="tanggal_pemeliharaan", type="string", format="date", example="2024-12-01", description="Maintenance date"),
     *             @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=12, description="Maintenance period in months"),
     *             @OA\Property(property="unit_kerja_id", type="integer", example=5, description="Unit kerja ID"),
     *             @OA\Property(property="nip", type="string", maxLength=255, example="1985010112345678", description="NIP"),
     *             @OA\Property(property="jabatan", type="string", maxLength=255, example="Kepala Seksi Pengembangan Sistem Informasi", description="Position/Jabatan"),
     *             @OA\Property(property="sdm_parent_id", type="integer", example=2, description="Parent SDM ID"),
     *             @OA\Property(property="catatan", type="string", example="Staf ahli bidang IT", description="Additional notes")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Asset created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset SDM berhasil dibuat"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Store a newly created SDM asset in storage
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
                'lokasi_id' => 'required|exists:lokasi,id',
                'nama_asset' => 'required|string|max:255',
                'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd',
                'nomor_seri' => 'nullable|string|max:255',
                'kategori' => 'required|in:ti,non-ti',
                'tanggal_pemeliharaan' => 'nullable|date',
                'periode_pemeliharaan' => 'nullable|in:3,6,12',

                // AssetSdm specific fields
                'unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
                'nip' => 'nullable|string|max:255',
                'jabatan' => 'nullable|string|max:255',
                'sdm_parent_id' => 'nullable|exists:asset_sdms,id',
                'catatan' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $user = Auth::user();

            // Create Asset with PENDING status
            $asset = Asset::create([
                'dinas_id' => $validated['dinas_id'],
                'lokasi_id' => $validated['lokasi_id'],
                'nama_asset' => $validated['nama_asset'],
                'kode_bmd' => $validated['kode_bmd'] ?? null,
                'nomor_seri' => $validated['nomor_seri'] ?? null,
                'kategori' => $validated['kategori'],
                'tanggal_pemeliharaan' => $validated['tanggal_pemeliharaan'] ?? null,
                'periode_pemeliharaan' => $validated['periode_pemeliharaan'] ?? null,
                'status' => 'pending',
                // 'created_by' => $user->id, // TODO: Field removed from migration
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Create AssetSdm
            AssetSdm::create([
                'asset_id' => $asset->id,
                'unit_kerja_id' => $validated['unit_kerja_id'] ?? null,
                'nip' => $validated['nip'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'sdm_parent_id' => $validated['sdm_parent_id'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Asset SDM berhasil dibuat',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetSdm.jabatan',
                    'assetSdm.sertifikat.kompetensi'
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
            Log::error('Failed to create asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan asset sdm',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/asset-sdm/{id}",
     *     operationId="showAssetSdm",
     *     tags={"Asset SDM"},
     *     summary="Get specific SDM asset",
     *     description="Retrieve detailed information about a specific SDM asset including position, NIP, and competency information",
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
     *             @OA\Property(property="message", type="string", example="Asset SDM retrieved successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Display the specified SDM asset
     */
    public function show($id): JsonResponse
    {
        try {
            $asset = Asset::with([
                'unitKerja.dinas',
                'assetSdm.jabatan',
                'assetSdm.sertifikat.kompetensi'
            ])->whereHas('assetSdm')->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset SDM retrieved successfully',
                'data' => $asset
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Asset SDM not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/asset-sdm/{id}",
     *     operationId="updateAssetSdm",
     *     tags={"Asset SDM"},
     *     summary="Update existing SDM asset",
     *     description="Update existing SDM asset information including position, NIP, and competency information",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Asset ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="lokasi_id", type="integer", example=1, description="Location ID"),
     *             @OA\Property(property="nama_asset", type="string", maxLength=255, example="Dr. Budi Santoso, S.T., M.T.", description="Asset name (person name)"),
     *             @OA\Property(property="kode_bmd", type="string", maxLength=255, example="SDM-001", description="BMD code"),
     *             @OA\Property(property="nomor_seri", type="string", maxLength=255, example="NIP-1985010112345678", description="Serial number/NIP"),
     *             @OA\Property(property="kategori", type="string", enum={"ti", "non-ti"}, example="ti", description="Asset category"),
     *             @OA\Property(property="tanggal_pemeliharaan", type="string", format="date", example="2024-12-01", description="Maintenance date"),
     *             @OA\Property(property="periode_pemeliharaan", type="integer", enum={3, 6, 12}, example=12, description="Maintenance period in months"),
     *             @OA\Property(property="unit_kerja_id", type="integer", example=5, description="Unit kerja ID"),
     *             @OA\Property(property="nip", type="string", maxLength=255, example="1985010112345678", description="NIP"),
     *             @OA\Property(property="jabatan", type="string", maxLength=255, example="Kepala Seksi Pengembangan Sistem Informasi", description="Position/Jabatan"),
     *             @OA\Property(property="sdm_parent_id", type="integer", example=2, description="Parent SDM ID"),
     *             @OA\Property(property="catatan", type="string", example="Staf ahli bidang IT", description="Additional notes")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Asset updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Asset SDM berhasil diupdate"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Update the specified SDM asset in storage
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);

            $validated = $request->validate([
                // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
                'lokasi_id' => 'required|exists:lokasi,id',
                'nama_asset' => 'required|string|max:255',
                'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd,' . $id,
                'nomor_seri' => 'nullable|string|max:255',
                'kategori' => 'required|in:ti,non-ti',
                'tanggal_pemeliharaan' => 'nullable|date',
                'periode_pemeliharaan' => 'nullable|in:3,6,12',

                // AssetSdm specific fields
                'unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
                'nip' => 'nullable|string|max:255',
                'jabatan' => 'nullable|string|max:255',
                'sdm_parent_id' => 'nullable|exists:asset_sdms,id',
                'catatan' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $user = Auth::user();

            // Update Asset
            $asset->update([
                'dinas_id' => $validated['dinas_id'],
                'lokasi_id' => $validated['lokasi_id'],
                'nama_asset' => $validated['nama_asset'],
                'kode_bmd' => $validated['kode_bmd'] ?? null,
                'nomor_seri' => $validated['nomor_seri'] ?? null,
                'kategori' => $validated['kategori'],
                'tanggal_pemeliharaan' => $validated['tanggal_pemeliharaan'] ?? null,
                'periode_pemeliharaan' => $validated['periode_pemeliharaan'] ?? null,
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Update AssetSdm
            $asset->assetSdm->update([
                'unit_kerja_id' => $validated['unit_kerja_id'] ?? null,
                'nip' => $validated['nip'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'sdm_parent_id' => $validated['sdm_parent_id'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Asset SDM berhasil diupdate',
                'data' => $asset->load([
                    'unitKerja.dinas',
                    'assetSdm.jabatan',
                    'assetSdm.sertifikat.kompetensi'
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
            Log::error('Failed to update asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengupdate asset sdm',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/asset-sdm/{id}",
     *     operationId="destroyAssetSdm",
     *     tags={"Asset SDM"},
     *     summary="Delete SDM asset",
     *     description="Permanently delete SDM asset and all related information",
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
     *             @OA\Property(property="message", type="string", example="Asset SDM 'Dr. Budi Santoso' berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Asset not found"),
     *     @OA\Response(response=500, description="Server Error")
     * )
     *
     * Remove the specified SDM asset from storage
     */
    public function destroy($id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);

            DB::beginTransaction();

            $assetName = $asset->nama_asset;
            $asset->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Asset SDM '{$assetName}' berhasil dihapus"
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghapus asset sdm',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-sdm/{id}/approve",
     *     operationId="approveAssetSdm",
     *     tags={"Asset SDM Workflow"},
     *     summary="Approve pending SDM asset",
     *     description="Approve a pending SDM asset and change status to 'aktif'. Only verifikator can approve assets from their dinas.",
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
                    'assetSdm.jabatan',
                    'assetSdm.sertifikat.kompetensi'
                ])
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to approve asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyetujui asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-sdm/{id}/reject",
     *     operationId="rejectAssetSdm",
     *     tags={"Asset SDM Workflow"},
     *     summary="Reject pending SDM asset",
     *     description="Reject a pending SDM asset and change status to 'ditolak'. Only verifikator can reject assets from their dinas.",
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
                    'assetSdm.jabatan',
                    'assetSdm.sertifikat.kompetensi'
                ])
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to reject asset sdm: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menolak asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/asset-sdm/{id}/maintenance/start",
     *     operationId="startMaintenanceAssetSdm",
     *     tags={"Asset SDM Workflow"},
     *     summary="Start maintenance for SDM asset",
     *     description="Change SDM asset status from 'aktif' to 'pemeliharaan'. Only active assets can enter maintenance for competency updates.",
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
     * COMPLETE MAINTENANCE
     */
    public function completeMaintenance(Request $request, $id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
     *     path="/api/asset-sdm/{id}/decommission/propose",
     *     operationId="proposeDecommissionAssetSdm",
     *     tags={"Asset SDM Workflow"},
     *     summary="Propose SDM asset for decommission",
     *     description="Propose an active SDM asset for decommission and change status to 'non_aktif'. Only active assets can be proposed for decommission.",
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
     *     path="/api/asset-sdm/{id}/disposal/propose",
     *     operationId="proposeDisposalAssetSdm",
     *     tags={"Asset SDM Workflow"},
     *     summary="Propose SDM asset for disposal",
     *     description="Propose a non-active SDM asset for disposal and change status to 'dihapus'. Only non-active assets can be proposed for disposal.",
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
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
