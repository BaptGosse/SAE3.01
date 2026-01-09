<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

/**
 * OpenAPI documentation controller.
 *
 * This controller serves as a container for OpenAPI documentation attributes
 * that define the API specification, server configuration, and security schemes.
 * It does not contain any actual route handlers - its purpose is solely to
 * provide metadata for API documentation generation tools like Swagger/OpenAPI.
 */
#[OA\Info(
    version: '1.0.0',
    title: 'Raid Management API',
    description: 'API for managing raids, races, teams, and user participation'
)]
// This attribute specifies the server URL for the API.
// - url: The base URL for all API endpoints.
// - description: A description of the server.
#[OA\Server(
    url: '/api',
    description: 'API Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Laravel Sanctum authentication token'
)]
class OpenApiController extends Controller {}
