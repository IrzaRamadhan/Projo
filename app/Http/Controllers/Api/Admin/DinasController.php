<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        $dinas = Dinas::all();

        return response()->json([
            'success' => true,
            'data' => $dinas
        ]);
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
    public function show(Dinas $dinas): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $dinas
        ]);
    }
}
