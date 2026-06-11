<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::create([
            'nombre_comercial' => '90minutos',
            'rut_comercial' => '76.111.222-3',
            'direccion' => 'Providencia, Santiago',
            'categoria' => 'Preferencial',
            'contacto_nombre' => 'Carlos Soto',
            'contacto_correo' => 'compras@90minutos.cl',
            'porcentaje_oferta' => 10,
        ]);

        Cliente::create([
            'nombre_comercial' => 'tdeportes',
            'rut_comercial' => '77.333.444-5',
            'direccion' => 'Viña del Mar, Valparaíso',
            'categoria' => 'Regular',
            'contacto_nombre' => 'María Rojas',
            'contacto_correo' => 'compras@tdeportes.cl',
            'porcentaje_oferta' => 0,
        ]);
    }
}
