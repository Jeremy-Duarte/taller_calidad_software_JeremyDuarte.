{{-- resources/views/admin/products/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Productos') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('productos.trash') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-trash mr-2"></i>
                    Papelera
                </a>
                <a href="{{ route('productos.create') }}" 
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Nuevo Producto
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filtros y Búsqueda -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mb-6">
                <form action="{{ route('productos.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Búsqueda -->
                    <div class="md:col-span-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Buscar por nombre o referencia..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Filtro por Marca -->
                    <select name="marca_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todas las marcas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id_marca }}" {{ request('marca_id') == $marca->id_marca ? 'selected' : '' }}>
                                {{ $marca->nombre }}
                            </option>
                        @endforeach
                    </select>
                    
                    <!-- Filtro por Categoría -->
                    <select name="categoria_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id_categoria }}" {{ request('categoria_id') == $categoria->id_categoria ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                    
                    <!-- Botón de filtrar -->
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                        Filtrar
                    </button>
                </form>
            </div>

            <!-- Tabla de Productos -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($productos as $producto)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Producto -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center font-semibold">
                                            {{ substr($producto->nombre_producto, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $producto->nombre_producto }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $producto->referencia }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Marca -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $producto->marca->nombre }}</div>
                                </td>
                                
                                <!-- Categoría -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $producto->categoria->nombre }}
                                    </span>
                                </td>
                                
                                <!-- Precio -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">
                                        ${{ number_format($producto->precio, 2) }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ $producto->moneda }}</div>
                                </td>
                                
                                <!-- Stock -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="h-2 rounded-full transition-all duration-500 
                                                {{ $producto->stock > 10 ? 'bg-green-500' : 
                                                   ($producto->stock > 0 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                                 style="width: {{ min(($producto->stock / 100) * 100, 100) }}%">
                                            </div>
                                        </div>
                                        <span class="text-sm font-medium 
                                            {{ $producto->stock > 10 ? 'text-green-600' : 
                                               ($producto->stock > 0 ? 'text-yellow-600' : 'text-red-600') }}">
                                            {{ $producto->stock }}
                                        </span>
                                    </div>
                                </td>
                                
                                <!-- Estado -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($producto->disponibilidad)
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Disponible
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            No Disponible
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="openManualModal({{ $producto->id_producto }})" 
                                                class="text-blue-600 hover:text-blue-900 transition-colors"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <a href="{{ route('productos.edit', $producto) }}" 
                                        class="text-green-600 hover:text-green-900 transition-colors"
                                        title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 transition-colors"
                                                    title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    No se encontraron productos.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($productos->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $productos->links() }}
                </div>
                @endif
            </div>
        </div>        
    </div>

    <!-- Modal Show -->
    <div id="manualModal" style="display: none;" 
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="flex justify-between items-center border-b px-6 py-4 bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">Detalles del Producto</h3>
                <button onclick="closeManualModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto max-h-[70vh]">
                <div id="modalLoading" class="text-center py-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto"></div>
                    <p class="text-gray-600 mt-2">Cargando datos del producto...</p>
                </div>

                <div id="modalContent" style="display: none;">
                </div>

                <div id="modalError" style="display: none;" class="text-center py-4">
                    <p class="text-red-500">Error al cargar los datos del producto</p>
                </div>

                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                    <button onclick="closeManualModal()" 
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

  <script>
    function openManualModal(productId) {        
        const modal = document.getElementById('manualModal');
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalContent');
        const error = document.getElementById('modalError');
        const detailsLink = document.getElementById('modalDetailsLink');
        
        if (modal) {
            // Mostrar loading, ocultar contenido y error
            loading.style.display = 'block';
            content.style.display = 'none';
            error.style.display = 'none';
            
            modal.style.display = 'flex';
            
            fetch(`/admin/productos/${productId}/json`)
                .then(response => response.json())
                .then(data => {                    
                    content.innerHTML = `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-semibold text-gray-700 mb-2">Información Básica</h4>
                                <p><strong>Nombre:</strong> ${data.nombre_producto}</p>
                                <p><strong>Referencia:</strong> ${data.referencia}</p>
                                <p><strong>Marca:</strong> ${data.marca.nombre}</p>
                                <p><strong>Categoría:</strong> ${data.categoria.nombre}</p>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-700 mb-2">Precio y Stock</h4>
                                <p><strong>Precio:</strong> $${data.precio}</p>
                                <p><strong>Moneda:</strong> ${data.moneda}</p>
                                <p><strong>Stock:</strong> ${data.stock}</p>
                                <p><strong>Estado:</strong> 
                                    <span class="${data.disponibilidad ? 'text-green-600' : 'text-red-600'}">
                                        ${data.disponibilidad ? 'Disponible' : 'No disponible'}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                            <h4 class="font-semibold text-gray-700 mb-2">Descripción</h4>
                            <p>${data.descripcion || 'Sin descripción'}</p>
                        </div>
                    `;
                    
                    loading.style.display = 'none';
                    content.style.display = 'block';
                })
                .catch(error => {
                    loading.style.display = 'none';
                    error.style.display = 'block';
                });
        }
    }

    function closeManualModal() {
        const modal = document.getElementById('manualModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    document.getElementById('manualModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeManualModal();
        }
    });
    </script>
</x-app-layout>