<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Marca;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $totalMarcas = Marca::count();
        $totalCategorias = Categoria::count();
        $productosStockBajo = Producto::where('stock', '<=', 10)->where('stock', '>', 0)->count();
        $productosDisponibles = Producto::where('disponibilidad', true)->count();
        $productosAgotados = Producto::where('stock', 0)->count();

        $productosPorCategoria = Categoria::withCount('productos')
            ->having('productos_count', '>', 0)
            ->get();

        $stockPorMarca = Marca::withSum('productos', 'stock')
            ->having('productos_sum_stock', '>', 0)
            ->get();

        $preciosPorCategoria = Categoria::join('productos', 'categorias.id_categoria', '=', 'productos.categoria_id')
            ->select('categorias.nombre', DB::raw('AVG(productos.precio) as precio_promedio'))
            ->groupBy('categorias.id_categoria', 'categorias.nombre')
            ->get();

        $distribucionStock = [
            'en_stock' => Producto::where('stock', '>', 10)->count(),
            'stock_bajo' => $productosStockBajo,
            'agotados' => $productosAgotados
        ];

        $productosDestacados = Producto::with(['marca', 'categoria'])
            ->orderBy('precio', 'desc')
            ->take(5)
            ->get();

                $productosEnStock = Producto::with(['marca', 'categoria'])
            ->where('stock', '>', 10)
            ->orderBy('stock', 'desc')
            ->take(10)
            ->get();

        $productosStockBajoList = Producto::with(['marca', 'categoria'])
            ->where('stock', '<=', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        $productosAgotadosList = Producto::with(['marca', 'categoria'])
            ->where('stock', 0)
            ->orderBy('nombre_producto')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalProductos',
            'totalMarcas', 
            'totalCategorias',
            'productosStockBajo',
            'productosDisponibles',
            'productosAgotados',
            'productosPorCategoria',
            'stockPorMarca',
            'preciosPorCategoria',
            'distribucionStock',
            'productosDestacados',
            'productosEnStock',
            'productosStockBajoList', 
            'productosAgotadosList'
        ));
    }
}