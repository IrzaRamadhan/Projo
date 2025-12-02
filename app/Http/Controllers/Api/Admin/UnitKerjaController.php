<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * @OA\Schema(
 *     schema="UnitKerja",
 *     title="Unit Kerja",
 *     description="Unit Kerja model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama", type="string", example="Sekretariat Dinas Kesehatan"),
 *     @OA\Property(property="dinas_id", type="integer", example=1)
 * )
 */
class UnitKerjaController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/unit-kerja",
     *      operationId="getUnitKerjaList",
     *      tags={"Unit Kerja"},
     *      summary="Get list of all work units",
     *      description="Returns list of all registered work units. Optional filter by dinas_id.",
     *      @OA\Parameter(
     *          name="dinas_id",
     *          in="query",
     *          description="Filter by dinas_id (currently disabled - field removed from migration)",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Work units retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="Bidang Infrastruktur"),
     *                      @OA\Property(property="created_at", type="string", format="date-time"),
     *                      @OA\Property(property="updated_at", type="string", format="date-time"),
     *                      @OA\Property(
     *                          property="dinas",
     *                          type="object",
     *                          nullable=true,
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Dinas Kesehatan")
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
     * Display a listing of work units. You may pass `dinas_id` as query param to filter.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = UnitKerja::with('dinas');

            if ($request->has('dinas_id')) {
                // $query->where('dinas_id', $request->query('dinas_id')); // TODO: Field removed from migration
            }

            $unitKerja = $query->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Unit Kerja retrieved successfully',
                'data' => $unitKerja
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve unit kerja: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve unit kerja',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/unit-kerja/{id}",
     *      operationId="getUnitKerjaDetail",
     *      tags={"Unit Kerja"},
     *      summary="Get specific work unit details",
     *      description="Returns detailed information for a specific work unit",
     *      @OA\Parameter(
     *          name="id",
     *          description="Work Unit ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Work unit retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="Bidang Infrastruktur"),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time"),
     *                  @OA\Property(
     *                      property="dinas",
     *                      type="object",
     *                      nullable=true,
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Dinas Kesehatan")
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Work unit not found"
     *      )
     * )
     *
     * Display the specified work unit.
     */
    public function show($id): JsonResponse
    {
        try {
            $unitKerja = UnitKerja::with('dinas')->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Unit Kerja retrieved successfully',
                'data' => $unitKerja
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unit Kerja not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
