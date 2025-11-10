<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LokasiController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/lokasi",
     *      operationId="getLokasi",
     *      tags={"Lokasi"},
     *      summary="Get all lokasi",
     *      description="Get paginated list of all lokasi with search functionality",
     *      @OA\Parameter(
     *          name="per_page",
     *          description="Number of lokasi per page",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=10)
     *      ),
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by nama or alamat",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="Lantai 1")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Lokasi retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Lokasi retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="current_page", type="integer", example=1),
     *                  @OA\Property(property="per_page", type="integer", example=10),
     *                  @OA\Property(property="total", type="integer", example=18),
     *                  @OA\Property(
     *                      property="data",
     *                      type="array",
     *                      @OA\Items(
     *                          @OA\Property(property="id", type="integer", example=1),
     *                          @OA\Property(property="nama", type="string", example="Lantai 1 - Ruang Utama"),
     *                          @OA\Property(property="alamat", type="string", example="Gedung A, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat"),
     *                          @OA\Property(property="latitude", type="number", format="float", example=-6.200000),
     *                          @OA\Property(property="longitude", type="number", format="float", example=106.816666),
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
     * Display a listing of lokasi with search
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $query = Lokasi::query();

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('alamat', 'like', "%{$search}%");
                });
            }

            $lokasi = $query->orderByDesc('created_at')->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Lokasi retrieved successfully',
                'data' => $lokasi
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve lokasi: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve lokasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/lokasi/{id}",
     *      operationId="getLokasiById",
     *      tags={"Lokasi"},
     *      summary="Get lokasi by ID",
     *      description="Get a specific lokasi by ID",
     *      @OA\Parameter(
     *          name="id",
     *          description="Lokasi ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Lokasi retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Lokasi retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="nama", type="string", example="Lantai 1 - Ruang Utama"),
     *                  @OA\Property(property="alamat", type="string", example="Gedung A, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat"),
     *                  @OA\Property(property="latitude", type="number", format="float", example=-6.200000),
     *                  @OA\Property(property="longitude", type="number", format="float", example=106.816666),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Lokasi not found"
     *      )
     * )
     *
     * Display the specified lokasi
     */
    public function show(string $id): JsonResponse
    {
        try {
            $lokasi = Lokasi::findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Lokasi retrieved successfully',
                'data' => $lokasi
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lokasi not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/lokasi-admin",
     *      operationId="createLokasi",
     *      tags={"Lokasi"},
     *      summary="Create new lokasi",
     *      description="Create a new lokasi",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama","alamat","latitude","longitude"},
     *              @OA\Property(property="nama", type="string", example="Lantai 2 - Ruang IT", description="Location name"),
     *              @OA\Property(property="alamat", type="string", example="Gedung A, Lantai 2, Jl. Sudirman No. 123, Jakarta Pusat", description="Address"),
     *              @OA\Property(property="latitude", type="number", format="float", example=-6.200500, description="Latitude (-90 to 90)"),
     *              @OA\Property(property="longitude", type="number", format="float", example=106.817100, description="Longitude (-180 to 180)")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Lokasi created successfully"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed"
     *      )
     * )
     *
     * Store a newly created lokasi
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $lokasi = Lokasi::create([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Lokasi berhasil ditambahkan',
                'data' => $lokasi
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create lokasi: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan lokasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/lokasi-admin/{id}",
     *      operationId="updateLokasi",
     *      tags={"Lokasi"},
     *      summary="Update lokasi",
     *      description="Update an existing lokasi",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Lokasi ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nama","alamat","latitude","longitude"},
     *              @OA\Property(property="nama", type="string", example="Lantai 3 - Ruang Training"),
     *              @OA\Property(property="alamat", type="string", example="Gedung A, Lantai 3, Jl. Sudirman No. 123, Jakarta Pusat"),
     *              @OA\Property(property="latitude", type="number", format="float", example=-6.200900),
     *              @OA\Property(property="longitude", type="number", format="float", example=106.817500)
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Lokasi updated successfully"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Lokasi not found"
     *      )
     * )
     *
     * Update the specified lokasi
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $lokasi = Lokasi::findOrFail($id);

            $request->validate([
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $lokasi->update($request->only(['nama', 'alamat', 'latitude', 'longitude']));

            return response()->json([
                'status' => 'success',
                'message' => 'Lokasi berhasil diperbarui',
                'data' => $lokasi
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
                'message' => 'Lokasi not found or update failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/lokasi-admin/{id}",
     *      operationId="deleteLokasi",
     *      tags={"Lokasi"},
     *      summary="Delete lokasi",
     *      description="Delete a lokasi",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Lokasi ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Lokasi deleted successfully"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Lokasi not found"
     *      )
     * )
     *
     * Remove the specified lokasi
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $lokasi = Lokasi::findOrFail($id);
            $lokasiName = $lokasi->nama;
            
            $lokasi->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Lokasi '{$lokasiName}' berhasil dihapus"
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to delete lokasi: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Lokasi not found or deletion failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
