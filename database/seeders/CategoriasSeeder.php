<?php
// database/seeders/CategoriasSeeder.php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    public function run()
    {
        $categorias = [
            [
                'nombre' => 'Smartphones',
                'descripcion' => 'Dispositivos móviles inteligentes con tecnología avanzada en comunicación, fotografía y productividad',
            ],
            [
                'nombre' => 'Electrodomésticos',
                'descripcion' => 'Dispositivos y electrodomésticos inteligentes para automatización y comfort del hogar',
            ]
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}