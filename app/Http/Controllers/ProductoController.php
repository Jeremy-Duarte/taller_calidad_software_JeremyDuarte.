<?php
// app/Http/Controllers/ProductoController.php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Marca;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['marca', 'categoria'])
                        ->latest();
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nombre_producto', 'like', "%{$request->search}%")
                  ->orWhere('referencia', 'like', "%{$request->search}%");
            });
        }
        
        if ($request->has('marca_id') && $request->marca_id) {
            $query->where('marca_id', $request->marca_id);
        }
        
        if ($request->has('categoria_id') && $request->categoria_id) {
            $query->where('categoria_id', $request->categoria_id);
        }
        
        $productos = $query->paginate(15);
        $marcas = Marca::all();
        $categorias = Categoria::all();
        
        return view('admin.productos.index', compact('productos', 'marcas', 'categorias'));
    }

    public function create()
    {
        $marcas = Marca::all();
        $categorias = Categoria::all();
        return view('admin.productos.create', compact('marcas', 'categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(Producto::rules(), Producto::messages());
        
        Producto::create($validated);
        
        return redirect()->route('productos.index')
                        ->with('success', 'Producto creado exitosamente');
    }

    public function show(Producto $producto)
    {
        $producto->load(['marca', 'categoria']);
        return view('admin.productos.index', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $marcas = Marca::all();
        $categorias = Categoria::all();
        return view('admin.productos.edit', compact('producto', 'marcas', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate(
            Producto::rules($producto->id_producto), 
            Producto::messages()
        );
        
        $producto->update($validated);
        
        return redirect()->route('productos.index')
                        ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        
        return redirect()->route('productos.index')
                        ->with('success', 'Producto enviado a la papelera');
    }

    public function trash(Request $request)
    {
        $query = Producto::onlyTrashed()
                        ->with(['marca', 'categoria'])
                        ->latest();
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nombre_producto', 'like', "%{$request->search}%")
                  ->orWhere('referencia', 'like', "%{$request->search}%");
            });
        }
        
        $productos = $query->paginate(15);
        
        return view('admin.productos.trash', compact('productos'));
    }

    public function restore($id)
    {
        $producto = Producto::onlyTrashed()->findOrFail($id);
        $producto->restore();
        
        return redirect()->route('productos.trash')
                        ->with('success', 'Producto restaurado exitosamente');
    }

    public function getJson(Producto $producto)
    {
        return response()->json($producto->load('marca', 'categoria'));
    }
}