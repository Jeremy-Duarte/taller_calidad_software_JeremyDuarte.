<?php
// database/seeders/MarcasSeeder.php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcasSeeder extends Seeder
{
    public function run()
    {
        $marcas = [
            [
                'nombre' => 'Samsung',
                'descripcion' => 'Líder en tecnología móvil y electrodomésticos inteligentes, innovación en dispositivos Galaxy y línea Bespoke',
            ],
            [
                'nombre' => 'Apple',
                'descripcion' => 'Tecnología premium con ecosistema integrado, conocida por iPhone y estándares de calidad excepcionales',
            ],
            [
                'nombre' => 'Xiaomi',
                'descripcion' => 'Tecnología innovadora a precios competitivos, amplia gama de dispositivos inteligentes para hogar y móviles',
            ]
        ];

        foreach ($marcas as $marca) {
            Marca::create($marca);
        }
    }
}