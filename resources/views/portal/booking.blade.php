<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cita — {{ $client->name }}</title>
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

        {{-- ── Left panel: Business info ───────────────────── --}}
        <div class="lg:w-80 lg:min-h-screen bg-white border-r border-gray-200 flex-shrink-0">
            <div class="p-8 lg:sticky lg:top-0">

                {{-- Logo --}}
                <div class="mb-6">
                    @if($client->logo_path)
                        <img src="{{ Storage::url($client->logo_path) }}"
                             class="w-20 h-20 rounded-2xl object-cover shadow-md" alt="{{ $client->name }}">
                    @else
                        <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-white font-bold text-3xl shadow-md"
                             style="background: linear-gradient(135deg, #1a73e8, #0d47a1)">
                            {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                {{-- Business name --}}
                <h1 class="text-xl font-semibold text-gray-900 leading-tight mb-1">{{ $client->name }}</h1>

                @if($client->description)
                    <p class="text-sm text-gray-500 leading-relaxed mt-2">{{ $client->description }}</p>
                @endif

                @if($client->address)
                    <div class="flex items-start gap-2 mt-4 text-sm text-gray-500">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $client->address }}</span>
                    </div>
                @endif

                {{-- Divider --}}
                <div class="border-t border-gray-100 my-6"></div>

                {{-- Calendar icon decorative --}}
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Reserva tu cita en línea</span>
                </div>
            </div>
        </div>

        {{-- ── Right panel: Wizard ─────────────────────────── --}}
        <div class="flex-1 flex items-start justify-center p-4 lg:p-10">
            <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <livewire:portal.booking-wizard :client="$client" />
            </div>
        </div>

    </div>

    @livewireScripts
</body>
</html>
