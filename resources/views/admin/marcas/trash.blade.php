{{-- resources/views/admin/marcas/trash.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Papelera de Marcas') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('marcas.index') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Marcas
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-lg font-semibold text-yellow-800">Papelera de Reciclaje</h3>
                        <p class="text-yellow-700">Las marcas aquí serán eliminadas permanentemente después de 30 días. (Contacte al BD manager si quiere recuperar algo que excede los 30 días)</p>
                    </div>
                </div>
            </div>

            <!-- Tabla de Marcas Eliminadas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if($marcas->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Marca
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Descripción
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Productos Asociados
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Eliminado el
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($marcas as $marca)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Marca -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center font-semibold">
                                            {{ substr($marca->nombre, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 line-through">
                                                {{ $marca->nombre }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                ID: {{ $marca->id_marca }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Descripción -->
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs truncate">
                                        {{ $marca->descripcion ?: 'Sin descripción' }}
                                    </div>
                                </td>
                                
                                <!-- Productos Asociados -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @php
                                            $productosCount = $marca->productos()->count();
                                        @endphp
                                        @if($productosCount > 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                {{ $productosCount }} productos
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>
                                                Sin productos
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Fecha de eliminación -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $marca->deleted_at->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Hace {{ $marca->deleted_at->diffForHumans() }}
                                    </div>
                                </td>
                                
                                <!-- Acciones -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-3">
                                        @if($productosCount == 0)
                                        <form action="{{ route('marcas.restore', $marca->id_marca) }}" method="POST" class="inline">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" 
                                                    class="text-green-600 hover:text-green-900 transition-colors flex items-center"
                                                    title="Restaurar marca">
                                                <i class="fas fa-undo mr-1"></i> Restaurar
                                            </button>
                                        </form>
                                        @else
                                        <span class="text-gray-400 cursor-not-allowed flex items-center" title="No se puede restaurar - Tiene productos asociados">
                                            <i class="fas fa-ban mr-1"></i> No restaurable
                                        </span>
                                        @endif
                                        
                                        <!-- Botón para ver detalles -->
                                        <button onclick="openTrashMarcaModal({{ $marca->id_marca }})" 
                                                class="text-blue-600 hover:text-blue-900 transition-colors flex items-center"
                                                title="Ver detalles">
                                            <i class="fas fa-eye mr-1"></i> Detalles
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($marcas->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $marcas->links() }}
                </div>
                @endif
                
                @else
                <!-- Papelera vacía -->
                <div class="text-center py-12">
                    <i class="fas fa-trash-alt text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Papelera vacía</h3>
                    <p class="text-gray-500">No hay marcas eliminadas.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles de marca eliminada -->
    <div id="trashMarcaModal" style="display: none;" 
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="flex justify-between items-center border-b px-6 py-4 bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">Detalles de la Marca Eliminada</h3>
                <button onclick="closeTrashMarcaModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto max-h-[70vh]">
                <div id="trashModalLoading" class="text-center py-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto"></div>
                    <p class="text-gray-600 mt-2">Cargando datos de la marca...</p>
                </div>

                <div id="trashModalContent" style="display: none;">
                </div>

                <div id="trashModalError" style="display: none;" class="text-center py-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                    <p class="text-red-500">Error al cargar los datos de la marca</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 px-6 py-4 border-t bg-gray-50">
                <button onclick="closeTrashMarcaModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
    function openTrashMarcaModal(marcaId) {        
        const modal = document.getElementById('trashMarcaModal');
        const loading = document.getElementById('trashModalLoading');
        const content = document.getElementById('trashModalContent');
        const error = document.getElementById('trashModalError');
        
        if (modal) {
            // Mostrar loading, ocultar contenido y error
            loading.style.display = 'block';
            content.style.display = 'none';
            error.style.display = 'none';
            
            modal.style.display = 'flex';
            
            fetch(`/marcas/${marcaId}/json`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        throw new Error(data.message);
                    }
                    
                    content.innerHTML = `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-gray-700 mb-2 text-lg">Información Básica</h4>
                                    <div class="space-y-2">
                                        <p><strong class="text-gray-600">Nombre:</strong> 
                                            <span class="ml-2 text-gray-900 line-through">${data.nombre}</span>
                                        </p>
                                        <p><strong class="text-gray-600">ID:</strong> 
                                            <span class="ml-2 text-gray-900">${data.id_marca}</span>
                                        </p>
                                        <p><strong class="text-gray-600">Productos totales:</strong> 
                                            <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full 
                                                ${data.total_productos_count > 0 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'}">
                                                ${data.total_productos_count}
                                            </span>
                                        </p>
                                        <p><strong class="text-gray-600">Productos activos:</strong> 
                                            <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full 
                                                ${data.productos_activos_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                                                ${data.productos_activos_count}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-semibold text-gray-700 mb-2 text-lg">Fechas</h4>
                                    <div class="space-y-2">
                                        <p><strong class="text-gray-600">Creado:</strong> 
                                            <span class="ml-2 text-gray-900">${data.created_at}</span>
                                        </p>
                                        <p><strong class="text-gray-600">Eliminado:</strong> 
                                            <span class="ml-2 text-red-600 font-semibold">${data.deleted_at || 'Fecha no disponible'}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-700 mb-2 text-lg">Descripción</h4>
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <p class="text-gray-700">${data.descripcion || '<span class="text-gray-400">Sin descripción</span>'}</p>
                                </div>
                            </div>
                        </div>

                        ${data.productos && data.productos.length > 0 ? `
                        <div class="mt-6">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                    <span class="text-red-800 font-medium">Esta marca tiene productos asociados</span>
                                </div>
                            </div>
                            <h4 class="font-semibold text-gray-700 mb-3 text-lg">Productos Asociados (${data.productos.length})</h4>
                            <div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden max-h-60 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Referencia</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        ${data.productos.map(producto => `
                                            <tr>
                                                <td class="px-4 py-2 text-sm text-gray-900">${producto.nombre_producto}</td>
                                                <td class="px-4 py-2 text-sm text-gray-900">${producto.referencia}</td>
                                                <td class="px-4 py-2 text-sm text-gray-900">${producto.categoria_nombre}</td>
                                                <td class="px-4 py-2 text-sm text-gray-900">$${producto.precio}</td>
                                                <td class="px-4 py-2 text-sm ${producto.stock > 10 ? 'text-green-600' : producto.stock > 0 ? 'text-yellow-600' : 'text-red-600'}">
                                                    ${producto.stock} ${producto.disponibilidad ? '' : '(No disponible)'}
                                                </td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Para restaurar esta marca, primero debe eliminar o reasignar los productos asociados.
                            </p>
                        </div>
                        ` : `
                        <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                <span class="text-green-800 font-medium">Esta marca no tiene productos asociados y puede ser restaurada</span>
                            </div>
                        </div>
                        `}
                    `;
                    
                    loading.style.display = 'none';
                    content.style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    loading.style.display = 'none';
                    error.style.display = 'block';
                    error.innerHTML = `
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                        <p class="text-red-500">Error al cargar los datos de la marca</p>
                        <p class="text-red-400 text-sm mt-1">${error.message}</p>
                    `;
                });
        }
    }

    function closeTrashMarcaModal() {
        const modal = document.getElementById('trashMarcaModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    document.getElementById('trashMarcaModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeTrashMarcaModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTrashMarcaModal();
        }
    });
    </script>
</x-app-layout>