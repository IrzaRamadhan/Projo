<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeraturanRisiko;
use App\Models\RisikoPemangkuKebijakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RiskInformationController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/risk-information",
     *      operationId="getRiskInformation",
     *      tags={"Risk Information"},
     *      summary="Get risk information overview",
     *      description="Get all risk regulations and stakeholders",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Risk information retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Risk information retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="peraturan",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama_peraturan", type="string", example="Peraturan Gubernur No. 1 Tahun 2023"),
     *                          @OA\Property(property="amanat", type="string", example="Amanat peraturan mengenai manajemen risiko"),
     *                          @OA\Property(property="created_by", type="integer", example=1),
     *                          @OA\Property(property="created_at", type="string", format="date-time"),
     *                          @OA\Property(property="updated_at", type="string", format="date-time")
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="stakeholders",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="John Doe"),
     *                          @OA\Property(property="jabatan", type="string", example="Kepala Bagian"),
     *                          @OA\Property(property="unit_organisasi", type="string", example="Bagian IT"),
     *                          @OA\Property(property="peran", type="string", example="Pemilik Risiko", enum={"Pemilik Risiko", "Pengelola Risiko", "Tim Manajemen Risiko", "Auditor Internal"}),
     *                          @OA\Property(property="email", type="string", example="john@example.com"),
     *                          @OA\Property(property="telepon", type="string", example="08123456789"),
     *                          @OA\Property(property="tanggung_jawab", type="string", example="Bertanggung jawab terhadap identifikasi risiko"),
     *                          @OA\Property(property="is_active", type="boolean", example=true)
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
            $peraturan = PeraturanRisiko::with('creator')->orderBy('created_at', 'desc')->get();
            $stakeholders = RisikoPemangkuKebijakan::where('is_active', true)->orderBy('peran')->orderBy('nama')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk information retrieved successfully',
                'data' => [
                    'peraturan' => $peraturan,
                    'stakeholders' => $stakeholders
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve risk information: ' . $e->getMessage()
            ], 500);
        }
    }

    // PERATURAN RISIKO CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-information/peraturan",
     *      operationId="getRiskInformationPeraturan",
     *      tags={"Risk Information - Peraturan"},
     *      summary="Get all risk regulations",
     *      description="Get list of all risk regulations",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Risk regulations retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Risk regulations retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama_peraturan", type="string", example="Peraturan Gubernur No. 1 Tahun 2023"),
     *                      @OA\Property(property="amanat", type="string", example="Amanat peraturan mengenai manajemen risiko")
     *                  )
     *              )
     *          )
     *      )
     * )
     */
    public function getPeraturan()
    {
        try {
            $peraturan = PeraturanRisiko::with('creator')->orderBy('created_at', 'desc')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk regulations retrieved successfully',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve risk regulations: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-information/peraturan",
     *      operationId="createRiskInformationPeraturan",
     *      tags={"Risk Information - Peraturan"},
     *      summary="Create new risk regulation",
     *      description="Create a new risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama_peraturan"},
     *              @OA\Property(property="nama_peraturan", type="string", example="Peraturan Gubernur No. 1 Tahun 2023"),
     *              @OA\Property(property="amanat", type="string", example="Amanat peraturan mengenai manajemen risiko")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Risk regulation created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Risk regulation created successfully"),
     *              @OA\Property(property="data", type="object")
     *          )
     *      ),
     *      @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function storePeraturan(Request $request)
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
            $peraturan->load('creator');

            return response()->json([
                'status' => 'success',
                'message' => 'Risk regulation created successfully',
                'data' => $peraturan
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create risk regulation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-information/peraturan/{id}",
     *      operationId="showRiskInformationPeraturan",
     *      tags={"Risk Information - Peraturan"},
     *      summary="Get specific risk regulation",
     *      description="Get details of a specific risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Risk regulation ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="Success"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function showPeraturan($id)
    {
        try {
            $peraturan = PeraturanRisiko::with('creator')->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Risk regulation retrieved successfully',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Risk regulation not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-information/peraturan/{id}",
     *      operationId="updateRiskInformationPeraturan",
     *      tags={"Risk Information - Peraturan"},
     *      summary="Update risk regulation",
     *      description="Update a specific risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Risk regulation ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nama_peraturan", type="string"),
     *              @OA\Property(property="amanat", type="string")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Updated successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function updatePeraturan(Request $request, $id)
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
            $peraturan->load('creator');

            return response()->json([
                'status' => 'success',
                'message' => 'Risk regulation updated successfully',
                'data' => $peraturan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update risk regulation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-information/peraturan/{id}",
     *      operationId="deleteRiskInformationPeraturan",
     *      tags={"Risk Information - Peraturan"},
     *      summary="Delete risk regulation",
     *      description="Delete a specific risk regulation",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Risk regulation ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="Deleted successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroyPeraturan($id)
    {
        try {
            $peraturan = PeraturanRisiko::findOrFail($id);
            $peraturanName = $peraturan->nama_peraturan;
            $peraturan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Risk regulation "' . $peraturanName . '" deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete risk regulation: ' . $e->getMessage()
            ], 500);
        }
    }

    // STAKEHOLDER CRUD

    /**
     * @OA\Get(
     *      path="/api/risk-information/stakeholders",
     *      operationId="getStakeholders",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Get all risk stakeholders",
     *      description="Get list of all risk stakeholders",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="is_active",
     *          description="Filter by active status",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="boolean")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Stakeholders retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Stakeholders retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="nama", type="string", example="John Doe"),
     *                      @OA\Property(property="jabatan", type="string", example="Kepala Bagian"),
     *                      @OA\Property(property="peran", type="string", example="Pemilik Risiko")
     *                  )
     *              )
     *          )
     *      )
     * )
     */
    public function getStakeholders(Request $request)
    {
        try {
            $query = RisikoPemangkuKebijakan::query();

            // Filter by active status if specified
            if ($request->has('is_active')) {
                $query->where('is_active', $request->boolean('is_active'));
            }

            $stakeholders = $query->orderBy('peran')->orderBy('nama')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Stakeholders retrieved successfully',
                'data' => $stakeholders
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve stakeholders: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/risk-information/stakeholders",
     *      operationId="createStakeholder",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Create new risk stakeholder",
     *      description="Create a new risk stakeholder",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama", "peran"},
     *              @OA\Property(property="nama", type="string", example="John Doe"),
     *              @OA\Property(property="jabatan", type="string", example="Kepala Bagian"),
     *              @OA\Property(property="unit_organisasi", type="string", example="Bagian IT"),
     *              @OA\Property(property="peran", type="string", example="Pemilik Risiko", enum={"Pemilik Risiko", "Pengelola Risiko", "Tim Manajemen Risiko", "Auditor Internal"}),
     *              @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *              @OA\Property(property="telepon", type="string", example="08123456789"),
     *              @OA\Property(property="tanggung_jawab", type="string", example="Bertanggung jawab terhadap identifikasi risiko"),
     *              @OA\Property(property="is_active", type="boolean", example=true)
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Stakeholder created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Stakeholder created successfully"),
     *              @OA\Property(property="data", type="object")
     *          )
     *      ),
     *      @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function storeStakeholder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'unit_organisasi' => 'nullable|string|max:255',
            'peran' => 'required|in:Pemilik Risiko,Pengelola Risiko,Tim Manajemen Risiko,Auditor Internal',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'tanggung_jawab' => 'nullable|string',
            'is_active' => 'boolean',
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
            $data['is_active'] = $request->boolean('is_active', true);

            $stakeholder = RisikoPemangkuKebijakan::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Stakeholder created successfully',
                'data' => $stakeholder
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create stakeholder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-information/stakeholders/{id}",
     *      operationId="showStakeholder",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Get specific stakeholder",
     *      description="Get details of a specific stakeholder",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Stakeholder ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="Success"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function showStakeholder($id)
    {
        try {
            $stakeholder = RisikoPemangkuKebijakan::findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Stakeholder retrieved successfully',
                'data' => $stakeholder
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stakeholder not found'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/risk-information/stakeholders/{id}",
     *      operationId="updateStakeholder",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Update stakeholder",
     *      description="Update a specific stakeholder",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Stakeholder ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nama", type="string"),
     *              @OA\Property(property="jabatan", type="string"),
     *              @OA\Property(property="unit_organisasi", type="string"),
     *              @OA\Property(property="peran", type="string", enum={"Pemilik Risiko", "Pengelola Risiko", "Tim Manajemen Risiko", "Auditor Internal"}),
     *              @OA\Property(property="email", type="string", format="email"),
     *              @OA\Property(property="telepon", type="string"),
     *              @OA\Property(property="tanggung_jawab", type="string"),
     *              @OA\Property(property="is_active", type="boolean")
     *          )
     *      ),
     *      @OA\Response(response=200, description="Updated successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function updateStakeholder(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'unit_organisasi' => 'nullable|string|max:255',
            'peran' => 'required|in:Pemilik Risiko,Pengelola Risiko,Tim Manajemen Risiko,Auditor Internal',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'tanggung_jawab' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $stakeholder = RisikoPemangkuKebijakan::findOrFail($id);

            $data = $validator->validated();
            $data['updated_by'] = Auth::id();
            $data['is_active'] = $request->boolean('is_active', $stakeholder->is_active);

            $stakeholder->update($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Stakeholder updated successfully',
                'data' => $stakeholder
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update stakeholder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/risk-information/stakeholders/{id}",
     *      operationId="deleteStakeholder",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Delete stakeholder",
     *      description="Delete a specific stakeholder",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Stakeholder ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="Deleted successfully"),
     *      @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroyStakeholder($id)
    {
        try {
            $stakeholder = RisikoPemangkuKebijakan::findOrFail($id);
            $stakeholderName = $stakeholder->nama;
            $stakeholder->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Stakeholder "' . $stakeholderName . '" deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete stakeholder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/risk-information/stakeholder-roles",
     *      operationId="getStakeholderRoles",
     *      tags={"Risk Information - Stakeholders"},
     *      summary="Get available stakeholder roles",
     *      description="Get list of available stakeholder roles for dropdowns",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Roles retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Stakeholder roles retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(type="string", example="Pemilik Risiko")
     *              )
     *          )
     *      )
     * )
     */
    public function getStakeholderRoles()
    {
        $roles = ['Pemilik Risiko', 'Pengelola Risiko', 'Tim Manajemen Risiko', 'Auditor Internal'];

        return response()->json([
            'status' => 'success',
            'message' => 'Stakeholder roles retrieved successfully',
            'data' => $roles
        ], 200);
    }
}
