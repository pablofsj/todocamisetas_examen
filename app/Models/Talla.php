<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Talla',
    required: ['nombre'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 5),
        new OA\Property(property: 'nombre', type: 'string', example: 'XXL'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ]
)]
class Talla extends Model
{
    protected $fillable = [
        'nombre',
    ];

    public function camisetas()
    {
        return $this->belongsToMany(Camiseta::class, 'camiseta_talla');
    }
}
