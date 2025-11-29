<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index(Request $request)
    {
        $query = Marca::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('descripcion', 'LIKE', "%{$search}%");
            });
        }

        $marcas = $query->withCount(['productos as productos_activos_count' => function($q) {
            $q->where('disponibilidad', true)->where('stock', '>', 0);
        }])->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('admin.marcas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:marcas',
            'descripcion' => 'nullable|string|max:500'
        ]);

        try {
            Marca::create($request->all());
            return redirect()->route('marcas.index')->with('success', 'Marca creada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al crear la marca: ' . $e->getMessage());
        }
    }

    public function show(Marca $marca)
    {
        return view('admin.marcas.index', compact('marca'));
    }

    public function edit(Marca $marca)
    {   
        $marca->loadCount('productos');

        return view('admin.marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:marcas,nombre,' . $marca->id_marca . ',id_marca',
            'descripcion' => 'nullable|string|max:500'
        ]);

        try {
            $marca->update($request->all());
            return redirect()->route('marcas.index')->with('success', 'Marca actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al actualizar la marca: ' . $e->getMessage());
        }
    }

    public function destroy(Marca $marca)
    {
        try {
            if ($marca->productos()->count() > 0) {
                return redirect()->back()->with('warning', 'No se puede eliminar la marca porque tiene productos asociados.');
            }

            $marca->delete();
            return redirect()->route('marcas.index')->with('success', 'Marca eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar la marca: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        $marcas = Marca::onlyTrashed()
            ->withCount(['productos'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.marcas.trash', compact('marcas'));
    }

    public function restore($id)
    {
        try {
            $marca = Marca::onlyTrashed()->findOrFail($id);
            $marca->restore();
            return redirect()->route('marcas.trash')->with('success', 'Marca restaurada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al restaurar la marca: ' . $e->getMessage());
        }
    }

    public function showJson($id)
    {
        try {
            $marca = Marca::withTrashed()->findOrFail($id);
            
            $marca->load(['productos' => function($query) {
                $query->with(['categoria']);
            }]);
            
            return response()->json([
                'id_marca' => $marca->id_marca,
                'nombre' => $marca->nombre,
                'descripcion' => $marca->descripcion,
                'productos_activos_count' => $marca->productos->where('disponibilidad', true)->where('stock', '>', 0)->count(),
                'total_productos_count' => $marca->productos->count(),
                'created_at' => $marca->created_at->format('d/m/Y H:i'),
                'updated_at' => $marca->updated_at->format('d/m/Y H:i'),
                'deleted_at' => $marca->deleted_at ? $marca->deleted_at->format('d/m/Y H:i') : null,
                'productos' => $marca->productos->map(function($producto) {
                    return [
                        'nombre_producto' => $producto->nombre_producto,
                        'referencia' => $producto->referencia,
                        'precio' => number_format($producto->precio, 2),
                        'stock' => $producto->stock,
                        'disponibilidad' => $producto->disponibilidad,
                        'categoria_nombre' => $producto->categoria->nombre
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Marca no encontrada',
                'message' => $e->getMessage()
            ], 404);
        }
    }
}