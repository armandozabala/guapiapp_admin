<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cita — {{ $client->name }} · Guapi</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body { font-family: 'Roboto', 'Figtree', sans-serif; background: #f1f3f4; }
        h1,h2,h3 { font-family: 'Google Sans', 'Figtree', sans-serif; }
    </style>
</head>
<body class="min-h-screen">

    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- ── Left panel / Mobile header ─────────────────────── --}}
        <div class="lg:w-[28rem] lg:min-h-screen flex-shrink-0" style="background: linear-gradient(160deg, #4a90d9 0%, #2c6fba 60%, #1e5199 100%)">
            <div class="lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto relative">

                {{-- Desktop: gradient panel --}}
                <div class="hidden lg:flex flex-col h-full">

                    <div class="flex flex-col flex-1 p-8">

                        {{-- Logo --}}
                        <div class="mb-6">
                            @if($client->logo_path)
                                <img src="{{ $client->logo_url }}"
                                     class="w-20 h-20 rounded-2xl object-cover shadow-2xl border-2 border-white/25" alt="{{ $client->name }}">
                            @else
                                <div class="w-20 h-20 rounded-2xl flex items-center justify-center font-bold text-3xl shadow-2xl border-2 border-white/25 bg-white text-blue-700">
                                    {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        {{-- Business name --}}
                        <h1 class="text-2xl font-bold text-white leading-tight mb-2">{{ $client->name }}</h1>

                        {{-- Badge --}}
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/15 text-white border border-white/25 w-fit mb-6">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Reserva en línea
                        </span>

                        {{-- Divider --}}
                        <div class="border-t border-white/15 mb-6"></div>

                        {{-- Staff member info (when booking via staff link) --}}
                        @if(!empty($staffMember))
                        <div class="mb-6 p-4 rounded-2xl bg-white/10 border border-white/20">
                            <p class="text-xs font-semibold text-blue-200 uppercase tracking-widest mb-3">Tu especialista</p>
                            <div class="flex items-center gap-3">
                                @if($staffMember->avatar_path)
                                    <img src="{{ asset('uploads/' . $staffMember->avatar_path) }}"
                                         alt="{{ $staffMember->name }}"
                                         class="w-14 h-14 rounded-2xl object-cover border-2 border-white/30 shadow-lg shrink-0">
                                @else
                                    @php
                                        $sInitials = collect(explode(' ', $staffMember->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode('');
                                    @endphp
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-bold text-xl border-2 border-white/30 shadow-lg shrink-0 text-white"
                                         style="background-color: {{ $staffMember->color ?? '#6366f1' }}">
                                        {{ $sInitials ?: '?' }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-white text-base leading-tight">{{ $staffMember->name }}</p>
                                    @if($staffMember->phone)
                                        <p class="text-xs text-blue-200 mt-0.5">{{ $staffMember->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($client->description)
                            <div class="mb-6">
                                <p class="text-xs font-semibold text-blue-200 uppercase tracking-widest mb-2">Sobre nosotros</p>
                                <p class="text-sm text-blue-100 leading-relaxed">{{ $client->description }}</p>
                            </div>
                        @endif

                        @php $addressDisplay = !empty($branch) ? $branch->address : $client->address; @endphp
                        @if($addressDisplay)
                            <a href="https://maps.google.com/?q={{ urlencode($addressDisplay) }}"
                               target="_blank" rel="noopener"
                               class="flex items-start gap-3 p-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all group">
                                <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-0.5">
                                        @if(!empty($branch)) {{ $branch->name }} @else Ubicación @endif
                                    </p>
                                    <p class="text-sm text-white leading-snug">{{ $addressDisplay }}</p>
                                    <p class="text-xs text-blue-300 mt-1 group-hover:text-white transition-colors">Ver en Google Maps →</p>
                                </div>
                            </a>
                        @endif

                        {{-- Spacer + footer --}}
                        <div class="flex-1"></div>
                        <p class="text-xs text-blue-300/60 mt-8">Powered by AgendaApp</p>
                    </div>
                </div>

                {{-- Mobile: gradient banner --}}
                <div class="lg:hidden" style="background: linear-gradient(135deg, #4a90d9 0%, #1e5199 100%)">
                    <div class="px-5 pt-6 pb-4 flex gap-4 items-start">
                        {{-- Logo --}}
                        @if($client->logo_path)
                            <img src="{{ $client->logo_url }}"
                                 class="w-14 h-14 rounded-2xl object-cover shadow-lg border-2 border-white/30 shrink-0" alt="{{ $client->name }}">
                        @else
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-blue-700 font-bold text-2xl shadow-lg border-2 border-white/30 shrink-0 bg-white">
                                {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Info --}}
                        <div class="min-w-0 flex-1 pt-0.5">
                            <h1 class="text-base font-bold text-white leading-tight">{{ $client->name }}</h1>
                            @php $mobileAddress = !empty($branch) ? $branch->address : $client->address; @endphp
                            @if($mobileAddress)
                                <p class="text-xs text-blue-200 mt-1 truncate">{{ $mobileAddress }}</p>
                            @endif
                            <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-medium bg-white/20 text-white border border-white/25">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Reserva en línea
                            </span>
                        </div>
                    </div>

                    {{-- Staff member row (prominent, only on staff booking) --}}
                    @if(!empty($staffMember))
                    @php
                        $mInitials = collect(explode(' ', $staffMember->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode('');
                    @endphp
                    <div class="mx-5 mb-4 flex items-center gap-3 bg-white/15 border border-white/25 rounded-2xl px-4 py-3">
                        @if($staffMember->avatar_path)
                            <img src="{{ asset('uploads/' . $staffMember->avatar_path) }}"
                                 alt="{{ $staffMember->name }}"
                                 class="w-12 h-12 rounded-xl object-cover border-2 border-white/30 shadow shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-lg text-white border-2 border-white/30 shadow shrink-0"
                                 style="background-color: {{ $staffMember->color ?? '#6366f1' }}">
                                {{ $mInitials ?: '?' }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold text-blue-200 uppercase tracking-wider mb-0.5">Tu especialista</p>
                            <p class="font-bold text-white text-sm leading-tight">{{ $staffMember->name }}</p>
                            @if($staffMember->phone)
                                <p class="text-xs text-blue-200 mt-0.5">{{ $staffMember->phone }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Right panel: Wizard ─────────────────────────────── --}}
        <div class="flex-1 flex items-start justify-center p-3 lg:p-10 bg-gray-50">
            <div class="w-full max-w-xl bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <livewire:portal.booking-wizard :client="$client" :branch="$branch ?? null" :staff-member="$staffMember ?? null" />
            </div>
        </div>

    </div>

    @livewireScripts
</body>
</html>
