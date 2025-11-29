{{-- resources/views/admin/marcas/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Marcas') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('marcas.trash') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-trash mr-2"></i>
                    Papelera
                </a>
                <a href="{{ route('marcas.create') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Nueva Marca
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filtros y Búsqueda -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mb-6">
                <form action="{{ route('marcas.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Búsqueda -->
                    <div class="md:col-span-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Buscar por nombre o descripción..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Botón de filtrar -->
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                        <i class="fas fa-search mr-2"></i>
                        Buscar
                    </button>
                </form>
            </div>

            <!-- Tabla de Marcas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Productos Activos</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Creación</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($marcas as $marca)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Marca -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center font-semibold">
                                            {{ substr($marca->nombre, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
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
                                
                                <!-- Productos Activos -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="h-2 rounded-full transition-all duration-500 
                                                {{ $marca->productos_activos_count > 10 ? 'bg-green-500' : 
                                                   ($marca->productos_activos_count > 0 ? 'bg-yellow-500' : 'bg-gray-500') }}"
                                                 style="width: {{ min(($marca->productos_activos_count / 20) * 100, 100) }}%">
                                            </div>
                                        </div>
                                        <span class="text-sm font-medium 
                                            {{ $marca->productos_activos_count > 10 ? 'text-green-600' : 
                                               ($marca->productos_activos_count > 0 ? 'text-yellow-600' : 'text-gray-600') }}">
                                            {{ $marca->productos_activos_count }} productos
                                        </span>
                                    </div>
                                </td>
                                
                                <!-- Fecha Creación -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $marca->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $marca->created_at->format('H:i') }}
                                    </div>
                                </td>
                                
                                <!-- Acciones -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="openMarcaModal({{ $marca->id_marca }})" 
                                                class="text-blue-600 hover:text-blue-900 transition-colors p-1 rounded hover:bg-blue-50"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <a href="{{ route('marcas.edit', $marca) }}" 
                                           class="text-green-600 hover:text-green-900 transition-colors p-1 rounded hover:bg-green-50"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('marcas.destroy', $marca) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 transition-colors p-1 rounded hover:bg-red-50"
                                                    title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar esta marca? Los productos asociados no se eliminarán.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    No se encontraron marcas.
                                    @if(request()->has('search'))
                                        <a href="{{ route('marcas.index') }}" class="text-blue-500 hover:text-blue-700 ml-1">
                                            Limpiar búsqueda
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($marcas->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $marcas->links() }}
                </div>
                @endif
            </div>
        </div>        
    </div>

    <!-- Modal para ver detalles de marca -->
    <div id="marcaModal" style="display: none;" 
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="flex justify-between items-center border-b px-6 py-4 bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">Detalles de la Marca</h3>
                <button onclick="closeMarcaModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto max-h-[70vh]">
                <div id="modalLoading" class="text-center py-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto"></div>
                    <p class="text-gray-600 mt-2">Cargando datos de la marca...</p>
                </div>

                <div id="modalContent" style="display: none;">
                </div>

                <div id="modalError" style="display: none;" class="text-center py-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                    <p class="text-red-500">Error al cargar los datos de la marca</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 px-6 py-4 border-t bg-gray-50">
                <button onclick="closeMarcaModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
    function openMarcaModal(marcaId) {        
        const modal = document.getElementById('marcaModal');
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalContent');
        const error = document.getElementById('modalError');
        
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
                                            <span class="ml-2 text-gray-900">${data.nombre}</span>
                                        </p>
                                        <p><strong class="text-gray-600">ID:</strong> 
                                            <span class="ml-2 text-gray-900">${data.id_marca}</span>
                                        </p>
                                        <p><strong class="text-gray-600">Productos activos:</strong> 
                                            <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full 
                                                ${data.productos_activos_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                                                ${data.productos_activos_count}
                                            </span>
                                        </p>
                                        <p><strong class="text-gray-600">Total productos:</strong> 
                                            <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full 
                                                ${data.total_productos_count > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'}">
                                                ${data.total_productos_count}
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
                                        <p><strong class="text-gray-600">Actualizado:</strong> 
                                            <span class="ml-2 text-gray-900">${data.updated_at}</span>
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
                                                <td class="px-4 py-2 text-sm ${producto.stock > 10 ? 'text-green-600' : producto.stock > 0 ? 'text-yellow-600' : 'text-red-600'}">${producto.stock}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        ` : `
                        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                                <span class="text-yellow-800">Esta marca no tiene productos asociados</span>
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

    function closeMarcaModal() {
        const modal = document.getElementById('marcaModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    document.getElementById('marcaModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeMarcaModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMarcaModal();
        }
    });
    </script>
</x-app-layout>