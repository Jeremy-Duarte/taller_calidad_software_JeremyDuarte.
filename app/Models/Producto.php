<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'referencia',
        'nombre_producto',
        'marca_id',
        'categoria_id',
        'altura',
        'largo',
        'ancho',
        'consumo_electrico',
        'color',
        'descripcion',
        'precio',
        'moneda',
        'stock',
        'disponibilidad'
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'disponibilidad' => 'boolean',
        'precio' => 'decimal:2',
        'altura' => 'decimal:2',
        'largo' => 'decimal:2',
        'ancho' => 'decimal:2',
        'consumo_electrico' => 'decimal:2'
    ];

    // Reglas de validación para creación/actualización
    public static function rules($id = null)
    {
        return [
            'referencia' => [
                'required',
                'string',
                'max:50',
                Rule::unique('productos')->ignore($id, 'id_producto')
            ],
            'nombre_producto' => 'required|string|max:255',
            'marca_id' => 'required|exists:marcas,id_marca',
            'categoria_id' => 'required|exists:categorias,id_categoria',
            'altura' => 'nullable|numeric|min:0',
            'largo' => 'nullable|numeric|min:0',
            'ancho' => 'nullable|numeric|min:0',
            'consumo_electrico' => 'nullable|numeric|min:0',
            'color' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'moneda' => 'required|string|size:3|in:USD,COP,EUR',
            'stock' => 'required|integer|min:0',
            'disponibilidad' => 'boolean'
        ];
    }

    // Mensajes de error personalizados
    public static function messages()
    {
        return [
            'referencia.required' => 'La referencia del producto es obligatoria.',
            'referencia.unique' => 'Esta referencia ya existe.',
            'nombre_producto.required' => 'El nombre del producto es obligatorio.',
            'marca_id.required' => 'La marca es obligatoria.',
            'marca_id.exists' => 'La marca seleccionada no existe.',
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.min' => 'El precio no puede ser negativo.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.min' => 'El stock no puede ser negativo.',
            'moneda.in' => 'La moneda debe ser USD, COP o EUR.',
            'altura.min' => 'La altura no puede ser negativa.',
            'largo.min' => 'El largo no puede ser negativo.',
            'ancho.min' => 'El ancho no puede ser negativo.',
            'consumo_electrico.min' => 'El consumo eléctrico no puede ser negativo.'
        ];
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id', 'id_marca');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id', 'id_categoria');
    }

    public function scopeDisponibles($query)
    {
        return $query->where('disponibilidad', true)
                    ->where('stock', '>', 0);
    }

    public function scopeConStockBajo($query, $limite = 10)
    {
        return $query->where('stock', '<=', $limite)
                    ->where('stock', '>', 0);
    }

    public function scopeSinStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    public function getAreaOcupadaAttribute()
    {
        if ($this->largo && $this->ancho) {
            return $this->largo * $this->ancho;
        }
        return null;
    }

    public function getVolumenAttribute()
    {
        if ($this->largo && $this->ancho && $this->altura) {
            return $this->largo * $this->ancho * $this->altura;
        }
        return null;
    }

    public function getPrecioFormateadoAttribute()
    {
        return number_format($this->precio, 2) . ' ' . $this->moneda;
    }

    public function getEstadoStockAttribute()
    {
        if ($this->stock == 0) {
            return 'agotado';
        } elseif ($this->stock <= 10) {
            return 'bajo';
        } else {
            return 'normal';
        }
    }

    // Mutators
    public function setNombreProductoAttribute($value)
    {
        $this->attributes['nombre_producto'] = ucwords(strtolower($value));
    }

    public function setColorAttribute($value)
    {
        $this->attributes['color'] = ucfirst(strtolower($value));
    }
}