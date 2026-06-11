<?php

namespace Database\Seeders;

use App\Models\Camiseta;
use App\Models\Cliente;
use App\Models\Talla;
use Illuminate\Database\Seeder;

class CamisetaSeeder extends Seeder
{
    public function run(): void
    {
        $camiseta = Camiseta::create([
            'titulo' => 'Camiseta Local 2025 - Selección Chilena',
            'club' => 'Selección Chilena',
            'pais' => 'Chile',
            'tipo' => 'Local',
            'color' => 'Rojo',
            'precio' => 45000,
            'precio_oferta' => 39990,
            'detalles' => 'Edición aniversario 2025',
            'sku' => 'SCL2025L',
        ]);

        $camiseta2 = Camiseta::create([
            'titulo' => 'Camiseta Visita 2025 - Colo Colo',
            'club' => 'Colo Colo',
            'pais' => 'Chile',
            'tipo' => 'Visita',
            'color' => 'Blanco y Negro',
            'precio' => 42000,
            'precio_oferta' => null,
            'detalles' => 'Modelo temporada 2025',
            'sku' => 'CC2025V',
        ]);

        $tallas = Talla::whereIn('nombre', ['S', 'M', 'L', 'XL'])->pluck('id');

        $camiseta->tallas()->sync($tallas);
        $camiseta2->tallas()->sync($tallas);

        $clientePreferencial = Cliente::where('nombre_comercial', '90minutos')->first();
        $clienteRegular = Cliente::where('nombre_comercial', 'tdeportes')->first();

        $clientePreferencial->camisetas()->syncWithoutDetaching([
            $camiseta->id,
            $camiseta2->id
        ]);

        $clienteRegular->camisetas()->syncWithoutDetaching([
            $camiseta->id,
            $camiseta2->id
        ]);
    }
}
