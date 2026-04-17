<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Guapi') }}</title>

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="flex flex-col h-screen overflow-hidden">

            <livewire:layout.navigation />

            {{-- Sub-nav mobile: pestañas de Reportes --}}
            @auth
            @if(request()->routeIs('reports.*') && !auth()->user()->isSuperAdmin())
            <div class="md:hidden bg-white border-b border-gray-200 shrink-0 overflow-x-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <div class="flex gap-1.5 px-3 py-2 w-max">
                    <a href="{{ route('reports.negocios') }}" wire:navigate
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border transition shrink-0
                           {{ request()->routeIs('reports.negocios') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Negocios
                    </a>
                    <a href="{{ route('reports.servicios') }}" wire:navigate
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border transition shrink-0
                           {{ request()->routeIs('reports.servicios') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Servicios
                    </a>
                    <a href="{{ route('reports.empleados') }}" wire:navigate
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border transition shrink-0
                           {{ request()->routeIs('reports.empleados') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Profesionales
                    </a>
                    <a href="{{ route('reports.cobros') }}" wire:navigate
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border transition shrink-0
                           {{ request()->routeIs('reports.cobros') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Cobros
                    </a>
                </div>
            </div>
            @endif
            @endauth

            @if (isset($header))
                <header class="bg-white border-b border-gray-200 px-6 py-4 shrink-0">
                    {{ $header }}
                </header>
            @endif

            <main class="flex-1 overflow-auto pb-16 md:pb-0">
                {{ $slot }}
            </main>

        </div>

        <livewire:toasts />

        @auth
        <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-gray-900 border-t border-gray-800 flex items-stretch h-16 overflow-x-auto snap-x snap-mandatory [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @if(auth()->user()->isSuperAdmin())
                @php $active = 'text-rose-400'; $inactive = 'text-gray-500'; @endphp
                <a href="{{ route('dashboard') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('dashboard') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Inicio</span>
                </a>
                <a href="{{ route('superadmin.tenants') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('superadmin.tenants') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <span>Orgs</span>
                </a>
                <a href="{{ route('superadmin.clients') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('superadmin.clients') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Negocios</span>
                </a>
                <a href="{{ route('superadmin.users') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('superadmin.users') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Usuarios</span>
                </a>
                <a href="{{ route('superadmin.settings') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('superadmin.settings') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Config</span>
                </a>
            @else
                @php $active = 'text-indigo-400'; $inactive = 'text-gray-500'; @endphp
                <a href="{{ route('dashboard') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('dashboard') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Inicio</span>
                </a>

                @if(auth()->user()->hasPermission('view_whatsapp'))
                <a href="{{ route('inbox') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('inbox') ? $active : $inactive }}">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <livewire:inbox.inbox-badge />
                    </div>
                    <span>Bandeja</span>
                </a>
                @endif

                @if(auth()->user()->hasPermission('view_agenda'))
                <a href="{{ route('calendar') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('calendar') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Agenda</span>
                </a>
                @endif

                @if(auth()->user()->hasPermission('manage_employees'))
                <a href="{{ route('professionals.index') }}" wire:navigate
                   class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('professionals.*') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Equipo</span>
                </a>
                @endif

                @if(auth()->user()->hasPermission('manage_services'))
                <a href="{{ route('services.index') }}" wire:navigate
                   class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('services.*') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span>Servicios</span>
                </a>
                @endif

                @if(auth()->user()->hasPermission('view_reports'))
                <a href="{{ route('reports.negocios') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('reports.*') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Reportes</span>
                </a>
                @endif

                <a href="{{ route('settings') }}" wire:navigate class="shrink-0 basis-0 grow min-w-[68px] snap-start flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('settings') || request()->routeIs('clients.*') || request()->routeIs('users.index') || request()->routeIs('roles.index') || request()->routeIs('profile') ? $active : $inactive }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Config</span>
                </a>
            @endif
        </nav>
        @endauth

        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    </body>
</html>
