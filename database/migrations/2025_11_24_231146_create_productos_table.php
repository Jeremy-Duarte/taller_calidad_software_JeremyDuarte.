<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('referencia', 50)->unique();
            $table->string('nombre_producto', 255);
            $table->foreignId('marca_id')->constrained('marcas', 'id_marca');
            $table->foreignId('categoria_id')->constrained('categorias', 'id_categoria');
            $table->decimal('altura', 8, 2)->nullable()->check('altura >= 0');
            $table->decimal('largo', 8, 2)->nullable()->check('largo >= 0');
            $table->decimal('ancho', 8, 2)->nullable()->check('ancho >= 0');
            $table->decimal('consumo_electrico', 8, 2)->nullable()->comment('en kWh');
            $table->string('color', 50)->nullable();
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->check('precio >= 0');            
            $table->string('moneda', 3)->default('COP');
            $table->integer('stock')->check('stock >= 0');
            $table->boolean('disponibilidad')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para busquedas rápidas
            $table->index('marca_id');
            $table->index('categoria_id');
            $table->index('disponibilidad');
            $table->index('precio');
        });
    }

    public function down()
    {
        Schema::dropIfExists('productos');
    }
};