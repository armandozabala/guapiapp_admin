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
    $isSuperAdmin = auth()->user()->isSuperAdmin();
    $isAdmin      = auth()->user()->isAdmin();
    $accent       = $isSuperAdmin ? 'bg-rose-500' : 'bg-indigo-500';
    $indicator    = $isSuperAdmin ? 'border-rose-400' : 'border-indigo-400';

    // Link classes
    $on  = 'text-white border-b-2 ' . $indicator;
    $off = 'text-gray-400 hover:text-gray-100 border-b-2 border-transparent hover:border-white/20';
    $lnk = 'flex items-center gap-2 px-3.5 h-full text-sm font-medium transition-all duration-150 whitespace-nowrap';
@endphp

<header class="hidden md:flex items-center bg-gray-900 h-14 shrink-0 z-30 px-4 gap-0"
        x-data="{ userOpen: false, negociosOpen: false, negociosPos: { top:0, left:0 }, configOpen: false, configPos: { top:0, left:0 }, reportesOpen: false, reportesPos: { top:0, left:0 } }"
        @click.outside="userOpen = false; negociosOpen = false; configOpen = false; reportesOpen = false">

    {{-- ── Logo ──────────────────────────────────────────── --}}
    <a href="{{ route('dashboard') }}" wire:navigate
       class="flex items-center gap-2.5 pr-5 mr-4 h-full shrink-0">
        <div class="w-8 h-8 {{ $accent }} rounded-xl flex items-center justify-center shadow-sm shrink-0">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <span class="text-white font-bold text-base tracking-tight">Guapi</span>
    </a>

    {{-- ── Nav links ─────────────────────────────────────── --}}
    <nav class="flex items-stretch gap-0 flex-1 h-full overflow-x-auto">

        @if($isSuperAdmin)

            <a href="{{ route('dashboard') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('dashboard') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('superadmin.tenants') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('superadmin.tenants') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                Organizaciones
            </a>
            <a href="{{ route('superadmin.clients') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('superadmin.clients') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Negocios
            </a>
            <a href="{{ route('superadmin.users') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('superadmin.users') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Usuarios
            </a>
            <a href="{{ route('superadmin.stats') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('superadmin.stats') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Trazabilidad
            </a>
            <a href="{{ route('superadmin.settings') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('superadmin.settings') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Configuración
            </a>

        @else

            <a href="{{ route('dashboard') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('dashboard') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('inbox') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('inbox') ? $on : $off }}">
                <div class="relative shrink-0">
                    <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <livewire:inbox.inbox-badge />
                </div>
                Bandeja
            </a>
            <a href="{{ route('calendar') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('calendar') ? $on : $off }}">
                <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Agenda
            </a>
            {{-- Dropdown Reportes --}}
            @if(auth()->user()->hasPermission('view_reports'))
            <div class="relative flex items-stretch h-full">
                <button
                    @click="
                        if (!reportesOpen) {
                            const r = $el.getBoundingClientRect();
                            reportesPos = { top: r.bottom + 4, left: r.left };
                        }
                        reportesOpen = !reportesOpen
                    "
                    class="{{ $lnk }} {{ request()->routeIs('reports.*') ? $on : $off }}">
                    <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Reportes
                    <svg class="w-3 h-3 opacity-60 transition-transform duration-150 shrink-0" :class="reportesOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <template x-teleport="body">
                    <div x-show="reportesOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.97]"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         @click.outside="reportesOpen = false"
                         :style="`position:fixed; top:${reportesPos.top}px; left:${reportesPos.left}px; z-index:9999;`"
                         class="w-60 bg-gray-900 rounded-2xl shadow-2xl shadow-black/60 border border-gray-700/60 p-2 overflow-hidden">

                        <a href="{{ route('reports.negocios') }}" wire:navigate @click="reportesOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('reports.negocios') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('reports.negocios') ? '!bg-indigo-600/30' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Negocios</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Actividad por negocio</div>
                            </div>
                        </a>

                        <a href="{{ route('reports.servicios') }}" wire:navigate @click="reportesOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('reports.servicios') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('reports.servicios') ? '!bg-indigo-600/30' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Servicios</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Rendimiento por servicio</div>
                            </div>
                        </a>

                        <a href="{{ route('reports.empleados') }}" wire:navigate @click="reportesOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('reports.empleados') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('reports.empleados') ? '!bg-indigo-600/30' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Profesionales</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Actividad del equipo</div>
                            </div>
                        </a>

                        <a href="{{ route('reports.cobros') }}" wire:navigate @click="reportesOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('reports.cobros') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('reports.cobros') ? '!bg-indigo-600/30' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Cobros</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Pagos y facturación</div>
                            </div>
                        </a>
                    </div>
                </template>
            </div>
            @endif
            {{-- Dropdown Negocios --}}
            @if(auth()->user()->hasPermission('manage_businesses') || auth()->user()->hasPermission('manage_employees') || auth()->user()->hasPermission('manage_services'))
            <div class="relative flex items-stretch h-full">
                <button
                    @click="
                        if (!negociosOpen) {
                            const r = $el.getBoundingClientRect();
                            negociosPos = { top: r.bottom + 4, left: r.left };
                        }
                        negociosOpen = !negociosOpen
                    "
                    class="{{ $lnk }} {{ request()->routeIs('clients.*') || request()->routeIs('professionals.*') || request()->routeIs('services.*') ? $on : $off }}">
                    <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Negocios
                    <svg class="w-3 h-3 opacity-60 transition-transform duration-150 shrink-0" :class="negociosOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <template x-teleport="body">
                    <div x-show="negociosOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.97]"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         @click.outside="negociosOpen = false"
                         :style="`position:fixed; top:${negociosPos.top}px; left:${negociosPos.left}px; z-index:9999;`"
                         class="w-60 bg-gray-900 rounded-2xl shadow-2xl shadow-black/60 border border-gray-700/60 p-2 overflow-hidden">

                        @if(auth()->user()->hasPermission('manage_businesses'))
                        <a href="{{ route('clients.index') }}" wire:navigate @click="negociosOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('clients.*') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 text-base group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('clients.*') ? '!bg-indigo-600/30' : '' }}">
                                🏢
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Negocios</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Info y sucursales</div>
                            </div>
                        </a>
                        @endif

                        @if(auth()->user()->hasPermission('manage_employees'))
                        <a href="{{ route('professionals.index') }}" wire:navigate @click="negociosOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('professionals.*') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 text-base group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('professionals.*') ? '!bg-indigo-600/30' : '' }}">
                                👤
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Profesionales</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Gestionar equipo</div>
                            </div>
                        </a>
                        @endif

                        @if(auth()->user()->hasPermission('manage_services'))
                        <a href="{{ route('services.index') }}" wire:navigate @click="negociosOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                               {{ request()->routeIs('services.*') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 text-base group-hover:bg-gray-700 transition-colors
                                {{ request()->routeIs('services.*') ? '!bg-indigo-600/30' : '' }}">
                                ✂️
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold leading-tight">Servicios</div>
                                <div class="text-xs text-gray-500 mt-0.5 leading-tight">Catálogo y categorías</div>
                            </div>
                        </a>
                        @endif
                    </div>
                </template>
            </div>
            @endif

            @if($isAdmin)
                <a href="{{ route('customers.index') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('customers.*') ? $on : $off }}">
                    <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Clientes
                </a>
            @endif

        @endif

    </nav>

    {{-- ── Config (engranaje) ────────────────────────────────── --}}
    @if(!$isSuperAdmin && ($isAdmin || auth()->user()->hasPermission('manage_users')))
    <div class="relative shrink-0 ml-1">
        <button @click="
                if (!configOpen) {
                    const r = $el.getBoundingClientRect();
                    configPos = { top: r.bottom + 4, left: r.right - 240 };
                }
                configOpen = !configOpen
            "
            class="flex items-center justify-center w-9 h-9 rounded-xl hover:bg-white/[0.07] transition-colors
                {{ request()->routeIs('users.index') || request()->routeIs('roles.index') || request()->routeIs('settings') ? 'text-white bg-white/10' : 'text-gray-400 hover:text-gray-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </button>

        <template x-teleport="body">
            <div x-show="configOpen"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.97]"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @click.outside="configOpen = false"
                 :style="`position:fixed; top:${configPos.top}px; left:${configPos.left}px; z-index:9999;`"
                 class="w-60 bg-gray-900 rounded-2xl shadow-2xl shadow-black/60 border border-gray-700/60 p-2 overflow-hidden">

                @if(auth()->user()->hasPermission('manage_users'))
                <a href="{{ route('users.index') }}" wire:navigate @click="configOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                       {{ request()->routeIs('users.index') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                    <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                        {{ request()->routeIs('users.index') ? '!bg-indigo-600/30' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold leading-tight">Usuarios</div>
                        <div class="text-xs text-gray-500 mt-0.5 leading-tight">Gestionar accesos</div>
                    </div>
                </a>

                @if(Route::has('roles.index'))
                <a href="{{ route('roles.index') }}" wire:navigate @click="configOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                       {{ request()->routeIs('roles.index') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                    <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                        {{ request()->routeIs('roles.index') ? '!bg-indigo-600/30' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold leading-tight">Roles</div>
                        <div class="text-xs text-gray-500 mt-0.5 leading-tight">Permisos y accesos</div>
                    </div>
                </a>
                @endif
                @endif

                <div class="my-1 h-px bg-gray-800"></div>

                <a href="{{ route('settings') }}" wire:navigate @click="configOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors group
                       {{ request()->routeIs('settings') ? 'bg-indigo-600/20 text-white' : 'text-gray-300 hover:text-white hover:bg-white/[0.07]' }}">
                    <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center shrink-0 group-hover:bg-gray-700 transition-colors
                        {{ request()->routeIs('settings') ? '!bg-indigo-600/30' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold leading-tight">Ajustes</div>
                        <div class="text-xs text-gray-500 mt-0.5 leading-tight">Configuración general</div>
                    </div>
                </a>
            </div>
        </template>
    </div>
    @endif

    {{-- ── Usuario ────────────────────────────────────────── --}}
    <div class="relative shrink-0 ml-2">

        <button @click="userOpen = !userOpen"
                class="flex items-center gap-2.5 pl-3 pr-2 py-1.5 rounded-xl hover:bg-white/[0.07] transition-colors group">

            {{-- Avatar --}}
            <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center {{ $accent }} shrink-0 shadow-sm">
                @if(auth()->user()->avatar_path)
                    <img src="{{ asset('uploads/' . auth()->user()->avatar_path) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-white text-xs font-bold select-none">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>

            {{-- Nombre + rol --}}
            <div class="text-left min-w-0">
                <div class="text-sm font-semibold text-gray-200 leading-tight truncate max-w-[120px]">
                    {{ auth()->user()->name }}
                </div>
                <div class="text-[10px] leading-tight truncate max-w-[120px] {{ $isSuperAdmin ? 'text-rose-400' : 'text-gray-500' }}">
                    {{ $isSuperAdmin ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin' : (auth()->user()->assignedRole?->name ?? 'Usuario')) }}
                </div>
            </div>

            {{-- Chevron --}}
            <svg class="w-3.5 h-3.5 text-gray-600 group-hover:text-gray-400 shrink-0 transition-transform duration-150"
                 :class="userOpen ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        {{-- Dropdown --}}
        <div x-show="userOpen"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 top-[calc(100%+6px)] w-64 bg-gray-900 rounded-2xl shadow-2xl shadow-black/60 overflow-hidden z-50 border border-gray-800">

            {{-- Cabecera --}}
            <div class="px-4 pt-4 pb-3 flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl overflow-hidden flex items-center justify-center {{ $accent }} shrink-0 shadow-sm">
                    @if(auth()->user()->avatar_path)
                        <img src="{{ asset('uploads/' . auth()->user()->avatar_path) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-white text-lg font-bold select-none">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                    <div class="text-gray-400 text-xs truncate mt-0.5">{{ auth()->user()->email }}</div>
                    <span class="inline-block mt-1.5 text-[10px] font-semibold px-2 py-0.5 rounded-full
                        {{ $isSuperAdmin ? 'bg-rose-500 text-white' : ($isAdmin ? 'bg-indigo-600 text-white' : 'bg-gray-700 text-gray-300') }}">
                        {{ $isSuperAdmin ? 'Super Admin' : ($isAdmin ? 'Admin' : (auth()->user()->assignedRole?->name ?? 'Usuario')) }}
                    </span>
                </div>
            </div>

            {{-- Opciones --}}
            <div class="px-2 py-2 space-y-0.5">
                @if(Route::has('profile'))
                    <a href="{{ route('profile') }}" wire:navigate @click="userOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-300 hover:text-white hover:bg-gray-800 transition-colors">
                        <div class="w-7 h-7 rounded-lg bg-gray-800 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        Mi perfil
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-400 hover:text-red-300 hover:bg-red-950 transition-colors">
                        <div class="w-7 h-7 rounded-lg bg-gray-800 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        Cerrar sesión
                    </button>
                </form>
            </div>

        </div>
    </div>

</header>
