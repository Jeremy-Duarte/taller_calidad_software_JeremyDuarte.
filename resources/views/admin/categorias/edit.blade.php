{{-- resources/views/admin/categorias/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Categoría') }}: {{ $categoria->nombre }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('categorias.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Categorías
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="space-y-6" id="categoriaForm" onsubmit="return validarFormulario()">
                        @csrf
                        @method('PUT')
                        
                        <!-- Información Básica -->
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Nombre de la Categoría -->
                            <div>
                                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nombre de la Categoría *
                                </label>
                                <input type="text" name="nombre" id="nombre" required
                                       value="{{ old('nombre', $categoria->nombre) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Ej: Electrónicos, Ropa, Hogar, etc."
                                       oninput="validarCampo(this)"
                                       maxlength="100">
                                @error('nombre')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">
                                    Máximo 100 caracteres. El nombre debe ser único.
                                </p>
                            </div>

                            <!-- Descripción -->
                            <div>
                                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción
                                </label>
                                <textarea name="descripcion" id="descripcion" rows="5"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Describe las características y tipos de productos que pertenecen a esta categoría..."
                                          oninput="validarCampo(this)"
                                          maxlength="500">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                                @error('descripcion')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">
                                    Máximo 500 caracteres. Opcional pero recomendado.
                                </p>
                            </div>
                        </div>

                        <!-- Información de la Categoría -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-800 mb-2">Información de la Categoría</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-700">ID:</span>
                                    <span class="text-gray-600 ml-2">{{ $categoria->id_categoria }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Creado:</span>
                                    <span class="text-gray-600 ml-2">{{ $categoria->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Actualizado:</span>
                                    <span class="text-gray-600 ml-2">{{ $categoria->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Estadísticas de Productos -->
                        @if($categoria->productos_count > 0)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-blue-800 mb-1">Productos Asociados</h4>
                                    <p class="text-blue-700 text-sm">
                                        Esta categoría tiene <strong>{{ $categoria->productos_count }}</strong> productos asociados. 
                                        Al actualizar la categoría, estos productos mantendrán la nueva información.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-yellow-800 mb-1">Sin Productos</h4>
                                    <p class="text-yellow-700 text-sm">
                                        Esta categoría no tiene productos asociados. Considera agregar productos para organizar mejor tu inventario.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Botones -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('categorias.index') }}" 
                               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors flex items-center">
                                <i class="fas fa-save mr-2"></i>
                                Actualizar Categoría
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
        
        const maxLength = campo.getAttribute('maxlength');
        if (maxLength && campo.value.length > maxLength) {
            mostrarError(campo, `Máximo ${maxLength} caracteres permitidos`);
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
            'nombre'
        ];
        
        camposRequeridos.forEach(campoId => {
            const campo = document.getElementById(campoId);
            if (!validarCampo(campo)) {
                esValido = false;
            }
        });
        
        const camposConMaxLength = [
            'nombre', 'descripcion'
        ];
        
        camposConMaxLength.forEach(campoId => {
            const campo = document.getElementById(campoId);
            if (campo.value && !validarCampo(campo)) {
                esValido = false;
            }
        });
        
        if (!esValido) {
            const primerError = document.querySelector('.border-red-500');
            if (primerError) {
                primerError.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
            
            alert('Por favor, corrige los errores en el formulario antes de enviar.');
            return false;
        }
        
        return true;
    }

    // Contador de caracteres para descripción
    function actualizarContadorDescripcion() {
        const descripcion = document.getElementById('descripcion');
        const contador = document.getElementById('contador-descripcion');
        if (descripcion && contador) {
            const caracteresRestantes = 500 - descripcion.value.length;
            contador.textContent = `${descripcion.value.length}/500 caracteres (${caracteresRestantes} restantes)`;
            
            if (caracteresRestantes < 50) {
                contador.className = 'text-xs mt-1 ' + (caracteresRestantes < 0 ? 'text-red-500' : 'text-yellow-600');
            } else {
                contador.className = 'text-xs mt-1 text-gray-500';
            }
        }
    }

    // Validación en tiempo real para todos los campos
    document.addEventListener('DOMContentLoaded', function() {
        const campos = document.querySelectorAll('input, textarea');
        
        campos.forEach(campo => {
            campo.addEventListener('blur', function() {
                validarCampo(this);
            });
            
            campo.addEventListener('input', function() {
                limpiarError(this);
                
                if (this.id === 'descripcion') {
                    actualizarContadorDescripcion();
                }
            });
        });
        
        // Inicializar contador de descripción
        const descripcion = document.getElementById('descripcion');
        if (descripcion) {
            const contador = document.createElement('p');
            contador.id = 'contador-descripcion';
            contador.className = 'text-xs mt-1 text-gray-500';
            descripcion.parentNode.appendChild(contador);
            actualizarContadorDescripcion();
        }
        
        // Validar formulario al enviar
        document.getElementById('categoriaForm').addEventListener('submit', function(e) {
            if (!validarFormulario()) {
                e.preventDefault();
            }
        });
    });

    // Prevenir envío con Enter en campos individuales
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('categoriaForm');
        const inputs = form.querySelectorAll('input, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        });
    });
    </script>
</x-app-layout>