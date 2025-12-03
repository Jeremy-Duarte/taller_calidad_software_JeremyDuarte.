<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Marca;
use App\Models\Categoria;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    public function run()
    {
        $this->crearProductosCelulares();
        $this->crearProductosHogar();
    }

    private function crearProductosCelulares(): void
    {
        $categoriaCelulares = Categoria::where('nombre', 'Smartphones')->first();
        
        $productosCelulares = [
            $this->crearProductoSamsung($categoriaCelulares->id_categoria, [
                'referencia' => 'SM-S928BZASEUC',
                'nombre_producto' => 'Samsung Galaxy S25 Ultra',
                'altura' => 16.5,
                'largo' => 7.8,
                'ancho' => 0.8,
                'consumo_electrico' => 0.8,
                'color' => 'Titanio Negro',
                'descripcion' => 'Flagship con cámara de 200MP, S-Pen, Snapdragon 8 Gen 4, 12GB RAM, 512GB almacenamiento',
                'precio' => 1299.99,
                'moneda' => 'USD',
                'stock' => 25,
            ]),
            $this->crearProductoSamsung($categoriaCelulares->id_categoria, [
                'referencia' => 'SM-A546EZASEUC',
                'nombre_producto' => 'Samsung Galaxy A55 5G',
                'altura' => 15.8,
                'largo' => 7.6,
                'ancho' => 0.8,
                'consumo_electrico' => 0.6,
                'color' => 'Azul Awesome',
                'descripcion' => 'Gama media con Exynos 1480, 8GB RAM, 256GB, cámara triple 50MP',
                'precio' => 449.99,
                'moneda' => 'USD',
                'stock' => 50,
            ]),
            $this->crearProductoSamsung($categoriaCelulares->id_categoria, [
                'referencia' => 'SM-F956BZKEUEU',
                'nombre_producto' => 'Samsung Galaxy Z Fold6',
                'altura' => 15.9,
                'largo' => 6.9,
                'ancho' => 1.3,
                'consumo_electrico' => 0.9,
                'color' => 'Phantom Black',
                'descripcion' => 'Smartphone plegable con pantalla 7.6", Snapdragon 8 Gen 3, 12GB RAM, 512GB',
                'precio' => 1799.99,
                'moneda' => 'USD',
                'stock' => 15,
            ]),
            $this->crearProductoApple($categoriaCelulares->id_categoria, [
                'referencia' => 'MLXY3BZ/A',
                'nombre_producto' => 'iPhone 16 Pro',
                'altura' => 14.7,
                'largo' => 7.1,
                'ancho' => 0.8,
                'consumo_electrico' => 0.7,
                'color' => 'Titanio Natural',
                'descripcion' => 'Chip A18 Pro, 8GB RAM, 256GB, cámara triple 48MP, Dynamic Island',
                'precio' => 1199.99,
                'moneda' => 'USD',
                'stock' => 30,
            ]),
            $this->crearProductoApple($categoriaCelulares->id_categoria, [
                'referencia' => 'MN9X3BZ/A',
                'nombre_producto' => 'iPhone 16',
                'altura' => 14.8,
                'largo' => 7.2,
                'ancho' => 0.8,
                'consumo_electrico' => 0.6,
                'color' => 'Azul',
                'descripcion' => 'Chip A17 Pro, 6GB RAM, 128GB, cámara dual 48MP, diseño en aluminio',
                'precio' => 899.99,
                'moneda' => 'USD',
                'stock' => 45,
            ]),
            $this->crearProductoXiaomi($categoriaCelulares->id_categoria, [
                'referencia' => 'XIAO-15PRO-256',
                'nombre_producto' => 'Xiaomi 15 Pro',
                'altura' => 15.3,
                'largo' => 7.2,
                'ancho' => 0.8,
                'consumo_electrico' => 0.7,
                'color' => 'Negro',
                'descripcion' => 'Snapdragon 8 Gen 4, 12GB RAM, 256GB, cámara Leica, carga 120W',
                'precio' => 899.99,
                'moneda' => 'USD',
                'stock' => 35,
            ]),
            $this->crearProductoXiaomi($categoriaCelulares->id_categoria, [
                'referencia' => 'XIAO-RN14-128',
                'nombre_producto' => 'Xiaomi Redmi Note 14',
                'altura' => 16.2,
                'largo' => 7.5,
                'ancho' => 0.8,
                'consumo_electrico' => 0.5,
                'color' => 'Azul Oceano',
                'descripcion' => 'Snapdragon 685, 8GB RAM, 128GB, cámara 108MP, batería 5000mAh',
                'precio' => 249.99,
                'moneda' => 'USD',
                'stock' => 75,
            ]),
        ];

        $this->guardarProductos($productosCelulares);
    }

    private function crearProductosHogar(): void
    {
        $categoriaHogar = Categoria::where('nombre', 'Electrodomésticos')->first();
        
        $productosHogar = [
            $this->crearProductoSamsung($categoriaHogar->id_categoria, [
                'referencia' => 'SMS-BESPOKE-FRIDGE',
                'nombre_producto' => 'Samsung Bespoke AI Refrigerator',
                'altura' => 178.5,
                'largo' => 91.2,
                'ancho' => 73.7,
                'consumo_electrico' => 1.2,
                'color' => 'Negro Vidrio',
                'descripcion' => 'Refrigerador inteligente con IA, pantalla táctil, cámaras internas, Family Hub',
                'precio' => 3299.99,
                'moneda' => 'USD',
                'stock' => 8,
            ]),
            $this->crearProductoSamsung($categoriaHogar->id_categoria, [
                'referencia' => 'SMS-BESPOKE-WASHER',
                'nombre_producto' => 'Samsung Bespoke AI Lavadora',
                'altura' => 85.0,
                'largo' => 60.0,
                'ancho' => 65.0,
                'consumo_electrico' => 0.8,
                'color' => 'Blanco',
                'descripcion' => 'Lavadora inteligente con AI Wash+, detección automática de suciedad, 9kg',
                'precio' => 899.99,
                'moneda' => 'USD',
                'stock' => 12,
            ]),
            $this->crearProductoXiaomi($categoriaHogar->id_categoria, [
                'referencia' => 'XIAO-ROBOT-VACUUM',
                'nombre_producto' => 'Xiaomi Robot Aspirador',
                'altura' => 9.6,
                'largo' => 35.3,
                'ancho' => 35.3,
                'consumo_electrico' => 0.4,
                'color' => 'Blanco',
                'descripcion' => 'Robot aspirador con navegación LIDAR, mapeo inteligente, control por app',
                'precio' => 299.99,
                'moneda' => 'USD',
                'stock' => 20,
            ]),
        ];

        $this->guardarProductos($productosHogar);
    }

    private function crearProductoSamsung(int $categoriaId, array $datos): array
    {
        $samsung = Marca::where('nombre', 'Samsung')->first();
        
        return array_merge($datos, [
            'marca_id' => $samsung->id_marca,
            'categoria_id' => $categoriaId,
            'disponibilidad' => true,
        ]);
    }

    private function crearProductoApple(int $categoriaId, array $datos): array
    {
        $apple = Marca::where('nombre', 'Apple')->first();
        
        return array_merge($datos, [
            'marca_id' => $apple->id_marca,
            'categoria_id' => $categoriaId,
            'disponibilidad' => true,
        ]);
    }

    private function crearProductoXiaomi(int $categoriaId, array $datos): array
    {
        $xiaomi = Marca::where('nombre', 'Xiaomi')->first();
        
        return array_merge($datos, [
            'marca_id' => $xiaomi->id_marca,
            'categoria_id' => $categoriaId,
            'disponibilidad' => true,
        ]);
    }

    private function guardarProductos(array $productos): void
    {
        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}