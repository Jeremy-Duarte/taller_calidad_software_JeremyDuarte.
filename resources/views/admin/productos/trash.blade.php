{{-- resources/views/admin/productos/trash.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Papelera de Productos') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('productos.index') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Productos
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
                        <p class="text-yellow-700">Los productos aquí serán eliminados permanentemente después de 30 días. (Contacte al BD manager si quiere recuperar algo que excede los 30 días)</p>
                    </div>
                </div>
            </div>

            <!-- Tabla de Productos Eliminados -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if($productos->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Producto
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Marca
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Categoría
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
                            @foreach($productos as $producto)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Producto -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center font-semibold">
                                            {{ substr($producto->nombre_producto, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 line-through">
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
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        {{ $producto->categoria->nombre }}
                                    </span>
                                </td>
                                
                                <!-- Fecha de eliminación -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $producto->deleted_at->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Hace {{ $producto->deleted_at->diffForHumans() }}
                                    </div>
                                </td>
                                
                                <!-- Accion -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <form action="{{ route('productos.restore', $producto->id_producto) }}" method="POST" class="inline">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" 
                                                    class="text-green-600 hover:text-green-900 transition-colors"
                                                    title="Restaurar producto">
                                                <i class="fas fa-undo mr-1"></i> Restaurar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($productos->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $productos->links() }}
                </div>
                @endif
                
                @else
                <!-- Papelera vacía -->
                <div class="text-center py-12">
                    <i class="fas fa-trash-alt text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Papelera vacía</h3>
                    <p class="text-gray-500">No hay productos eliminados.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>