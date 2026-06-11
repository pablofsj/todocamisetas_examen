<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\Cliente;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CamisetaController extends Controller
{
    #[OA\Get(
        path: '/api/camisetas',
        summary: 'Listar todas las camisetas',
        tags: ['Camisetas'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de camisetas con sus tallas',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Camiseta'))
            )
        ]
    )]
    public function index()
    {
        return response()->json(
            Camiseta::with('tallas')->get()
        );
    }

    #[OA\Post(
        path: '/api/camisetas',
        summary: 'Crear una nueva camiseta',
        tags: ['Camisetas'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['titulo', 'club', 'pais', 'tipo', 'color', 'precio', 'sku'],
                properties: [
                    new OA\Property(property: 'titulo', type: 'string', example: 'Camiseta Local 2024/25 - PSG'),
                    new OA\Property(property: 'club', type: 'string', example: 'PSG'),
                    new OA\Property(property: 'pais', type: 'string', example: 'Francia'),
                    new OA\Property(property: 'tipo', type: 'string', example: 'Local'),
                    new OA\Property(property: 'color', type: 'string', example: 'Azul marino'),
                    new OA\Property(property: 'precio', type: 'integer', example: 89990),
                    new OA\Property(property: 'precio_oferta', type: 'integer', nullable: true, example: 79990),
                    new OA\Property(property: 'detalles', type: 'string', nullable: true, example: 'Versión fan temporada 2024/25'),
                    new OA\Property(property: 'sku', type: 'string', example: 'PSG2425L'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Camiseta creada exitosamente'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'club' => 'required|string|max:255',
            'pais' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'precio' => 'required|integer|min:0',
            'precio_oferta' => 'nullable|integer|min:0',
            'detalles' => 'nullable|string',
            'sku' => 'required|string|max:255|unique:camisetas,sku',
        ]);

        $camiseta = Camiseta::create($validated);

        return response()->json($camiseta, 201);
    }

    #[OA\Get(
        path: '/api/camisetas/{id}',
        summary: 'Obtener una camiseta por ID',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Camiseta encontrada'),
            new OA\Response(response: 404, description: 'Camiseta no encontrada')
        ]
    )]
    public function show(Camiseta $camiseta)
    {
        return response()->json(
            $camiseta->load('tallas')
        );
    }

    #[OA\Put(
        path: '/api/camisetas/{id}',
        summary: 'Actualizar una camiseta',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'titulo', type: 'string', example: 'Camiseta Visitante 2024'),
                    new OA\Property(property: 'club', type: 'string', example: 'Barcelona'),
                    new OA\Property(property: 'pais', type: 'string', example: 'España'),
                    new OA\Property(property: 'tipo', type: 'string', example: 'Visitante'),
                    new OA\Property(property: 'color', type: 'string', example: 'Azul'),
                    new OA\Property(property: 'precio', type: 'integer', example: 85000),
                    new OA\Property(property: 'precio_oferta', type: 'integer', nullable: true, example: 70000),
                    new OA\Property(property: 'detalles', type: 'string', nullable: true),
                    new OA\Property(property: 'sku', type: 'string', example: 'BAR-2024-V'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Camiseta actualizada'),
            new OA\Response(response: 404, description: 'Camiseta no encontrada'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function update(Request $request, Camiseta $camiseta)
    {
        $validated = $request->validate([
            'titulo' => 'sometimes|string|max:255',
            'club' => 'sometimes|string|max:255',
            'pais' => 'sometimes|string|max:255',
            'tipo' => 'sometimes|string|max:255',
            'color' => 'sometimes|string|max:255',
            'precio' => 'sometimes|integer|min:0',
            'precio_oferta' => 'nullable|integer|min:0',
            'detalles' => 'nullable|string',
            'sku' => 'sometimes|string|max:255|unique:camisetas,sku,' . $camiseta->id,
        ]);

        $camiseta->update($validated);

        return response()->json($camiseta);
    }

    #[OA\Delete(
        path: '/api/camisetas/{id}',
        summary: 'Eliminar una camiseta',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Camiseta eliminada correctamente'),
            new OA\Response(response: 404, description: 'Camiseta no encontrada')
        ]
    )]
    public function destroy(Camiseta $camiseta)
    {
        $camiseta->delete();

        return response()->json([
            'message' => 'Camiseta eliminada correctamente.'
        ]);
    }

    #[OA\Get(
        path: '/api/camisetas/{id}/precio-final',
        summary: 'Obtener precio final para un cliente',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'cliente_id', in: 'query', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Precio final calculado'),
            new OA\Response(response: 404, description: 'Camiseta o cliente no encontrado')
        ]
    )]
    public function precioFinal(Request $request, Camiseta $camiseta)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
        ]);

        $cliente = Cliente::findOrFail($validated['cliente_id']);
        $precioFinal = $camiseta->precio;

        if ($cliente->categoria === 'Preferencial' && $camiseta->precio_oferta !== null) {
            $precioFinal = $camiseta->precio_oferta;
        }

        return response()->json([
            'camiseta_id' => $camiseta->id,
            'titulo' => $camiseta->titulo,
            'cliente_id' => $cliente->id,
            'cliente' => $cliente->nombre_comercial,
            'categoria_cliente' => $cliente->categoria,
            'precio_base' => $camiseta->precio,
            'precio_oferta' => $camiseta->precio_oferta,
            'precio_final' => $precioFinal,
        ]);
    }

    #[OA\Post(
        path: '/api/camisetas/{id}/tallas',
        summary: 'Asignar tallas a una camiseta',
        tags: ['Camisetas'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['talla_ids'],
                properties: [
                    new OA\Property(
                        property: 'talla_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [1, 2, 3]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Tallas asociadas correctamente'),
            new OA\Response(response: 404, description: 'Camiseta no encontrada'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function asignarTallas(Request $request, Camiseta $camiseta)
    {
        $validated = $request->validate([
            'talla_ids' => 'required|array',
            'talla_ids.*' => 'exists:tallas,id',
        ]);

        $camiseta->tallas()->syncWithoutDetaching($validated['talla_ids']);

        return response()->json([
            'message' => 'Tallas asociadas correctamente a la camiseta.',
            'camiseta' => $camiseta->load('tallas')
        ]);
    }
}
