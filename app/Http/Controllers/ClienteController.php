<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: '/api/clientes',
        summary: 'Listar todos los clientes',
        tags: ['Clientes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de clientes',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Cliente')
                )
            )
        ]
    )]
    public function index()
    {
        return response()->json(Cliente::all());
    }

    #[OA\Post(
        path: '/api/clientes',
        summary: 'Crear un nuevo cliente',
        tags: ['Clientes'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    'nombre_comercial',
                    'rut_comercial',
                    'direccion',
                    'categoria',
                    'contacto_nombre',
                    'contacto_correo'
                ],
                properties: [
                    new OA\Property(property: 'nombre_comercial', type: 'string', example: 'casadelhincha'),
                    new OA\Property(property: 'rut_comercial', type: 'string', example: '55.222.333-3'),
                    new OA\Property(property: 'direccion', type: 'string', example: 'Macul, Santiago'),
                    new OA\Property(property: 'categoria', type: 'string', enum: ['Regular', 'Preferencial'], example: 'Preferencial'),
                    new OA\Property(property: 'contacto_nombre', type: 'string', example: 'Alberto Mora'),
                    new OA\Property(property: 'contacto_correo', type: 'string', example: 'compras@casadelhincha.cl'),
                    new OA\Property(property: 'porcentaje_oferta', type: 'number', format: 'float', example: 15),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Cliente creado exitosamente'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_comercial' => 'required|string|max:255',
            'rut_comercial' => 'required|string|unique:clientes,rut_comercial',
            'direccion' => 'required|string|max:255',
            'categoria' => 'required|in:Regular,Preferencial',
            'contacto_nombre' => 'required|string|max:255',
            'contacto_correo' => 'required|email|max:255',
            'porcentaje_oferta' => 'nullable|numeric|min:0|max:100',
        ]);

        $cliente = Cliente::create($validated);

        return response()->json($cliente, 201);
    }

    #[OA\Get(
        path: '/api/clientes/{id}',
        summary: 'Obtener un cliente por ID',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente encontrado'),
            new OA\Response(response: 404, description: 'Cliente no encontrado')
        ]
    )]
    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    #[OA\Put(
        path: '/api/clientes/{id}',
        summary: 'Actualizar un cliente',
        tags: ['Clientes'],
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
                    new OA\Property(property: 'nombre_comercial', type: 'string', example: '90minutos Actualizado'),
                    new OA\Property(property: 'rut_comercial', type: 'string', example: '76.111.222-3'),
                    new OA\Property(property: 'direccion', type: 'string', example: 'Las Condes, Santiago'),
                    new OA\Property(property: 'categoria', type: 'string', enum: ['Regular', 'Preferencial'], example: 'Preferencial'),
                    new OA\Property(property: 'contacto_nombre', type: 'string', example: 'Carlos Soto'),
                    new OA\Property(property: 'contacto_correo', type: 'string', example: 'compras@90minutos.cl'),
                    new OA\Property(property: 'porcentaje_oferta', type: 'number', format: 'float', example: 15),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Cliente actualizado'),
            new OA\Response(response: 404, description: 'Cliente no encontrado'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombre_comercial' => 'sometimes|string|max:255',
            'rut_comercial' => 'sometimes|string|unique:clientes,rut_comercial,' . $cliente->id,
            'direccion' => 'sometimes|string|max:255',
            'categoria' => 'sometimes|in:Regular,Preferencial',
            'contacto_nombre' => 'sometimes|string|max:255',
            'contacto_correo' => 'sometimes|email|max:255',
            'porcentaje_oferta' => 'sometimes|numeric|min:0|max:100',
        ]);

        $cliente->update($validated);

        return response()->json($cliente);
    }

    #[OA\Delete(
        path: '/api/clientes/{id}',
        summary: 'Eliminar un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente eliminado correctamente'),
            new OA\Response(response: 404, description: 'Cliente no encontrado'),
            new OA\Response(response: 409, description: 'No se puede eliminar un cliente con camisetas asociadas')
        ]
    )]
    public function destroy(Cliente $cliente)
    {
        if ($cliente->camisetas()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar un cliente con camisetas asociadas.'
            ], 409);
        }

        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado correctamente.'
        ]);
    }

    #[OA\Get(
        path: '/api/clientes/{id}/camisetas',
        summary: 'Listar camisetas asociadas a un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente con camisetas asociadas'),
            new OA\Response(response: 404, description: 'Cliente no encontrado')
        ]
    )]
    public function camisetas(Cliente $cliente)
    {
        return response()->json(
            $cliente->load('camisetas.tallas')
        );
    }

    #[OA\Post(
        path: '/api/clientes/{id}/camisetas',
        summary: 'Asignar camisetas a un cliente',
        tags: ['Clientes'],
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
                required: ['camiseta_ids'],
                properties: [
                    new OA\Property(
                        property: 'camiseta_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [3]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Camisetas asociadas correctamente'),
            new OA\Response(response: 404, description: 'Cliente no encontrado'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function asignarCamisetas(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'camiseta_ids' => 'required|array',
            'camiseta_ids.*' => 'exists:camisetas,id',
        ]);

        $cliente->camisetas()->syncWithoutDetaching($validated['camiseta_ids']);

        return response()->json([
            'message' => 'Camisetas asociadas correctamente al cliente.',
            'cliente' => $cliente->load('camisetas')
        ]);
    }
}
