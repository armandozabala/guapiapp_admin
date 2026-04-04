<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email    = '';
    public string $password = '';
    public bool   $remember = false;

    public function login(): void
    {
        $this->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:1'],
        ]);

        if (! auth()->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Las credenciales no son correctas.');
            return;
        }

        Session::regenerate();

        $this->redirect(route('dashboard'), navigate: false);
    }
}; ?>

<div>

    {{-- Encabezado --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Bienvenido de vuelta</h2>
        <p class="text-sm text-gray-500 mt-1">Ingresa tus credenciales para continuar</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="login" class="space-y-5">

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                Correo electrónico
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                </div>
                <input wire:model="email"
                    id="email" type="email" name="email"
                    required autofocus autocomplete="username"
                    placeholder="correo@ejemplo.com"
                    class="w-full pl-9 pr-4 py-2.5 bg-white border @error('email') border-red-400 @else border-gray-300 @enderror
                           rounded-lg text-sm text-gray-900
                           focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent
                           placeholder-gray-400 transition">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div x-data="{ show: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Contraseña
                </label>
                <a href="{{ route('password.request') }}"
                    class="text-xs text-green-600 hover:text-green-700 font-medium transition">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input wire:model="password"
                    id="password"
                    type="password"
                    x-bind:type="show ? 'text' : 'password'"
                    name="password"
                    required autocomplete="current-password"
                    placeholder="Tu contraseña"
                    class="w-full pl-9 pr-10 py-2.5 bg-white border @error('password') border-red-400 @else border-gray-300 @enderror
                           rounded-lg text-sm text-gray-900
                           focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent
                           placeholder-gray-400 transition">
                <button type="button" x-on:click="show = !show"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Recordarme --}}
        <div class="flex items-center">
            <input wire:model="remember" id="remember" type="checkbox" name="remember"
                class="w-4 h-4 border-gray-300 rounded text-green-600 focus:ring-green-500 cursor-pointer">
            <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer select-none">
                Mantener sesión iniciada
            </label>
        </div>

        {{-- Botón --}}
        <button type="submit"
            class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600
                   text-white font-semibold py-2.5 px-4 rounded-lg transition
                   focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2
                   disabled:opacity-60"
            wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="login">Ingresar</span>
            <span wire:loading wire:target="login" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Ingresando...
            </span>
        </button>

    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        ¿No tenés cuenta?
        <a href="{{ route('register.organization') }}" class="text-green-600 hover:text-green-700 font-semibold transition">
            Crear organización
        </a>
    </p>

    @if(app()->environment('local'))
    <div class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg">
        <p class="text-xs text-gray-500 text-center font-medium mb-1">Credenciales de demo</p>
        <div class="flex flex-col items-center gap-1 text-xs text-gray-600">
            <span><span class="text-gray-400">Superadmin:</span> superadmin@admin.com / admin123</span>
            <span><span class="text-gray-400">Admin:</span> admin@admin.com / admin123</span>
        </div>
    </div>
    @endif

</div>
