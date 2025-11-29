{{-- resources/views/admin/productos/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Producto') }}: {{ $producto->nombre_producto }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('productos.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Productos
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('productos.update', $producto) }}" method="POST" class="space-y-6" id="productoForm" onsubmit="return validarFormulario()">
                        @csrf
                        @method('PUT')
                        
                        <!-- Información Básica -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Referencia -->
                            <div>
                                <label for="referencia" class="block text-sm font-medium text-gray-700 mb-1">
                                    Referencia *
                                </label>
                                <input type="text" name="referencia" id="referencia" required
                                       value="{{ old('referencia', $producto->referencia) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarCampo(this)">
                                @error('referencia')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nombre del Producto -->
                            <div>
                                <label for="nombre_producto" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nombre del Producto *
                                </label>
                                <input type="text" name="nombre_producto" id="nombre_producto" required
                                       value="{{ old('nombre_producto', $producto->nombre_producto) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarCampo(this)">
                                @error('nombre_producto')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Marca y Categoría -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Marca -->
                            <div>
                                <label for="marca_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Marca *
                                </label>
                                <select name="marca_id" id="marca_id" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        onchange="validarCampo(this)">
                                    <option value="">Seleccionar Marca</option>
                                    @foreach($marcas as $marca)
                                        <option value="{{ $marca->id_marca }}" {{ old('marca_id', $producto->marca_id) == $marca->id_marca ? 'selected' : '' }}>
                                            {{ $marca->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('marca_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Categoría -->
                            <div>
                                <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Categoría *
                                </label>
                                <select name="categoria_id" id="categoria_id" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        onchange="validarCampo(this)">
                                    <option value="">Seleccionar Categoría</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id_categoria }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id_categoria ? 'selected' : '' }}>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Dimensiones -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="altura" class="block text-sm font-medium text-gray-700 mb-1">
                                    Altura (cm)
                                </label>
                                <input type="number" step="0.01" name="altura" id="altura" min="0"
                                       value="{{ old('altura', $producto->altura) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('altura')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="largo" class="block text-sm font-medium text-gray-700 mb-1">
                                    Largo (cm)
                                </label>
                                <input type="number" step="0.01" name="largo" id="largo" min="0"
                                       value="{{ old('largo', $producto->largo) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('largo')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="ancho" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ancho (cm)
                                </label>
                                <input type="number" step="0.01" name="ancho" id="ancho" min="0"
                                       value="{{ old('ancho', $producto->ancho) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('ancho')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Precio y Stock -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="precio" class="block text-sm font-medium text-gray-700 mb-1">
                                    Precio *
                                </label>
                                <input type="number" step="0.01" name="precio" id="precio" required min="0"
                                       value="{{ old('precio', $producto->precio) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('precio')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="moneda" class="block text-sm font-medium text-gray-700 mb-1">
                                    Moneda
                                </label>
                                <select name="moneda" id="moneda"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="COP" {{ old('moneda', $producto->moneda) == 'COP' ? 'selected' : '' }}>COP</option>
                                    <option value="USD" {{ old('moneda', $producto->moneda) == 'USD' ? 'selected' : '' }}>USD</option>
                                </select>
                                @error('moneda')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                                    Stock *
                                </label>
                                <input type="number" name="stock" id="stock" required min="0"
                                       value="{{ old('stock', $producto->stock) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('stock')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Especificaciones Técnicas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="consumo_electrico" class="block text-sm font-medium text-gray-700 mb-1">
                                    Consumo Eléctrico (kWh)
                                </label>
                                <input type="number" step="0.01" name="consumo_electrico" id="consumo_electrico" min="0"
                                       value="{{ old('consumo_electrico', $producto->consumo_electrico) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       oninput="validarNumeroPositivo(this)">
                                @error('consumo_electrico')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="color" class="block text-sm font-medium text-gray-700 mb-1">
                                    Color
                                </label>
                                <input type="text" name="color" id="color"
                                       value="{{ old('color', $producto->color) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Ej: Negro, Blanco, etc.">
                                @error('color')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Descripción -->
                        <div>
                            <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                                Descripción
                            </label>
                            <textarea name="descripcion" id="descripcion" rows="4"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Describe las características y especificaciones del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
                            @error('descripcion')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Disponibilidad -->
                        <div class="flex items-center">
                            <input type="hidden" name="disponibilidad" value="0">
                            
                            <input type="checkbox" name="disponibilidad" id="disponibilidad" value="1" 
                                {{ old('disponibilidad', $producto->disponibilidad ?? true) ? 'checked' : '' }}
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="disponibilidad" class="ml-2 block text-sm text-gray-700">
                                Producto disponible para venta
                            </label>
                        </div>
                        @error('disponibilidad')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <!-- Botones -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('productos.index') }}" 
                               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                Actualizar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function validarCampo(campo) {
        if (campo.hasAttribute('required') && !campo.value.trim()) {
            mostrarError(campo, 'Este campo es requerido');
            return false;
        }
        limpiarError(campo);
        return true;
    }

    function validarNumeroPositivo(campo) {
        const valor = parseFloat(campo.value);
        
        if (campo.hasAttribute('required') && !campo.value.trim()) {
            mostrarError(campo, 'Este campo es requerido');
            return false;
        }
        
        if (campo.value && valor < 0) {
            mostrarError(campo, 'No se permiten valores negativos');
            return false;
        }
        
        limpiarError(campo);
        return true;
    }

    function mostrarError(campo, mensaje) {
        limpiarError(campo);
        
        campo.classList.add('border-red-500', 'bg-red-50');
        
        const errorElement = document.createElement('p');
        errorElement.className = 'text-red-500 text-xs mt-1';
        errorElement.textContent = mensaje;
        errorElement.id = `error-${campo.id}`;
        
        campo.parentNode.appendChild(errorElement);
    }

    function limpiarError(campo) {
        campo.classList.remove('border-red-500', 'bg-red-50');
        
        const errorElement = document.getElementById(`error-${campo.id}`);
        if (errorElement) {
            errorElement.remove();
        }
    }

    function validarFormulario() {
        let esValido = true;
        
        const camposRequeridos = [
            'referencia', 'nombre_producto', 'marca_id', 'categoria_id', 
            'precio', 'stock'
        ];
        
        camposRequeridos.forEach(campoId => {
            const campo = document.getElementById(campoId);
            if (!validarCampo(campo)) {
                esValido = false;
            }
        });
        
        const camposNumericos = [
            'altura', 'largo', 'ancho', 'precio', 'stock', 'consumo_electrico'
        ];
        
        camposNumericos.forEach(campoId => {
            const campo = document.getElementById(campoId);
            if (campo.value && !validarNumeroPositivo(campo)) {
                esValido = false;
            }
        });
        
        if (!esValido) {
            alert('Por favor, corrige los errores en el formulario antes de enviar.');
            return false;
        }
        
        return true;
    }

    // Validación en tiempo real para todos los campos
    document.addEventListener('DOMContentLoaded', function() {
        const campos = document.querySelectorAll('input, select, textarea');
        
        campos.forEach(campo => {
            campo.addEventListener('blur', function() {
                if (this.type === 'number') {
                    validarNumeroPositivo(this);
                } else {
                    validarCampo(this);
                }
            });
            
            campo.addEventListener('input', function() {
                limpiarError(this);
            });
        });
    });
    </script>
</x-app-layout>