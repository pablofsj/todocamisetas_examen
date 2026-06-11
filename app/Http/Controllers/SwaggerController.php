<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'TodoCamisetas API',
    description: 'API REST para gestión de camisetas'
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'Servidor local Docker'
)]
class SwaggerController extends Controller
{
    //
}
