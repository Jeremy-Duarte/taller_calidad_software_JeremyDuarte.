<x-guest-layout>
    <div class="text-center mb-8">
        <i class="fas fa-envelope-circle-check text-5xl text-blue-500 mb-4"></i>
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Verifica tu email</h2>
        <p class="text-gray-600">Hemos enviado un enlace de verificación a tu correo electrónico</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <p>Para acceder a todas las funciones de <strong>Al Precio</strong>, necesitas verificar tu dirección de email.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 text-sm text-green-600 bg-green-50 p-4 rounded-lg border border-green-200">
            <i class="fas fa-check-circle mr-2"></i>
            Se ha enviado un nuevo enlace de verificación a tu dirección de email.
        </div>
    @endif

    <div class="flex flex-col space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-600 hover:to-purple-600 transition-all duration-300 shadow-lg">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Reenviar email de verificación
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full border border-gray-300 text-gray-700 py-3 px-4 rounded-lg font-semibold hover:bg-gray-50 transition-all duration-300">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Cerrar Sesión
            </button>
        </form>
    </div>
</x-guest-layout>