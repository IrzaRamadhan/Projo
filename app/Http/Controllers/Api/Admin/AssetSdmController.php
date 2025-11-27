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
                'lokasi',
                'dinas',
                'assetSdm.unitKerja'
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
                    ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                        $lokQ->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dinas', function ($dinQ) use ($search) {
                        $dinQ->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assetSdm', function ($sdmQ) use ($search) {
                        $sdmQ->where('nip', 'like', "%{$search}%")
                            ->orWhere('jabatan', 'like', "%{$search}%");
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
     * Store a newly created SDM asset in storage
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
                'lokasi_id' => 'required|exists:lokasis,id',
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
                    'lokasi',
                    'dinas',
                    'assetSdm.unitKerja'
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
     * Display the specified SDM asset
     */
    public function show($id): JsonResponse
    {
        try {
            $asset = Asset::with([
                'lokasi',
                'dinas',
                'assetSdm.unitKerja'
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
     * Update the specified SDM asset in storage
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $asset = Asset::whereHas('assetSdm')->findOrFail($id);
            
            $validated = $request->validate([
                // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
                'lokasi_id' => 'required|exists:lokasis,id',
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
                    'lokasi',
                    'dinas',
                    'assetSdm.unitKerja'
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
                    'lokasi',
                    'dinas',
                    'assetSdm.unitKerja'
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
                    'lokasi',
                    'dinas',
                    'assetSdm.unitKerja'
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
