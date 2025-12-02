<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Services\AssetLifecycleService;
use App\Services\MaintenanceService;
use App\Services\AssetDecommissionService;
use App\Services\AssetDisposalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class AssetLifecycleController extends Controller
{
    protected $lifecycleService;
    protected $maintenanceService;

    public function __construct(
        AssetLifecycleService $lifecycleService,
        MaintenanceService $maintenanceService
    ) {
        $this->lifecycleService = $lifecycleService;
        $this->maintenanceService = $maintenanceService;
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/maintenance/start",
     *     tags={"Asset Lifecycle"},
     *     summary="Start maintenance for an asset (insidental)",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Maintenance started"),
     *     @OA\Response(response=400, description="Cannot start maintenance"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function startMaintenance(Request $request, Asset $asset)
    {
        try {
            $user = auth('api')->user();

            // Start maintenance (insidental)
            $asset = $this->maintenanceService->startMaintenance($asset, $user, [], false);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset berhasil dipindahkan ke status pemeliharaan. Silakan lengkapi form pemeliharaan.',
                'data' => $asset->load(['lifecycleLogs' => function ($query) {
                    $query->latest()->limit(5);
                }])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/maintenance/complete",
     *     tags={"Asset Lifecycle"},
     *     summary="Complete maintenance with full form data",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="harga_pemeliharaan", type="number", example=500000),
     *             @OA\Property(property="keterangan_pemeliharaan", type="string", example="Penggantian komponen"),
     *             @OA\Property(property="bukti_pemeliharaan", type="string", format="binary"),
     *             @OA\Property(property="nama_asset", type="string"),
     *             @OA\Property(property="periode_pemeliharaan", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Maintenance completed"),
     *     @OA\Response(response=400, description="Cannot complete maintenance")
     * )
     */
    public function completeMaintenance(Request $request, Asset $asset)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'harga_pemeliharaan' => 'nullable|numeric|min:0',
            'keterangan_pemeliharaan' => 'required|string|max:1000',
            'bukti_pemeliharaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'nama_asset' => 'nullable|string|max:255',
            'kode_bmd' => 'nullable|string|max:100',
            'nomor_seri' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'lokasi_id' => 'nullable|exists:lokasi,id',
            'dinas_id' => 'nullable|exists:dinas,id',
            'periode_pemeliharaan' => 'nullable|integer|min:1|max:120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $user = auth('api')->user();
            $data = $request->all();

            // Handle file upload jika ada
            if ($request->hasFile('bukti_pemeliharaan')) {
                $data['bukti_pemeliharaan'] = $request->file('bukti_pemeliharaan');
            }

            $asset = $this->maintenanceService->completeMaintenance($asset, $user, $data);

            return response()->json([
                'status' => 'success',
                'message' => 'Pemeliharaan selesai. Asset kembali ke status aktif.',
                'data' => $asset->load(['lifecycleLogs' => function ($query) {
                    $query->latest()->limit(5);
                }])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/decommission/propose",
     *     tags={"Asset Lifecycle"},
     *     summary="Propose asset for decommission",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"reason", "is_useable"},
     *             @OA\Property(property="reason", type="string", example="Asset sudah terlalu tua"),
     *             @OA\Property(property="is_useable", type="boolean", example=false)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Decommission proposed"),
     *     @OA\Response(response=400, description="Validation error")
     * )
     */
    public function proposeDecommission(Request $request, Asset $asset)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $result = AssetDecommissionService::proposeDecommission(
                $asset,
                $request->reason
            );

            if ($result['success']) {
                return response()->json([
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => $result['asset']->load(['pengusulPenghentian', 'lifecycleLogs' => function ($query) {
                        $query->latest()->limit(5);
                    }])
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['message']
                ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/decommission/verify",
     *     tags={"Asset Lifecycle"},
     *     summary="Verify decommission request (Verificator only)",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"approved"},
     *             @OA\Property(property="approved", type="boolean", example=true),
     *             @OA\Property(property="notes", type="string", example="Disetujui untuk decommission")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Decommission verified"),
     *     @OA\Response(response=403, description="Unauthorized - Verificator only")
     * )
     */
    public function verifyDecommission(Request $request, Asset $asset)
    {
        $validator = Validator::make($request->all(), [
            'approved' => 'required|boolean',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $result = AssetDecommissionService::verifyDecommission(
                $asset,
                $request->approved,
                $request->notes
            );

            if ($result['success']) {
                return response()->json([
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => $result['asset']->load(['lifecycleLogs' => function ($query) {
                        $query->latest()->limit(5);
                    }])
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['message']
                ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/disposal/propose",
     *     tags={"Asset Lifecycle"},
     *     summary="Propose asset for disposal",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"reason", "method"},
     *             @OA\Property(property="reason", type="string", example="Asset tidak dapat diperbaiki"),
     *             @OA\Property(property="method", type="string", example="dijual/dihibah/dimusnahkan")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Disposal proposed"),
     *     @OA\Response(response=400, description="Cannot propose disposal")
     * )
     */
    public function proposeDisposal(Request $request, Asset $asset)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string',
            'method' => 'required|string|in:dijual,dihibahkan,dimusnahkan,lainnya',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $result = AssetDisposalService::proposeDisposal(
                $asset,
                $request->reason,
                $request->method
            );

            if ($result['success']) {
                return response()->json([
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => $result['asset']->load(['pengusulPembuangan', 'lifecycleLogs' => function ($query) {
                        $query->latest()->limit(5);
                    }])
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['message']
                ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/disposal/verify",
     *     tags={"Asset Lifecycle"},
     *     summary="Verify disposal request (Verificator only)",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"approved"},
     *             @OA\Property(property="approved", type="boolean", example=true),
     *             @OA\Property(property="notes", type="string", example="Disetujui untuk disposal")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Disposal verified"),
     *     @OA\Response(response=403, description="Verificator only")
     * )
     */
    public function verifyDisposal(Request $request, Asset $asset)
    {
        $validator = Validator::make($request->all(), [
            'approved' => 'required|boolean',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $result = AssetDisposalService::verifyDisposal(
                $asset,
                $request->approved,
                $request->notes
            );

            if ($result['success']) {
                return response()->json([
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => $result['asset']->load(['lifecycleLogs' => function ($query) {
                        $query->latest()->limit(5);
                    }])
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['message']
                ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/disposal/complete",
     *     tags={"Asset Lifecycle"},
     *     summary="Complete disposal process",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="notes", type="string", example="Asset telah di-dispose")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Disposal completed")
     * )
     */
    public function completeDisposal(Request $request, Asset $asset)
    {
        try {
            $user = auth('api')->user();
            $notes = $request->input('notes');

            $asset = $this->lifecycleService->completeDisposal($asset, $user, $notes);

            return response()->json([
                'status' => 'success',
                'message' => 'Disposal process selesai',
                'data' => $asset->load(['lifecycleLogs' => function ($query) {
                    $query->latest()->limit(5);
                }])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/assets/{asset}/lifecycle/reactivate",
     *     tags={"Asset Lifecycle"},
     *     summary="Reactivate decommissioned asset",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="notes", type="string", example="Asset diperbaiki dan siap digunakan")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Asset reactivated")
     * )
     */
    public function reactivateAsset(Request $request, Asset $asset)
    {
        try {
            $user = auth('api')->user();
            $notes = $request->input('notes');

            $asset = $this->lifecycleService->reactivateAsset($asset, $user, $notes);

            return response()->json([
                'status' => 'success',
                'message' => 'Asset berhasil direaktivasi',
                'data' => $asset->load(['lifecycleLogs' => function ($query) {
                    $query->latest()->limit(5);
                }])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/assets/{asset}/lifecycle/history",
     *     tags={"Asset Lifecycle"},
     *     summary="Get lifecycle history for an asset",
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="asset",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Lifecycle history retrieved")
     * )
     */
    public function getLifecycleHistory(Asset $asset)
    {
        $history = $this->lifecycleService->getLifecycleHistory($asset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'asset' => $asset,
                'history' => $history
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/assets/lifecycle/pending-verifications",
     *     tags={"Asset Lifecycle"},
     *     summary="Get all assets pending verification (for Verificator)",
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(response=200, description="Pending verifications retrieved")
     * )
     */
    public function getPendingVerifications(Request $request)
    {
        $user = auth('api')->user();

        // Check if user is verificator or admin
        if (!$user->role || !in_array(strtolower($user->role->nama ?? ''), ['verifikator', 'verificator', 'admin', 'diskominfo'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya Verifikator, Admin, atau Diskominfo yang dapat mengakses endpoint ini'
            ], 403);
        }

        $pendingDecommissions = Asset::where('status_penghentian', 'diusulkan')
            ->with(['pengusulPenghentian', 'dinas'])
            ->get();

        $pendingDisposals = Asset::where('status_pembuangan', 'diusulkan')
            ->with(['pengusulPembuangan', 'dinas'])
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'pending_decommissions' => $pendingDecommissions,
                'pending_disposals' => $pendingDisposals,
            ]
        ]);
    }
}
