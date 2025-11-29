<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Al Precio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-8">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Acciones Rápidas</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('productos.index') }}" 
                       class="group relative bg-white border border-blue-200 rounded-lg p-3 hover:bg-blue-50 hover:border-blue-300 transition-all duration-200 transform hover:scale-[1.02]">
                        <div class="flex items-center">
                            <div class="bg-blue-100 text-blue-600 rounded-lg p-2 mr-3 group-hover:bg-blue-200 transition-colors">
                                <i class="fas fa-box text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Productos</p>
                                <p class="text-xs text-blue-600">{{ $totalProductos }} registros</p>
                            </div>
                            <i class="fas fa-chevron-right text-blue-400 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </a>
                    
                    <a href="{{ route('marcas.index') }}" 
                       class="group relative bg-white border border-green-200 rounded-lg p-3 hover:bg-green-50 hover:border-green-300 transition-all duration-200 transform hover:scale-[1.02]">
                        <div class="flex items-center">
                            <div class="bg-green-100 text-green-600 rounded-lg p-2 mr-3 group-hover:bg-green-200 transition-colors">
                                <i class="fas fa-tags text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Marcas</p>
                                <p class="text-xs text-green-600">{{ $totalMarcas }} registros</p>
                            </div>
                            <i class="fas fa-chevron-right text-green-400 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </a>
                    
                    <a href="{{ route('categorias.index') }}" 
                       class="group relative bg-white border border-purple-200 rounded-lg p-3 hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 transform hover:scale-[1.02]">
                        <div class="flex items-center">
                            <div class="bg-purple-100 text-purple-600 rounded-lg p-2 mr-3 group-hover:bg-purple-200 transition-colors">
                                <i class="fas fa-list text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Categorías</p>
                                <p class="text-xs text-purple-600">{{ $totalCategorias }} registros</p>
                            </div>
                            <i class="fas fa-chevron-right text-purple-400 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Métricas -->
                <div class="grid grid-cols-1 gap-6 auto-rows-fr">
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex items-center">
                        <div class="flex items-center justify-between w-full">
                            <div>
                                <p class="text-sm text-gray-500">Total Productos</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $totalProductos }}</p>
                            </div>
                            <div class="p-3 bg-blue-100 text-blue-600 rounded-lg">
                                <i class="fas fa-box text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex items-center">
                        <div class="flex items-center justify-between w-full">
                            <div>
                                <p class="text-sm text-gray-500">Stock Bajo</p>
                                <p class="text-3xl font-bold text-orange-600">{{ $productosStockBajo }}</p>
                            </div>
                            <div class="p-3 bg-orange-100 text-orange-600 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex items-center">
                        <div class="flex items-center justify-between w-full">
                            <div>
                                <p class="text-sm text-gray-500">Agotados</p>
                                <p class="text-3xl font-bold text-red-600">{{ $productosAgotados }}</p>
                            </div>
                            <div class="p-3 bg-red-100 text-red-600 rounded-lg">
                                <i class="fas fa-times-circle text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfica Principal: Productos por Categoría -->
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Productos por Categoría</h3>
                    <div id="categoryChart" class="chart-container"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Stock por Marca</h3>
                    <div id="stockChart" class="chart-container" style="height: 300px;"></div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Estado de Stock</h3>
                    <div id="statusChart" class="chart-container" style="height: 300px;"></div>
                </div>
            </div>

            @if($productosDestacados->count() > 0)
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Productos Destacados</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach($productosDestacados as $producto)
                    <div class="border border-gray-200 rounded-lg p-4 text-center">
                        <div class="bg-blue-100 text-blue-600 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $producto->nombre_producto }}</p>
                        <p class="text-xs text-gray-500">{{ $producto->marca->nombre }}</p>
                        <p class="text-lg font-bold text-green-600 mt-1">${{ number_format($producto->precio, 0) }}</p>
                        <span class="inline-block px-2 py-1 text-xs rounded-full 
                            {{ $producto->stock > 10 ? 'bg-green-100 text-green-800' : 
                               ($producto->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $producto->stock }} unidades
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Detalle de Estado de Stock</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="border border-green-200 rounded-lg">
                        <div class="bg-green-500 text-white p-4 rounded-t-lg">
                            <h4 class="font-semibold flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                En Stock (>10)
                                <span class="ml-2 bg-green-600 px-2 py-1 rounded-full text-sm">
                                    {{ $productosEnStock->count() }}
                                </span>
                            </h4>
                        </div>
                        <div class="p-4 max-h-80 overflow-y-auto">
                            @forelse($productosEnStock as $producto)
                            <div class="mb-3 p-3 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 text-sm">{{ $producto->nombre_producto }}</p>
                                        <p class="text-xs text-gray-600">{{ $producto->marca->nombre }} • {{ $producto->categoria->nombre }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="text-xs font-semibold text-green-700 bg-green-200 px-2 py-1 rounded">
                                                {{ $producto->stock }} unidades
                                            </span>
                                            <span class="text-xs text-gray-500 ml-2">
                                                ${{ number_format($producto->precio, 0) }}
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ route('productos.edit', $producto) }}" 
                                    class="ml-2 text-green-600 hover:text-green-800 transition-colors"
                                    title="Editar producto">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-sm text-center py-4">No hay productos en stock</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="border border-yellow-200 rounded-lg">
                        <div class="bg-yellow-500 text-white p-4 rounded-t-lg">
                            <h4 class="font-semibold flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Stock Bajo (1-10)
                                <span class="ml-2 bg-yellow-600 px-2 py-1 rounded-full text-sm">
                                    {{ $productosStockBajoList->count() }}
                                </span>
                            </h4>
                        </div>
                        <div class="p-4 max-h-80 overflow-y-auto">
                            @forelse($productosStockBajoList as $producto)
                            <div class="mb-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 text-sm">{{ $producto->nombre_producto }}</p>
                                        <p class="text-xs text-gray-600">{{ $producto->marca->nombre }} • {{ $producto->categoria->nombre }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="text-xs font-semibold text-yellow-700 bg-yellow-200 px-2 py-1 rounded">
                                                {{ $producto->stock }} unidades
                                            </span>
                                            <span class="text-xs text-gray-500 ml-2">
                                                ${{ number_format($producto->precio, 0) }}
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ route('productos.edit', $producto) }}" 
                                    class="ml-2 text-yellow-600 hover:text-yellow-800 transition-colors"
                                    title="Reabastecer producto">
                                        <i class="fas fa-boxes text-sm"></i>
                                    </a>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-sm text-center py-4">No hay productos con stock bajo</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="border border-red-200 rounded-lg">
                        <div class="bg-red-500 text-white p-4 rounded-t-lg">
                            <h4 class="font-semibold flex items-center">
                                <i class="fas fa-times-circle mr-2"></i>
                                Agotados (0)
                                <span class="ml-2 bg-red-600 px-2 py-1 rounded-full text-sm">
                                    {{ $productosAgotadosList->count() }}
                                </span>
                            </h4>
                        </div>
                        <div class="p-4 max-h-80 overflow-y-auto">
                            @forelse($productosAgotadosList as $producto)
                            <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 text-sm">{{ $producto->nombre_producto }}</p>
                                        <p class="text-xs text-gray-600">{{ $producto->marca->nombre }} • {{ $producto->categoria->nombre }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="text-xs font-semibold text-red-700 bg-red-200 px-2 py-1 rounded">
                                                AGOTADO
                                            </span>
                                            <span class="text-xs text-gray-500 ml-2">
                                                ${{ number_format($producto->precio, 0) }}
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ route('productos.edit', $producto) }}" 
                                    class="ml-2 text-red-600 hover:text-red-800 transition-colors"
                                    title="Reabastecer producto urgente">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                    </a>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-sm text-center py-4">No hay productos agotados</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('productos.index') }}" 
                    class="group inline-flex items-center justify-center px-6 py-3 bg-white border border-blue-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition-all duration-200 transform hover:scale-[1.02] mx-auto max-w-xs w-full">
                        <div class="bg-blue-100 text-blue-600 rounded-lg p-2 mr-3 group-hover:bg-blue-200 transition-colors">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="font-medium text-gray-900">Todos los Productos</p>
                            <p class="text-xs text-blue-600">Gestión completa</p>
                        </div>
                        <i class="fas fa-chevron-right text-blue-400 text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                </div>
            </div>
        </div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var categoryOptions = {
            series: {!! $productosPorCategoria->pluck('productos_count')->values()->toJson() !!},
            chart: {
                type: 'donut',
                height: 350
            },
            colors: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444', '#6366F1', '#EC4899'],
            labels: {!! $productosPorCategoria->pluck('nombre')->values()->toJson() !!},
            plotOptions: {
                pie: {
                    donut: {
                        size: '60%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total Productos',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: false
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center'
            }
        };

        var categoryChart = new ApexCharts(document.querySelector("#categoryChart"), categoryOptions);
        categoryChart.render();

        var stockOptions = {
            series: [{
                name: 'Stock Total',
                data: {!! $stockPorMarca->pluck('productos_sum_stock')->values()->toJson() !!}
            }],
            chart: {
                type: 'bar',
                height: 300,
                toolbar: { show: true }
            },
            colors: ['#10B981'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: false,
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: {!! $stockPorMarca->pluck('nombre')->values()->toJson() !!},
                labels: { 
                    style: { colors: '#6B7280', fontSize: '12px' },
                    rotate: -45
                }
            },
            yaxis: {
                title: {
                    text: 'Unidades en Stock'
                },
                labels: { style: { colors: '#6B7280', fontSize: '12px' } }
            },
            grid: {
                borderColor: '#F3F4F6',
                strokeDashArray: 4,
            }
        };

        var stockChart = new ApexCharts(document.querySelector("#stockChart"), stockOptions);
        stockChart.render();

        var statusData = [
            {{ $distribucionStock['en_stock'] ?? 15 }},
            {{ $distribucionStock['stock_bajo'] ?? 5 }}, 
            {{ $distribucionStock['agotados'] ?? 3 }}
        ];

        console.log('Status Data para donut:', statusData);

        var statusOptions = {
            series: statusData,
            chart: {
                type: 'donut', 
                height: 350
            },
            colors: ['#10B981', '#F59E0B', '#EF4444'],
            labels: ['En Stock', 'Stock Bajo', 'Agotados'],
            legend: {
                position: 'bottom'
            },
            dataLabels: {
                enabled: true,
                formatter: function(val, opts) {
                    return opts.w.config.series[opts.seriesIndex] + ' productos';
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '50%', 
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0) + ' productos';
                                }
                            }
                        }
                    }
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 320
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var statusChart = new ApexCharts(document.querySelector("#statusChart"), statusOptions);
        statusChart.render();
    });
</script>

    <style>
    .chart-container {
        position: relative;
        height: 350px;
        width: 100%;
    }
    </style>
</x-app-layout>