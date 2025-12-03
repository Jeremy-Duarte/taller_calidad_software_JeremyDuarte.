<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{   
    private const DATE_FORMAT = 'd/m/Y H:i';

    public function index(Request $request)
    {
        $query = Categoria::query();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('descripcion', 'LIKE', "%{$search}%");
            });
        }

        $categorias = $query->withCount(['productos as productos_activos_count' => function($q) {
            $q->where('disponibilidad', true)->where('stock', '>', 0);
        }])->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate(Categoria::rules(), Categoria::messages());

        try {
            Categoria::create($request->all());
            return redirect()->route('categorias.index')->with('success', 'Categoría creada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al crear la categoría: ' . $e->getMessage());
        }
    }

    public function show(Categoria $categoria)
    {
        return view('admin.categorias.index', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {   
        $categoria->loadCount('productos');

        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate(Categoria::rules($categoria->id_categoria), Categoria::messages());

        try {
            $categoria->update($request->all());
            return redirect()->route('categorias.index')
                ->with('success', 'Categoría actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar la categoría: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Categoria $categoria)
    {
        try {
            if ($categoria->productos()->count() > 0) {
                return redirect()->back()->with('warning', 'No se puede eliminar la categoría porque tiene productos asociados.');
            }

            $categoria->delete();
            return redirect()->route('categorias.index')->with('success', 'Categoría eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar la categoría: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        $categorias = Categoria::onlyTrashed()
            ->withCount(['productos as productos_activos_count' => function($q) {
                $q->where('disponibilidad', true)->where('stock', '>', 0);
            }])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.categorias.trash', compact('categorias'));
    }

    public function restore($id)
    {
        try {
            $categoria = Categoria::onlyTrashed()->findOrFail($id);
            $categoria->restore();
            return redirect()->route('categorias.trash')->with('success', 'Categoría restaurada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al restaurar la categoría: ' . $e->getMessage());
        }
    }

    public function showJson($id)
    {
        try {
            $categoria = Categoria::withTrashed()->findOrFail($id);
            
            $categoria->load(['productos' => function($query) {
                $query->with(['marca', 'categoria']);
            }]);
            
            return response()->json([
                'id_categoria' => $categoria->id_categoria,
                'nombre' => $categoria->nombre,
                'descripcion' => $categoria->descripcion,
                'productos_count' => $categoria->productos->count(),
                'productos_activos_count' => $categoria->productos->where('disponibilidad', true)->where('stock', '>', 0)->count(),
                'created_at' => $categoria->created_at->format(self::DATE_FORMAT),
                'updated_at' => $categoria->updated_at->format(self::DATE_FORMAT),
                'deleted_at' => $categoria->deleted_at ? $categoria->deleted_at->format(self::DATE_FORMAT) : null,
                'productos' => $categoria->productos->map(function($producto) {
                    return [
                        'nombre_producto' => $producto->nombre_producto,
                        'referencia' => $producto->referencia,
                        'precio' => number_format($producto->precio, 2),
                        'stock' => $producto->stock,
                        'disponibilidad' => $producto->disponibilidad,
                        'marca_nombre' => $producto->marca->nombre,
                        'categoria_nombre' => $producto->categoria->nombre
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Categoría no encontrada',
                'message' => $e->getMessage()
            ], 404);
        }
    }
}