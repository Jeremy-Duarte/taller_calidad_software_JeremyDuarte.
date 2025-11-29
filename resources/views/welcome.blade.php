<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al Precio - Sistema de Gestión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .footer-bg {
            background: #1f2937;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Header -->
    <header class="hero-bg text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-tag text-2xl"></i>
                    <h1 class="text-2xl font-bold">Al Precio</h1>
                </div>
                <nav class="flex space-x-6">
                    <a href="{{ route('login') }}" class="hover:text-blue-200 transition-colors">
                        Iniciar Sesión
                    </a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="bg-white text-purple-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                        Registrarse
                    </a>
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <!-- Section -->
    <main class="flex-grow hero-bg text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <div class="mb-8">
                <i class="fas fa-store text-5xl mb-4"></i>
                <h2 class="text-4xl font-bold mb-4">Sistema de Gestión Al Precio</h2>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Gestiona tu inventario de electrónicos de manera simple y eficiente
                </p>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <a href="{{ route('login') }}" 
                   class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Acceder al Sistema
                </a>
                <a href="{{ route('register') }}" 
                   class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition-colors">
                    <i class="fas fa-user-plus mr-2"></i>
                    Crear Cuenta
                </a>
            </div>

            <!-- Características Simples -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <i class="fas fa-mobile-alt text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Productos Electrónicos</h3>
                    <p class="opacity-80">Gestiona smartphones, laptops y accesorios</p>
                </div>
                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <i class="fas fa-chart-bar text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Control de Stock</h3>
                    <p class="opacity-80">Mantén tu inventario actualizado</p>
                </div>
                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <i class="fas fa-tags text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Precios Competitivos</h3>
                    <p class="opacity-80">Ofrece siempre el mejor precio</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Sobre la Empresa -->
    <section class="bg-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Sobre Al Precio</h2>
            <div class="prose prose-lg mx-auto text-gray-600">
                <p class="mb-6">
                    En <strong>Al Precio</strong> nos especializamos en ofrecer productos electrónicos 
                    de calidad con los mejores precios del mercado. Nuestra misión es hacer la tecnología 
                    accesible para todos.
                </p>
                <p class="mb-6">
                    Con más de 5 años en el mercado, nos hemos consolidado como la tienda de confianza 
                    para miles de clientes que buscan smartphones, laptops, componentes y accesorios 
                    al mejor precio.
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12">
                    <div>
                        <i class="fas fa-shield-alt text-2xl text-green-500 mb-2"></i>
                        <p class="font-semibold">Garantía</p>
                    </div>
                    <div>
                        <i class="fas fa-shipping-fast text-2xl text-blue-500 mb-2"></i>
                        <p class="font-semibold">Envío Rápido</p>
                    </div>
                    <div>
                        <i class="fas fa-headset text-2xl text-purple-500 mb-2"></i>
                        <p class="font-semibold">Soporte</p>
                    </div>
                    <div>
                        <i class="fas fa-award text-2xl text-yellow-500 mb-2"></i>
                        <p class="font-semibold">Calidad</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-bg text-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Logo y Descripción -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <i class="fas fa-tag text-2xl text-blue-400"></i>
                        <span class="text-xl font-bold">Al Precio</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Tu tienda de confianza para productos electrónicos al mejor precio.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Enlaces Rápidos -->
                <div>
                    <h3 class="font-semibold mb-4">Acceso Rápido</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-white transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Iniciar Sesión
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="hover:text-white transition-colors">
                                <i class="fas fa-user-plus mr-2"></i>
                                Registrarse
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contacto -->
                <div>
                    <h3 class="font-semibold mb-4">Contacto</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3"></i>
                            <span>68g Sur88 Cra. 45c</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3"></i>
                            <span>+320 2310192</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3"></i>
                            <span>info@alprecio.com</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </footer>
</body>
</html>