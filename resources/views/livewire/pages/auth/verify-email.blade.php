<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    {{-- Ícono --}}
    <div class="flex justify-center mb-6">
        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
    </div>

    {{-- Título --}}
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Verificá tu correo</h2>
        <p class="text-sm text-gray-500 mt-2">
            Te enviamos un enlace de confirmación a
            <span class="font-medium text-gray-700">{{ auth()->user()->email }}</span>.
            Hacé clic en el enlace para activar tu cuenta.
        </p>
    </div>

    {{-- Alerta de reenvío --}}
    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Correo de verificación reenviado correctamente.
        </div>
    @endif

    {{-- Acciones --}}
    <div class="space-y-3">
        <button wire:click="sendVerification"
            class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600
                   text-white font-semibold py-2.5 px-4 rounded-lg transition
                   focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="sendVerification">Reenviar correo de verificación</span>
            <span wire:loading wire:target="sendVerification" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Enviando...
            </span>
        </button>

        <button wire:click="logout" type="button"
            class="w-full py-2.5 px-4 text-sm text-gray-500 hover:text-gray-700 transition text-center">
            Cerrar sesión
        </button>
    </div>
</div>
