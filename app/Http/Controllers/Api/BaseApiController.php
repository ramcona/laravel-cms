<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Employee API Documentation",
 *      description="API Documentation for Employee Mobile Application",
 *      @OA\Contact(
 *          email="support@example.com"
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
 *     type="http",
 *     description="Bearer token authentication",
 *     name="sanctum",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="Bearer",
 *     securityScheme="sanctum"
 * )
 */
class BaseApiController extends Controller
{
    //
}
