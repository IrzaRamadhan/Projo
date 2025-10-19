<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/vendors",
     *      operationId="getVendorsList",
     *      tags={"Vendors"},
     *      summary="Get list of all vendors",
     *      description="Returns list of all registered vendors",
     *      @OA\Response(
     *          response=200,
     *          description="Vendors retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="PT Maju Teknologi"),
     *                      @OA\Property(property="alamat", type="string", example="Jl. Raya Teknologi No. 123, Jakarta"),
     *                      @OA\Property(property="kontak", type="string", example="021-5551234"),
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
     * Display a listing of vendors.
     */
    public function index(): JsonResponse
    {
        $vendors = Vendor::all();

        return response()->json([
            'success' => true,
            'data' => $vendors
        ]);
    }

    /**
     * @OA\Get(
     *      path="/api/vendors/{id}",
     *      operationId="getVendorDetail",
     *      tags={"Vendors"},
     *      summary="Get specific vendor details",
     *      description="Returns detailed information for a specific vendor",
     *      @OA\Parameter(
     *          name="id",
     *          description="Vendor ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Vendor retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="nama", type="string", example="PT Maju Teknologi"),
     *                  @OA\Property(property="alamat", type="string", example="Jl. Raya Teknologi No. 123, Jakarta"),
     *                  @OA\Property(property="kontak", type="string", example="021-5551234"),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Vendor not found"
     *      )
     * )
     *
     * Display the specified vendor.
     */
    public function show(Vendor $vendor): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $vendor
        ]);
    }
}
