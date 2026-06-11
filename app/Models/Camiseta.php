<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Camiseta',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 3),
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
)]
class Camiseta extends Model
{
    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'precio_oferta',
        'detalles',
        'sku',
    ];

    public function tallas()
    {
        return $this->belongsToMany(Talla::class, 'camiseta_talla');
    }

    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'cliente_camiseta');
    }
}
