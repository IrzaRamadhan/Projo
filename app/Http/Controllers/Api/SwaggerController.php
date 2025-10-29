<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Arise Digital App API",
 *      description="API documentation for Arise Digital App - Comprehensive Asset Management System with Account Management and FAQ",
 *      @OA\Contact(
 *          email="admin@arisedigital.com"
 *      ),
 *      @OA\License(
 *          name="Apache 2.0",
 *          url="http://www.apache.org/licenses/LICENSE-2.0.html"
 *      )
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *      securityScheme="bearerAuth",
 *      type="http",
 *      scheme="bearer",
 *      bearerFormat="JWT",
 *      description="JWT Authorization header using the Bearer scheme. Example: 'Authorization: Bearer {token}'"
 * )
 *
 * @OA\Tag(
 *      name="Authentication",
 *      description="API Endpoints for Authentication - Login, Logout, Refresh Token, and User Profile"
 * )
 *
 * @OA\Tag(
 *      name="Dashboard",
 *      description="API Endpoints for Dashboard - Statistics and User Information"
 * )
 *
 * @OA\Tag(
 *      name="Account Management",
 *      description="API Endpoints for User Account Management - CRUD Operations for Users"
 * )
 *
 * @OA\Tag(
 *      name="FAQ Bantuan",
 *      description="API Endpoints for FAQ Management - Help and Support Information"
 * )
 * 
 * @OA\Tag(
 *      name="Assets",
 *      description="API Endpoints for Asset Management - Complete CRUD Operations for IT and Non-IT Assets with Approval Workflow"
 * )
 *
 * @OA\Tag(
 *      name="Roles",
 *      description="API Endpoints for Role Information - Get Available User Roles"
 * )
 *
 * @OA\Tag(
 *      name="Vendors",
 *      description="API Endpoints for Vendor Management - CRUD Operations for Asset Vendors"
 * )
 *
 * @OA\Tag(
 *      name="Lokasi",
 *      description="API Endpoints for Location Management - CRUD Operations for Asset Locations"
 * )
 *
 * @OA\Tag(
 *      name="Sub Kategori",
 *      description="API Endpoints for Sub Category Management - Asset Subcategories (TI/Non-TI)"
 * )
 *
 * @OA\Tag(
 *      name="Dinas",
 *      description="API Endpoints for Department Information - Government Departments/Agencies"
 * )
 *
 * @OA\Tag(
 *      name="Unit Kerja",
 *      description="API Endpoints for Work Unit Information - Organizational Work Units"
 * )
 */
class SwaggerController extends Controller
{
    //
}
