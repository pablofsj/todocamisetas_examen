<?php

namespace Database\Seeders;

use App\Models\Talla;
use Illuminate\Database\Seeder;

class TallaSeeder extends Seeder
{
    public function run(): void
    {
        $tallas = ['S', 'M', 'L', 'XL'];

        foreach ($tallas as $talla) {
            Talla::create([
                'nombre' => $talla
            ]);
        }
    }
}
