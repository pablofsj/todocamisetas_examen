<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Cliente',
    required: [
        'nombre_comercial',
        'rut_comercial',
        'direccion',
        'categoria',
        'contacto_nombre',
        'contacto_correo'
    ],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 3),
        new OA\Property(property: 'nombre_comercial', type: 'string', example: 'casadelhincha'),
        new OA\Property(property: 'rut_comercial', type: 'string', example: '55.222.333-3'),
        new OA\Property(property: 'direccion', type: 'string', example: 'Macul, Santiago'),
        new OA\Property(property: 'categoria', type: 'string', enum: ['Regular', 'Preferencial'], example: 'Preferencial'),
        new OA\Property(property: 'contacto_nombre', type: 'string', example: 'Alberto Mora'),
        new OA\Property(property: 'contacto_correo', type: 'string', example: 'compras@casadelhincha.cl'),
        new OA\Property(property: 'porcentaje_oferta', type: 'number', format: 'float', example: 15),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ]
)]
class Cliente extends Model
{
    protected $fillable = [
        'nombre_comercial',
        'rut_comercial',
        'direccion',
        'categoria',
        'contacto_nombre',
        'contacto_correo',
        'porcentaje_oferta',
    ];

    public function camisetas()
    {
        return $this->belongsToMany(Camiseta::class, 'cliente_camiseta');
    }
}
