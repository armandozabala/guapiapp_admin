<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

@php
    $isSuperAdmin  = auth()->user()->isSuperAdmin();
    $isAdmin       = auth()->user()->isAdmin();
    $accent        = $isSuperAdmin ? 'bg-rose-500' : 'bg-indigo-500';
    $activeLink    = 'bg-white/10 text-white';
    $inactiveLink  = 'text-gray-400 hover:text-white hover:bg-white/5';
    $base          = 'flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium transition-all duration-150 whitespace-nowrap';

    $configActive  = request()->routeIs('settings')
                  || request()->routeIs('clients.*')
                  || request()->routeIs('users.index');
@endphp

<header class="hidden md:flex items-center bg-gray-900 border-b border-white/[0.04] h-14 shrink-0 px-4 gap-1 z-30">

    {{-- ── Logo ──────────────────────────────────────────── --}}
    <a href="{{ route('dashboard') }}" wire:navigate
       class="flex items-center gap-2.5 shrink-0 mr-3 group">
        <div class="w-8 h-8 {{ $accent }} rounded-lg flex items-center justify-center shadow-sm group-hover:opacity-90 transition-opacity">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <span class="text-white font-bold text-sm tracking-tight">Guapi</span>
        @if($isSuperAdmin)
            <span class="text-[10px] font-semibold bg-rose-500/25 text-rose-300 px-1.5 py-0.5 rounded-full leading-none">SA</span>
        @endif
    </a>

    <div class="w-px h-6 bg-white/10 shrink-0 mr-1"></div>

    {{-- ── Links ─────────────────────────────────────────── --}}
    <nav class="flex items-center gap-0.5 flex-1 overflow-x-auto scrollbar-hide">

        @if($isSuperAdmin)

            <a href="{{ route('dashboard') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('dashboard') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('superadmin.tenants') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('superadmin.tenants') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                Organizaciones
            </a>
            <a href="{{ route('superadmin.clients') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('superadmin.clients') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Negocios
            </a>
            <a href="{{ route('superadmin.users') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('superadmin.users') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Usuarios
            </a>
            <a href="{{ route('superadmin.stats') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('superadmin.stats') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Trazabilidad
            </a>
            <a href="{{ route('superadmin.settings') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('superadmin.settings') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Configuración
            </a>

        @else

            <a href="{{ route('dashboard') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('dashboard') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('inbox') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('inbox') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Bandeja
            </a>
            <a href="{{ route('calendar') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('calendar') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Agenda
            </a>
            <a href="{{ route('reports.payments') }}" wire:navigate
               class="{{ $base }} {{ request()->routeIs('reports.payments') ? $activeLink : $inactiveLink }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Cobros
            </a>

            @if($isAdmin)
                {{-- Config dropdown --}}
                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button @click="open = !open"
                        class="{{ $base }} {{ $configActive ? $activeLink : $inactiveLink }} cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Configuración
                        <svg class="w-3 h-3 shrink-0 transition-transform duration-150 ml-0.5" :class="open ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 top-full mt-1 w-44 bg-gray-800 border border-white/10 rounded-xl shadow-xl overflow-hidden z-50 p-1">
                        <a href="{{ route('clients.index') }}" wire:navigate @click="open = false"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors
                               {{ request()->routeIs('clients.*') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/5' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Negocios
                        </a>
                        <a href="{{ route('users.index') }}" wire:navigate @click="open = false"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors
                               {{ request()->routeIs('users.index') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/5' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Usuarios
                        </a>
                        <a href="{{ route('settings') }}" wire:navigate @click="open = false"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors
                               {{ request()->routeIs('settings') ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white hover:bg-white/5' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                            Ajustes
                        </a>
                    </div>
                </div>
            @endif

        @endif

    </nav>

    {{-- ── Usuario ────────────────────────────────────────── --}}
    <div x-data="{ open: false }" @click.outside="open = false" class="relative shrink-0 ml-2">
        <button @click="open = !open"
            class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-white/5 transition-all">
            <div class="w-7 h-7 rounded-full overflow-hidden flex items-center justify-center {{ $accent }} shrink-0 shadow-sm">
                @if(auth()->user()->avatar_path)
                    <img src="{{ asset('uploads/' . auth()->user()->avatar_path) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-white text-[11px] font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
            </div>
            <span class="text-sm font-medium text-gray-300 max-w-[120px] truncate hidden lg:block">{{ auth()->user()->name }}</span>
            <svg class="w-3.5 h-3.5 shrink-0 text-gray-500 transition-transform duration-150"
                 :class="open ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 top-full mt-1 w-52 bg-gray-800 border border-white/10 rounded-xl shadow-xl overflow-hidden z-50">
            <div class="px-4 py-3 border-b border-white/[0.06]">
                <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                <div class="text-gray-400 text-xs truncate mt-0.5">{{ auth()->user()->email }}</div>
                @if($isSuperAdmin)
                    <span class="mt-1.5 inline-block text-[10px] font-semibold bg-rose-500/20 text-rose-300 px-1.5 py-0.5 rounded-full leading-none">Super Admin</span>
                @endif
            </div>
            <div class="p-1">
                @if(Route::has('profile'))
                <a href="{{ route('profile') }}" wire:navigate @click="open = false"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Mi perfil
                </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-gray-300 hover:text-red-300 hover:bg-red-500/10 transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

</header>
