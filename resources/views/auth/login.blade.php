<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar — Guapi</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased h-screen overflow-hidden bg-white">

<div class="flex h-full">

    {{-- Panel izquierdo --}}
    <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 flex-col justify-between bg-gray-900 px-12 py-10 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-violet-500/5 rounded-full blur-3xl"></div>
        </div>
        <div class="relative flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="text-white font-bold text-xl tracking-tight">Guapi</span>
        </div>
        <div class="relative space-y-6">
            <h1 class="text-4xl font-bold text-white leading-tight">
                Gestiona todos tus<br>
                <span class="text-indigo-400">negocios en un solo lugar</span>
            </h1>
            <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                Bandeja de mensajes unificada, agenda de citas y portal para tus clientes — todo en un solo lugar.
            </p>
        </div>
        <div class="relative text-xs text-gray-600">
            &copy; {{ date('Y') }} Guapi · Todos los derechos reservados
        </div>
    </div>

    {{-- Panel derecho: formulario --}}
    <div class="flex-1 flex flex-col items-center justify-center px-6 sm:px-12 bg-white">
        <div class="w-full max-w-sm">

            {{-- Logo mobile (solo visible cuando el panel izquierdo está oculto) --}}
            <div class="lg:hidden flex flex-col items-center mb-8">
                <div class="w-14 h-14 bg-indigo-500 rounded-2xl flex items-center justify-center shadow-lg mb-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-900 tracking-tight">Guapi</span>
                <p class="text-sm text-gray-400 mt-1">Panel de administración</p>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Bienvenido de vuelta</h2>
                <p class="text-sm text-gray-500 mt-1">Ingresa tus credenciales para continuar</p>
            </div>

            {{-- Error general --}}
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Formulario HTML puro --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Correo electrónico
                    </label>
                    <input
                        id="email" type="email" name="email"
                        value="{{ old('email') }}"
                        required autofocus autocomplete="email"
                        placeholder="correo@ejemplo.com"
                        class="w-full px-4 py-2.5 bg-white border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }}
                               rounded-lg text-sm text-gray-900
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               placeholder-gray-400 transition">
                </div>

                {{-- Contraseña --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Contraseña
                        </label>
                        <a href="{{ route('password.request') }}"
                            class="text-xs text-indigo-600 hover:text-indigo-700 font-medium transition">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                    <div class="relative">
                        <input
                            id="password" type="password" name="password"
                            required autocomplete="current-password"
                            placeholder="Tu contraseña"
                            class="w-full px-4 py-2.5 pr-10 bg-white border border-gray-300 rounded-lg text-sm text-gray-900
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                   placeholder-gray-400 transition">
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 transition">
                            <svg id="eye-show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7
                                       -1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7
                                       a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878
                                       l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59
                                       m0 0A9.953 9.953 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.025 10.025
                                       0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <script>
                    function togglePassword() {
                        var input = document.getElementById('password');
                        var eyeShow = document.getElementById('eye-show');
                        var eyeHide = document.getElementById('eye-hide');
                        if (input.type === 'password') {
                            input.type = 'text';
                            eyeShow.classList.add('hidden');
                            eyeHide.classList.remove('hidden');
                        } else {
                            input.type = 'password';
                            eyeShow.classList.remove('hidden');
                            eyeHide.classList.add('hidden');
                        }
                    }
                </script>

                {{-- Recordarme --}}
                <div class="flex items-center">
                    <input id="remember" type="checkbox" name="remember"
                        class="w-4 h-4 border-gray-300 rounded text-green-600 focus:ring-indigo-500 cursor-pointer">
                    <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer select-none">
                        Mantener sesión iniciada
                    </label>
                </div>

                {{-- Botón --}}
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold
                           py-2.5 px-4 rounded-lg transition
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Ingresar
                </button>

            </form>

            @if(app()->environment('local'))
            <div class="mt-6 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                <p class="text-xs text-gray-500 text-center font-medium mb-1">Credenciales de demo</p>
                <div class="flex flex-col items-center gap-1 text-xs text-gray-600">
                    <span><span class="text-gray-400">Superadmin:</span> superadmin@admin.com / admin123</span>
                    <span><span class="text-gray-400">Admin:</span> admin@admin.com / admin123</span>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>

</body>
</html>
