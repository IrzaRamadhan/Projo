<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Arise Digital App API",
 *      description="API documentation for Arise Digital App - Account Management and FAQ System",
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
 *      description="API Endpoints for Authentication"
 * )
 *
 * @OA\Tag(
 *      name="Dashboard",
 *      description="API Endpoints for Dashboard"
 * )
 *
 * @OA\Tag(
 *      name="Account Management",
 *      description="API Endpoints for User Account Management"
 * )
 *
 * @OA\Tag(
 *      name="FAQ Bantuan",
 *      description="API Endpoints for FAQ Management"
 * )
 * 
 * @OA\Tag(
 *      name="Assets",
 *      description="API Endpoints for Asset Management"
 * )    
 */
class SwaggerController extends Controller
{
    //
}
