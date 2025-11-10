<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class VendorController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/vendors",
     *      operationId="getVendors",
     *      tags={"Vendors"},
     *      summary="Get all vendors",
     *      description="Get paginated list of all vendors with search functionality",
     *      @OA\Parameter(
     *          name="per_page",
     *          description="Number of vendors per page",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=10)
     *      ),
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by vendor name",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="PT Dell")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Vendors retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Vendors retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="current_page", type="integer", example=1),
     *                  @OA\Property(property="per_page", type="integer", example=10),
     *                  @OA\Property(property="total", type="integer", example=20),
     *                  @OA\Property(
     *                      property="data",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="PT Dell Indonesia"),
     *                          @OA\Property(property="created_at", type="string", format="date-time"),
     *                          @OA\Property(property="updated_at", type="string", format="date-time")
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
     * Display a listing of vendors with search
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $query = Vendor::query();

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where('nama', 'like', "%{$search}%");
            }

            $vendors = $query->orderByDesc('created_at')->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Vendors retrieved successfully',
                'data' => $vendors
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve vendors: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve vendors',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/vendors/{id}",
     *      operationId="getVendorById",
     *      tags={"Vendors"},
     *      summary="Get vendor by ID",
     *      description="Get a specific vendor by ID",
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
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Vendor retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="nama", type="string", example="PT Dell Indonesia"),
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
     * Display the specified vendor
     */
    public function show(string $id): JsonResponse
    {
        try {
            $vendor = Vendor::findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Vendor retrieved successfully',
                'data' => $vendor
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/vendors-admin",
     *      operationId="createVendor",
     *      tags={"Vendors"},
     *      summary="Create new vendor",
     *      description="Create a new vendor",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama"},
     *              @OA\Property(property="nama", type="string", example="PT Dell Indonesia", description="Vendor name")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Vendor created successfully"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed"
     *      )
     * )
     *
     * Store a newly created vendor
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
            ]);

            $vendor = Vendor::create([
                'nama' => $request->nama,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Vendor berhasil ditambahkan',
                'data' => $vendor
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create vendor: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan vendor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/vendors-admin/{id}",
     *      operationId="updateVendor",
     *      tags={"Vendors"},
     *      summary="Update vendor",
     *      description="Update an existing vendor",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Vendor ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama"},
     *              @OA\Property(property="nama", type="string", example="PT HP Indonesia")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Vendor updated successfully"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Vendor not found"
     *      )
     * )
     *
     * Update the specified vendor
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $request->validate([
                'nama' => 'required|string|max:255',
            ]);

            $vendor->update($request->only(['nama']));

            return response()->json([
                'status' => 'success',
                'message' => 'Vendor berhasil diperbarui',
                'data' => $vendor
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor not found or update failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/vendors-admin/{id}",
     *      operationId="deleteVendor",
     *      tags={"Vendors"},
     *      summary="Delete vendor",
     *      description="Delete a vendor",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Vendor ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Vendor deleted successfully"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Vendor not found"
     *      )
     * )
     *
     * Remove the specified vendor
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $vendor = Vendor::findOrFail($id);
            $vendorName = $vendor->nama;
            
            $vendor->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Vendor '{$vendorName}' berhasil dihapus"
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to delete vendor: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor not found or deletion failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
