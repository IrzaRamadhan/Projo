<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriRisiko;
use App\Models\AreaDampakRisiko;
use App\Models\LevelDampakRisiko;
use App\Models\LevelKemungkinanRisiko;
use App\Models\RisikoMatrix;
use App\Models\PeraturanRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RiskSettingController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/risk-settings",
     *      operationId="getRiskSettings",
     *      tags={"Risk Settings"},
     *      summary="Get all risk settings",
     *      description="Get all active risk categories, impact areas, and risk levels",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Risk settings retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Risk settings retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="kategori_risiko",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Risiko Operasional"),
     *                          @OA\Property(property="deskripsi", type="string", example="Risiko yang berkaitan dengan operasional sehari-hari"),
     *                          @OA\Property(property="is_active", type="boolean", example=true)
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="area_dampak",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Layanan Publik"),
     *                          @OA\Property(property="deskripsi", type="string", example="Dampak terhadap kualitas layanan publik")
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="level_kemungkinan",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="level", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Sangat Jarang"),
     *                          @OA\Property(property="nilai", type="integer", example=1)
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="level_dampak",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="level", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Sangat Rendah"),
     *                          @OA\Property(property="nilai", type="integer", example=1)
     *                      )
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function index()
    {
        try {
            $kategoriRisiko = KategoriRisiko::where('is_active', true)->get();
            $areaDampak = AreaDampakRisiko::where('is_active', true)->get();
            $levelKemungkinan = LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
            $levelDampak = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk settings retrieved successfully',
                'data' => [
                    'kategori_risiko' => $kategoriRisiko,
                    'area_dampak' => $areaDampak,
                    'level_kemungkinan' => $levelKemungkinan,
                    'level_dampak' => $levelDampak
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve risk settings: ' . $e->getMessage()
            ], 500);
        }
    }

    // KATEGORI RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-settings/kategori",
     *      operationId="getKategoriRisiko",
     *      tags={"Risk Settings - Kategori"},
     *      summary="Get all risk categories",
     *      description="Get all risk categories",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Success"),
     *      @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function getKategoriRisiko()
    {
        try {
            $kategoriRisiko = KategoriRisiko::all();
            return response()->json([
                'status' => 'success',
                'data' => $kategoriRisiko
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve kategori risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-settings/kategori",
     *      operationId="createKategoriRisiko",
     *      tags={"Risk Settings - Kategori"},
     *      summary="Create new risk category",
     *      description="Create a new risk category",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama"},
     *              @OA\Property(property="nama", type="string", example="Risiko Operasional"),
     *              @OA\Property(property="deskripsi", type="string", example="Risiko yang berkaitan dengan operasional sehari-hari"),
     *              @OA\Property(property="is_active", type="boolean", example=true)
     *          )
     *      ),
     *      @OA\Response(response=201, description="Created successfully"),
     *      @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function storeKategoriRisiko(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kategoriRisiko = KategoriRisiko::create($validator->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Kategori risiko created successfully',
                'data' => $kategoriRisiko
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create kategori risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-settings/kategori/{id}",
     *      operationId="showKategoriRisiko",
     *      tags={"Risk Settings - Kategori"},
     *      summary="Get specific risk category",
     *      description="Get specific risk category by ID",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Success"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function showKategoriRisiko($id)
    {
        try {
            $kategoriRisiko = KategoriRisiko::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $kategoriRisiko
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori risiko not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/kategori/{id}",
     *      operationId="updateKategoriRisiko",
     *      tags={"Risk Settings - Kategori"},
     *      summary="Update risk category",
     *      description="Update specific risk category",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nama", type="string"),
     *              @OA\Property(property="deskripsi", type="string"),
     *              @OA\Property(property="is_active", type="boolean")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Updated successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function updateKategoriRisiko(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kategoriRisiko = KategoriRisiko::findOrFail($id);
            $kategoriRisiko->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Kategori risiko updated successfully',
                'data' => $kategoriRisiko
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update kategori risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-settings/kategori/{id}",
     *      operationId="deleteKategoriRisiko",
     *      tags={"Risk Settings - Kategori"},
     *      summary="Delete risk category",
     *      description="Delete specific risk category",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Deleted successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroyKategoriRisiko($id)
    {
        try {
            $kategoriRisiko = KategoriRisiko::findOrFail($id);
            $kategoriRisiko->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Kategori risiko deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete kategori risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    // AREA DAMPAK RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-settings/area-dampak",
     *      operationId="getAreaDampak",
     *      tags={"Risk Settings - Area Dampak"},
     *      summary="Get all impact areas",
     *      description="Get all impact areas",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function getAreaDampak()
    {
        try {
            $areaDampak = AreaDampakRisiko::all();
            return response()->json([
                'status' => 'success',
                'data' => $areaDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve area dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-settings/area-dampak",
     *      operationId="createAreaDampak",
     *      tags={"Risk Settings - Area Dampak"},
     *      summary="Create new impact area",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama"},
     *              @OA\Property(property="nama", type="string", example="Layanan Publik"),
     *              @OA\Property(property="deskripsi", type="string", example="Dampak terhadap kualitas layanan publik")
     *          )
     *      ),
     *      @OA\Response(response=201, description="Created successfully")
     * )
     */
    public function storeAreaDampak(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $areaDampak = AreaDampakRisiko::create($validator->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Area dampak created successfully',
                'data' => $areaDampak
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create area dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/area-dampak/{id}",
     *      operationId="updateAreaDampak",
     *      tags={"Risk Settings - Area Dampak"},
     *      summary="Update impact area",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Updated successfully")
     * )
     */
    public function updateAreaDampak(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $areaDampak = AreaDampakRisiko::findOrFail($id);
            $areaDampak->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Area dampak updated successfully',
                'data' => $areaDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update area dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-settings/area-dampak/{id}",
     *      operationId="showAreaDampak",
     *      tags={"Risk Settings - Area Dampak"},
     *      summary="Get specific impact area",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function showAreaDampak($id)
    {
        try {
            $areaDampak = AreaDampakRisiko::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Area dampak retrieved successfully',
                'data' => $areaDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Area dampak not found'
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-settings/area-dampak/{id}",
     *      operationId="deleteAreaDampak",
     *      tags={"Risk Settings - Area Dampak"},
     *      summary="Delete impact area",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Deleted successfully")
     * )
     */
    public function destroyAreaDampak($id)
    {
        try {
            $areaDampak = AreaDampakRisiko::findOrFail($id);
            $areaDampak->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Area dampak deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete area dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    // LEVEL KEMUNGKINAN RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-settings/level-kemungkinan",
     *      operationId="getLevelKemungkinan",
     *      tags={"Risk Settings - Level Kemungkinan"},
     *      summary="Get all possibility levels",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function getLevelKemungkinan()
    {
        try {
            $levelKemungkinan = LevelKemungkinanRisiko::orderBy('nilai', 'asc')->get();
            return response()->json([
                'status' => 'success',
                'data' => $levelKemungkinan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve level kemungkinan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-settings/level-kemungkinan",
     *      operationId="createLevelKemungkinan",
     *      tags={"Risk Settings - Level Kemungkinan"},
     *      summary="Create new possibility level",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama","nilai"},
     *              @OA\Property(property="nama", type="string", example="Sangat Jarang"),
     *              @OA\Property(property="deskripsi", type="string", example="Kemungkinan sangat jarang terjadi"),
     *              @OA\Property(property="nilai", type="integer", example=1, minimum=1, maximum=5),
     *              @OA\Property(property="is_active", type="boolean", example=true)
     *          )
     *      ),
     *      @OA\Response(response=201, description="Created successfully")
     * )
     */
    public function storeLevelKemungkinan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'level' => 'required|integer',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|integer',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $levelKemungkinan = LevelKemungkinanRisiko::create($validator->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Level kemungkinan created successfully',
                'data' => $levelKemungkinan
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create level kemungkinan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-settings/level-kemungkinan/{id}",
     *      operationId="showLevelKemungkinan",
     *      tags={"Risk Settings - Level Kemungkinan"},
     *      summary="Get specific possibility level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function showLevelKemungkinan($id)
    {
        try {
            $levelKemungkinan = LevelKemungkinanRisiko::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Level kemungkinan retrieved successfully',
                'data' => $levelKemungkinan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Level kemungkinan not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/level-kemungkinan/{id}",
     *      operationId="updateLevelKemungkinan",
     *      tags={"Risk Settings - Level Kemungkinan"},
     *      summary="Update possibility level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nama", type="string"),
     *              @OA\Property(property="deskripsi", type="string"),
     *              @OA\Property(property="nilai", type="integer", minimum=1, maximum=5),
     *              @OA\Property(property="is_active", type="boolean")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Updated successfully")
     * )
     */
    public function updateLevelKemungkinan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'nilai' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $levelKemungkinan = LevelKemungkinanRisiko::findOrFail($id);
            $levelKemungkinan->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Level kemungkinan updated successfully',
                'data' => $levelKemungkinan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update level kemungkinan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-settings/level-kemungkinan/{id}",
     *      operationId="deleteLevelKemungkinan",
     *      tags={"Risk Settings - Level Kemungkinan"},
     *      summary="Delete possibility level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Deleted successfully")
     * )
     */
    public function destroyLevelKemungkinan($id)
    {
        try {
            $levelKemungkinan = LevelKemungkinanRisiko::findOrFail($id);
            $levelKemungkinan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Level kemungkinan deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete level kemungkinan: ' . $e->getMessage()
            ], 500);
        }
    }

    // LEVEL DAMPAK RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-settings/level-dampak",
     *      operationId="getLevelDampak",
     *      tags={"Risk Settings - Level Dampak"},
     *      summary="Get all impact levels",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function getLevelDampak()
    {
        try {
            $levelDampak = LevelDampakRisiko::orderBy('nilai', 'asc')->get();
            return response()->json([
                'status' => 'success',
                'data' => $levelDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve level dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-settings/level-dampak",
     *      operationId="createLevelDampak",
     *      tags={"Risk Settings - Level Dampak"},
     *      summary="Create new impact level",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama","nilai"},
     *              @OA\Property(property="nama", type="string", example="Sangat Rendah"),
     *              @OA\Property(property="deskripsi", type="string", example="Dampak sangat rendah"),
     *              @OA\Property(property="nilai", type="integer", example=1, minimum=1, maximum=5),
     *              @OA\Property(property="is_active", type="boolean", example=true)
     *          )
     *      ),
     *      @OA\Response(response=201, description="Created successfully")
     * )
     */
    public function storeLevelDampak(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'nilai' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $levelDampak = LevelDampakRisiko::create($validator->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Level dampak created successfully',
                'data' => $levelDampak
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create level dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-settings/level-dampak/{id}",
     *      operationId="showLevelDampak",
     *      tags={"Risk Settings - Level Dampak"},
     *      summary="Get specific impact level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function showLevelDampak($id)
    {
        try {
            $levelDampak = LevelDampakRisiko::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Level dampak retrieved successfully',
                'data' => $levelDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Level dampak not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/level-dampak/{id}",
     *      operationId="updateLevelDampak",
     *      tags={"Risk Settings - Level Dampak"},
     *      summary="Update impact level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nama", type="string"),
     *              @OA\Property(property="deskripsi", type="string"),
     *              @OA\Property(property="nilai", type="integer", minimum=1, maximum=5),
     *              @OA\Property(property="is_active", type="boolean")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Updated successfully")
     * )
     */
    public function updateLevelDampak(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'nilai' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $levelDampak = LevelDampakRisiko::findOrFail($id);
            $levelDampak->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Level dampak updated successfully',
                'data' => $levelDampak
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update level dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-settings/level-dampak/{id}",
     *      operationId="deleteLevelDampak",
     *      tags={"Risk Settings - Level Dampak"},
     *      summary="Delete impact level",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Deleted successfully")
     * )
     */
    public function destroyLevelDampak($id)
    {
        try {
            $levelDampak = LevelDampakRisiko::findOrFail($id);
            $levelDampak->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Level dampak deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete level dampak: ' . $e->getMessage()
            ], 500);
        }
    }

    // RISK MATRIX

    /**
     * @OA\Get(
     *      path="/api/risk-settings/matrix",
     *      operationId="getRiskMatrix",
     *      tags={"Risk Settings - Matrix"},
     *      summary="Get risk matrix configuration",
     *      description="Get the current risk matrix configuration",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Risk matrix retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Risk matrix retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="matrix_grid", type="object"),
     *                  @OA\Property(property="matrix_configs", type="array", @OA\Items(type="object")),
     *                  @OA\Property(property="level_kemungkinan", type="array", @OA\Items(type="object")),
     *                  @OA\Property(property="level_dampak", type="array", @OA\Items(type="object"))
     *              )
     *          )
     *      )
     * )
     */
    public function getMatrix()
    {
        try {
            $levelKemungkinan = LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
            $levelDampak = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
            $matrixConfigs = RisikoMatrix::all();
            $matrixGrid = RisikoMatrix::getMatrixGrid();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk matrix retrieved successfully',
                'data' => [
                    'matrix_grid' => $matrixGrid,
                    'matrix_configs' => $matrixConfigs,
                    'level_kemungkinan' => $levelKemungkinan,
                    'level_dampak' => $levelDampak
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve risk matrix: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/matrix",
     *      operationId="updateRiskMatrix",
     *      tags={"Risk Settings - Matrix"},
     *      summary="Update risk matrix configuration",
     *      description="Update the risk matrix configuration",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"matrix"},
     *              @OA\Property(
     *                  property="matrix",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="level_kemungkinan_id", type="integer", example=1),
     *                      @OA\Property(property="level_dampak_id", type="integer", example=1),
     *                      @OA\Property(property="besaran", type="integer", example=1)
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(response=200, description="Matrix updated successfully")
     * )
     */
    public function updateMatrix(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matrix' => 'required|array',
            'matrix.*.level_kemungkinan_id' => 'required|integer|exists:level_kemungkinan_risiko,id',
            'matrix.*.level_dampak_id' => 'required|integer|exists:level_dampak_risiko,id',
            'matrix.*.besaran' => 'required|integer|min:1|max:25',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            foreach ($request->matrix as $matrixData) {
                $besaran = $matrixData['besaran'];

                RisikoMatrix::updateOrCreate(
                    [
                        'level_kemungkinan_id' => $matrixData['level_kemungkinan_id'],
                        'level_dampak_id' => $matrixData['level_dampak_id'],
                    ],
                    [
                        'besaran' => $besaran,
                        'klasifikasi' => RisikoMatrix::getKlasifikasi($besaran),
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk matrix updated successfully'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update risk matrix: ' . $e->getMessage()
            ], 500);
        }
    }

    // PERATURAN RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-settings/peraturan",
     *      operationId="getPeraturanRisiko",
     *      tags={"Risk Settings - Peraturan"},
     *      summary="Get all risk regulations",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function getPeraturanRisiko()
    {
        try {
            $peraturan = PeraturanRisiko::with('creator')->latest()->get();
            return response()->json([
                'status' => 'success',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve peraturan risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-settings/peraturan",
     *      operationId="createPeraturanRisiko",
     *      tags={"Risk Settings - Peraturan"},
     *      summary="Create new risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama_peraturan"},
     *              @OA\Property(property="nama_peraturan", type="string", example="Peraturan Gubernur No. 1 Tahun 2023"),
     *              @OA\Property(property="amanat", type="string", example="Amanat peraturan mengenai manajemen risiko")
     *          )
     *      ),
     *      @OA\Response(response=201, description="Created successfully")
     * )
     */
    public function storePeraturanRisiko(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();
            $data['created_by'] = Auth::id();

            $peraturan = PeraturanRisiko::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Peraturan risiko created successfully',
                'data' => $peraturan
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create peraturan risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-settings/peraturan/{id}",
     *      operationId="showPeraturanRisiko",
     *      tags={"Risk Settings - Peraturan"},
     *      summary="Get specific risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Success")
     * )
     */
    public function showPeraturanRisiko($id)
    {
        try {
            $peraturan = PeraturanRisiko::with('creator')->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Peraturan risiko not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-settings/peraturan/{id}",
     *      operationId="updatePeraturanRisiko",
     *      tags={"Risk Settings - Peraturan"},
     *      summary="Update risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Updated successfully")
     * )
     */
    public function updatePeraturanRisiko(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $peraturan = PeraturanRisiko::findOrFail($id);
            $peraturan->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Peraturan risiko updated successfully',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update peraturan risiko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-settings/peraturan/{id}",
     *      operationId="deletePeraturanRisiko",
     *      tags={"Risk Settings - Peraturan"},
     *      summary="Delete risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="Deleted successfully")
     * )
     */
    public function destroyPeraturanRisiko($id)
    {
        try {
            $peraturan = PeraturanRisiko::findOrFail($id);
            $peraturan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Peraturan risiko deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete peraturan risiko: ' . $e->getMessage()
            ], 500);
        }
    }
}
