<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;

class Categoria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categorias';
    protected $primaryKey = 'id_categoria';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    protected $dates = ['deleted_at'];

    // Reglas de validación para creación/actualización
    public static function rules($id = null)
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias')->ignore($id, 'id_categoria')
            ],
            'descripcion' => 'nullable|string|max:500'
        ];
    }

    // Mensajes de error personalizados
    public static function messages()
    {
        return [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Esta categoría ya existe.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'descripcion.max' => 'La descripción no puede tener más de 500 caracteres.'
        ];
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id', 'id_categoria');
    }

    public function scopeActivas($query)
    {
        return $query->whereHas('productos', function($q) {
            $q->where('disponibilidad', true)
              ->where('stock', '>', 0);
        });
    }

    public function getProductosActivosCountAttribute()
    {
        return $this->productos()->where('disponibilidad', true)->count();
    }

    public function getNombreMayusculasAttribute()
    {
        return strtoupper($this->nombre);
    }
}