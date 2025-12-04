<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqBantuan;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class FaqBantuanController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/faq-bantuan",
     *      operationId="getFaqs",
     *      tags={"FAQ Bantuan"},
     *      summary="Get all FAQ entries",
     *      description="Get paginated list of all FAQ entries with their roles and search functionality",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="per_page",
     *          description="Number of FAQs per page",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=10)
     *      ),
     *      @OA\Parameter(
     *          name="search",
     *          description="Search by title (pertanyaan) or content (jawaban)",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="login")
     *      ),
     *      @OA\Parameter(
     *          name="kategori",
     *          description="Filter by FAQ category",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="string", example="Akun", enum={"Umum","Akun","Asset","SDM","Risiko","Teknis"})
     *      ),
     *      @OA\Parameter(
     *          name="role_id",
     *          description="Filter by role ID",
     *          required=false,
     *          in="query",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="FAQ entries retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="FAQ entries retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="object",
     *                  @OA\Property(
     *                      property="faqs",
     *                      allOf={
     *                          @OA\Schema(ref="#/components/schemas/PaginatedResponse"),
     *                          @OA\Schema(
     *                              @OA\Property(
     *                                  property="data",
     *                                  type="array",
     *                                  @OA\Items(ref="#/components/schemas/FaqBantuan")
     *                              )
     *                          )
     *                      }
     *                  )
     *              )
     *          )
     *      )
     * )
     *
     * Display a listing of FAQ entries
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $query = FaqBantuan::with('role');

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('pertanyaan', 'like', "%{$search}%")
                        ->orWhere('jawaban', 'like', "%{$search}%");
                });
            }

            // Filter by kategori
            if ($request->filled('kategori')) {
                $query->where('kategori', $request->get('kategori'));
            }

            // Filter by role_id
            if ($request->filled('role_id')) {
                $query->where('role_id', $request->get('role_id'));
            }

            $data = $query->paginate($perPage);
            $roles = Role::all();

            return response()->json([
                'status' => 'success',
                'message' => 'FAQ entries retrieved successfully',
                'data' => [
                    'faqs' => $data,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve FAQ entries',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/faq-bantuan/{id}",
     *      operationId="getFaqDetail",
     *      tags={"FAQ Bantuan"},
     *      summary="Get specific FAQ entry details",
     *      description="Returns detailed information for a specific FAQ entry",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="FAQ ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="FAQ entry retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="FAQ entry retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  ref="#/components/schemas/FaqBantuan"
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="FAQ entry not found",
     *          @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *      )
     * )
     *
     * Display the specified FAQ entry
     */
    public function show($id)
    {
        try {
            $data = FaqBantuan::with('role')->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'FAQ entry retrieved successfully',
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'FAQ entry not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *      path="/api/faq-bantuan",
     *      operationId="createFaq",
     *      tags={"FAQ Bantuan"},
     *      summary="Create new FAQ entry",
     *      description="Create a new FAQ entry",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"pertanyaan","jawaban","kategori"},
     *              @OA\Property(property="pertanyaan", type="string", example="Bagaimana cara login ke sistem?", description="FAQ title/question"),
     *              @OA\Property(property="jawaban", type="string", example="Untuk login, silakan gunakan email dan password yang telah diberikan. Email tersedia: diskominfo@example.com, opd@example.com, verificator@example.com, auditor@example.com dengan password: 'password'", description="FAQ answer/content"),
     *              @OA\Property(property="kategori", type="string", example="Akun", description="FAQ category", enum={"Umum","Akun","Asset","SDM","Risiko","Teknis"}),
     *              @OA\Property(property="role_id", type="integer", example=1, description="Target role ID (optional)"),
     *              @OA\Property(property="urutan", type="integer", example=1, description="Display order (optional)")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="FAQ entry created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="FAQ Bantuan berhasil ditambahkan"),
     *              @OA\Property(property="data", ref="#/components/schemas/FaqBantuan")
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *      )
     * )
     *
     * Store a newly created FAQ entry
     */
    public function store(Request $request)
    {
        try {
            // Validate and store the new FAQ entry
            $request->validate([
                'pertanyaan' => 'required|string|max:255',
                'jawaban' => 'required|string|min:10',
                // 'kategori' => 'required|string|in:Umum,Akun,Asset,SDM,Risiko,Teknis',
                'role_id' => 'nullable|exists:roles,id',
                'urutan' => 'nullable|integer|min:0'
            ]);

            // Debug: Log the request data to check CKEditor content
            Log::info('FAQ Store Request Data:', [
                'pertanyaan' => $request->pertanyaan,
                'jawaban' => $request->jawaban,
                'jawaban_length' => strlen($request->jawaban),
                // 'kategori' => $request->kategori,
                'urutan' => $request->urutan
            ]);

            $faq = FaqBantuan::create([
                'pertanyaan' => $request->pertanyaan,
                'jawaban' => $request->jawaban,
                // 'kategori' => $request->kategori,
                'role_id' => $request->role_id,
                'urutan' => $request->urutan ?? 0
            ]);

            // Load the role relationship for response
            $faq->load('role');

            Log::info('FAQ Created Successfully:', ['id' => $faq->id]);

            return response()->json([
                'status' => 'success',
                'message' => 'FAQ Bantuan berhasil ditambahkan',
                'data' => $faq
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('FAQ Store Error:', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan FAQ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *      path="/api/faq-bantuan/{id}",
     *      operationId="updateFaq",
     *      tags={"FAQ Bantuan"},
     *      summary="Update existing FAQ entry",
     *      description="Update a specific FAQ entry content and role assignment",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="FAQ ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"pertanyaan","jawaban","kategori"},
     *              @OA\Property(property="pertanyaan", type="string", example="Bagaimana cara reset password?", description="Updated FAQ title/question"),
     *              @OA\Property(property="jawaban", type="string", example="Untuk melakukan reset password, silakan hubungi administrator sistem melalui email support@example.com.", description="Updated FAQ answer/content"),
     *              @OA\Property(property="kategori", type="string", example="Akun", description="FAQ category", enum={"Umum","Akun","Asset","SDM","Risiko","Teknis"}),
     *              @OA\Property(property="role_id", type="integer", example=2, description="Target role ID (optional)"),
     *              @OA\Property(property="urutan", type="integer", example=2, description="Display order (optional)")
     *          ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="FAQ entry updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="FAQ Bantuan berhasil diperbarui"),
     *              @OA\Property(property="data", ref="#/components/schemas/FaqBantuan")
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation failed",
     *          @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="FAQ entry not found",
     *          @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *      )
     * )
     *
     * Update the specified FAQ entry
     */
    public function update(Request $request, $id)
    {
        try {
            // Validate and update the FAQ entry
            $request->validate([
                'pertanyaan' => 'required|string|max:255',
                'jawaban' => 'required|string',
                // 'kategori' => 'required|string|in:Umum,Akun,Asset,SDM,Risiko,Teknis',
                'role_id' => 'nullable|exists:roles,id',
                'urutan' => 'nullable|integer|min:0'
            ]);

            $faq = FaqBantuan::findOrFail($id);
            $faq->update($request->only(['pertanyaan', 'jawaban', 'role_id', 'urutan']));

            // Load the role relationship for response
            $faq->load('role');

            return response()->json([
                'status' => 'success',
                'message' => 'FAQ Bantuan berhasil diperbarui',
                'data' => $faq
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
                'message' => 'FAQ entry not found or update failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/faq-bantuan/{id}",
     *      operationId="deleteFaq",
     *      tags={"FAQ Bantuan"},
     *      summary="Delete FAQ entry",
     *      description="Delete an existing FAQ entry",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="FAQ ID",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer", example=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="FAQ entry deleted successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="FAQ berhasil dihapus")
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="FAQ entry not found",
     *          @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *      )
     * )
     *
     * Remove the specified FAQ entry
     */
    public function destroy($id)
    {
        try {
            $faq = FaqBantuan::findOrFail($id);
            $faqTitle = $faq->pertanyaan;

            $faq->delete();

            Log::info('FAQ Deleted Successfully:', [
                'id' => $id,
                'title' => $faqTitle
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'FAQ "' . $faqTitle . '" berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            Log::error('FAQ Delete Error:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'FAQ entry not found or deletion failed',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Get(
     *      path="/api/faq-bantuan/roles",
     *      operationId="getFaqRoles",
     *      tags={"FAQ Bantuan"},
     *      summary="Get all roles for FAQ assignment",
     *      description="Get list of all available roles that FAQ can be assigned to",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Roles retrieved successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="success"),
     *              @OA\Property(property="message", type="string", example="Roles retrieved successfully"),
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="diskominfo"),
     *                      @OA\Property(property="description", type="string", example="Administrator role", nullable=true)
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
     * Get all roles for FAQ creation/editing
     */
    public function getRoles()
    {
        try {
            $roles = Role::all();

            return response()->json([
                'status' => 'success',
                'message' => 'Roles retrieved successfully',
                'data' => $roles
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
