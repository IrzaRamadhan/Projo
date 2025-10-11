<?php

namespace App\Http\Controllers\Api;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="User",
 *     description="User model - Based on UserSeeder data",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Diskominfo User"),
 *     @OA\Property(property="username", type="string", example="diskominfo"),
 *     @OA\Property(property="email", type="string", format="email", example="diskominfo@example.com"),
 *     @OA\Property(property="status", type="string", example="Active"),
 *     @OA\Property(property="role_id", type="integer", example=1),
 *     @OA\Property(property="created_at", type="string", format="datetime", example="2024-01-01T00:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="datetime", example="2024-01-01T00:00:00Z"),
 *     @OA\Property(
 *         property="role",
 *         ref="#/components/schemas/Role"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="Role",
 *     type="object",
 *     title="Role",
 *     description="Role model - Based on RoleSeeder: diskominfo, opd, verificator, auditor",
 *     @OA\Property(property="id", type="integer", example=1, description="1=diskominfo, 2=opd, 3=verificator, 4=auditor"),
 *     @OA\Property(property="name", type="string", example="diskominfo", description="Available roles from seeder: diskominfo, opd, verificator, auditor"),
 *     @OA\Property(property="created_at", type="string", format="datetime", example="2024-01-01T00:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="datetime", example="2024-01-01T00:00:00Z")
 * )
 * 
 * @OA\Schema(
 *     schema="FaqBantuan",
 *     type="object",
 *     title="FAQ Bantuan",
 *     description="FAQ Bantuan model - Based on FaqBantuanSeeder (10 entries with faker data)",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="judul", type="string", example="Bagaimana cara mengakses dashboard sesuai role?", description="Generated from faker sentence"),
 *     @OA\Property(property="jawaban", type="string", example="Dashboard akan menampilkan menu yang sesuai dengan role Anda. Role diskominfo memiliki akses penuh, role opd terbatas pada modul tertentu, role verificator dapat melakukan verifikasi, dan role auditor dapat mengaudit sistem.", description="Generated from faker paragraphs"),
 *     @OA\Property(property="role_id", type="integer", example=1, description="Random role ID 1-4 from seeder"),
 *     @OA\Property(property="created_at", type="string", format="datetime", example="2024-01-01T00:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="datetime", example="2024-01-01T00:00:00Z"),
 *     @OA\Property(
 *         property="role",
 *         ref="#/components/schemas/Role"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="ApiResponse",
 *     type="object",
 *     title="API Response",
 *     description="Standard API response format",
 *     @OA\Property(property="status", type="string", example="success", enum={"success", "error"}),
 *     @OA\Property(property="message", type="string", example="Operation completed successfully"),
 *     @OA\Property(property="data", type="object", description="Response data")
 * )
 * 
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     type="object",
 *     title="Error Response",
 *     description="Standard error response format",
 *     @OA\Property(property="status", type="string", example="error"),
 *     @OA\Property(property="message", type="string", example="Error description"),
 *     @OA\Property(property="error", type="string", example="Detailed error message"),
 *     @OA\Property(
 *         property="errors",
 *         type="object",
 *         description="Validation errors",
 *         @OA\AdditionalProperties(
 *             type="array",
 *             @OA\Items(type="string")
 *         )
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="PaginatedResponse",
 *     type="object",
 *     title="Paginated Response",
 *     description="Paginated data response",
 *     @OA\Property(property="current_page", type="integer", example=1),
 *     @OA\Property(property="data", type="array", @OA\Items(type="object")),
 *     @OA\Property(property="first_page_url", type="string", example="http://localhost:8000/api/users?page=1"),
 *     @OA\Property(property="from", type="integer", example=1),
 *     @OA\Property(property="last_page", type="integer", example=5),
 *     @OA\Property(property="last_page_url", type="string", example="http://localhost:8000/api/users?page=5"),
 *     @OA\Property(property="next_page_url", type="string", example="http://localhost:8000/api/users?page=2"),
 *     @OA\Property(property="path", type="string", example="http://localhost:8000/api/users"),
 *     @OA\Property(property="per_page", type="integer", example=10),
 *     @OA\Property(property="prev_page_url", type="string", example=null),
 *     @OA\Property(property="to", type="integer", example=10),
 *     @OA\Property(property="total", type="integer", example=50)
 * )
 */
class ApiSchemas
{
    // This class is just for OpenAPI schema definitions
}