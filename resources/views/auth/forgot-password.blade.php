<x-guest-layout>
    <div class="text-center mb-8">
        <i class="fas fa-key text-5xl text-blue-500 mb-4"></i>
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Restablecer Contraseña</h2>
        <p class="text-gray-600">Ingresa tu email para recibir el enlace de restablecimiento</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <p>Te enviaremos un enlace seguro para que puedas crear una nueva contraseña.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-envelope mr-2 text-blue-500"></i>
                Correo Electrónico
            </label>
            <input 
                id="email" 
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus
                placeholder="tu@email.com"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col space-y-4">
            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-600 hover:to-purple-600 transition-all duration-300 shadow-lg">
                <i class="fas fa-paper-plane mr-2"></i>
                Enviar enlace de restablecimiento
            </button>

            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-500 transition-colors text-center">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver al inicio de sesión
            </a>
        </div>
    </form>
</x-guest-layout>