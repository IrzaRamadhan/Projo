<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DinasController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/dinas",
     *      operationId="getDinasList",
     *      tags={"Dinas"},
     *      summary="Get list of all departments (dinas)",
     *      description="Returns list of all departments in the system",
     *      @OA\Response(
     *          response=200,
     *          description="Departments retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="Dinas Komunikasi dan Informatika"),
     *                      @OA\Property(property="created_at", type="string", format="date-time"),
     *                      @OA\Property(property="updated_at", type="string", format="date-time")
     *                  )
     *              )
     *          )
     *      )
     * )
     *
     * Display a listing of departments.
     */
    public function index(): JsonResponse
    {
        try {
            $dinas = Dinas::all();

            return response()->json([
                'status' => 'success',
                'message' => 'Dinas retrieved successfully',
                'data' => $dinas
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve dinas: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve dinas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/dinas/{id}",
     *      operationId="getDinasDetail",
     *      tags={"Dinas"},
     *      summary="Get specific department details",
     *      description="Returns detailed information for a specific department",
     *      @OA\Parameter(
     *          name="id",
     *          description="Department ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Department retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="nama", type="string", example="Dinas Komunikasi dan Informatika"),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Department not found"
     *      )
     * )
     *
     * Display the specified department.
     */
    public function show($id): JsonResponse
    {
        try {
            $dinas = Dinas::findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Dinas retrieved successfully',
                'data' => $dinas
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dinas not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
