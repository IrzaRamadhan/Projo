<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/lokasi",
     *      operationId="getLokasiList",
     *      tags={"Lokasi"},
     *      summary="Get list of all locations",
     *      description="Returns list of all registered asset locations",
     *      @OA\Response(
     *          response=200,
     *          description="Locations retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Gedung Utama Lt.3"),
     *                      @OA\Property(property="alamat", type="string", example="Jl. Raya Pemerintahan No. 1", nullable=true),
     *                      @OA\Property(property="created_at", type="string", format="date-time"),
     *                      @OA\Property(property="updated_at", type="string", format="date-time")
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
     * Display a listing of locations.
     */
    public function index(): JsonResponse
    {
        $lokasi = Lokasi::all();

        return response()->json([
            'success' => true,
            'data' => $lokasi
        ]);
    }

    /**
     * @OA\Get(
     *      path="/api/lokasi/{id}",
     *      operationId="getLokasiDetail",
     *      tags={"Lokasi"},
     *      summary="Get specific location details",
     *      description="Returns detailed information for a specific location",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Location ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Location retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="nama", type="string", example="Gedung Utama Lt.3"),
     *                  @OA\Property(property="alamat", type="string", example="Jl. Raya Pemerintahan No. 1", nullable=true),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Location not found"
     *      )
     * )
     *
     * Display the specified location.
     */
    public function show(Lokasi $lokasi): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $lokasi
        ]);
    }
}
