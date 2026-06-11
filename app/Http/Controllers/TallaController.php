<?php

namespace App\Http\Controllers;

use App\Models\Talla;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TallaController extends Controller
{
    #[OA\Get(
        path: '/api/tallas',
        summary: 'Listar todas las tallas',
        tags: ['Tallas'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de tallas',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Talla')
                )
            )
        ]
    )]
    public function index()
    {
        return response()->json(Talla::with('camisetas')->get());
    }

    #[OA\Post(
        path: '/api/tallas',
        summary: 'Crear una nueva talla',
        tags: ['Tallas'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre'],
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'XXL')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Talla creada exitosamente'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:20|unique:tallas,nombre',
        ]);

        $talla = Talla::create($validated);

        return response()->json($talla, 201);
    }

    #[OA\Get(
        path: '/api/tallas/{id}',
        summary: 'Obtener una talla por ID',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Talla encontrada'),
            new OA\Response(response: 404, description: 'Talla no encontrada')
        ]
    )]
    public function show(Talla $talla)
    {
        return response()->json($talla->load('camisetas'));
    }

    #[OA\Put(
        path: '/api/tallas/{id}',
        summary: 'Actualizar una talla',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Small')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Talla actualizada'),
            new OA\Response(response: 404, description: 'Talla no encontrada'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function update(Request $request, Talla $talla)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:20|unique:tallas,nombre,' . $talla->id,
        ]);

        $talla->update($validated);

        return response()->json($talla);
    }

    #[OA\Delete(
        path: '/api/tallas/{id}',
        summary: 'Eliminar una talla',
        tags: ['Tallas'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Talla eliminada correctamente'),
            new OA\Response(response: 404, description: 'Talla no encontrada'),
            new OA\Response(response: 409, description: 'No se puede eliminar una talla asociada a camisetas')
        ]
    )]
    public function destroy(Talla $talla)
    {
        if ($talla->camisetas()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar una talla asociada a camisetas.'
            ], 409);
        }

        $talla->delete();

        return response()->json([
            'message' => 'Talla eliminada correctamente.'
        ]);
    }
}
