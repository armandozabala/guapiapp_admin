<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cita — {{ $client->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>body { font-family: 'Figtree', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="bg-gray-900 text-white">
        <div class="max-w-lg mx-auto px-4 pt-8 pb-6">
            <div class="flex items-center gap-3">
                @if($client->logo_path)
                    <img src="{{ Storage::url($client->logo_path) }}"
                         class="w-12 h-12 rounded-2xl object-cover shadow-lg shrink-0" alt="{{ $client->name }}">
                @else
                    <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg shrink-0">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h1 class="text-lg font-bold leading-tight">{{ $client->name }}</h1>
                    <p class="text-gray-400 text-xs mt-0.5">Reservá tu cita en línea</p>
                </div>
            </div>
            @if($client->description)
                <p class="text-gray-300 text-sm mt-3 leading-relaxed">{{ $client->description }}</p>
            @endif
        </div>
    </div>

    {{-- Wizard --}}
    <div class="max-w-lg mx-auto px-4 py-6">
        <div class="bg-white rounded-2xl shadow-sm p-5">
            <livewire:portal.booking-wizard :client="$client" />
        </div>
    </div>

    @livewireScripts
</body>
</html>
