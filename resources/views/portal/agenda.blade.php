<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda — {{ $client->name }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="max-w-lg mx-auto py-8 px-4">

        {{-- Header --}}
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📅 {{ $client->name }}</h1>
            <p class="text-gray-500 text-sm mt-1">Agenda del día</p>
        </div>

        {{-- Navegación de fechas --}}
        <div class="flex items-center justify-between bg-white rounded-xl border p-3 mb-6">
            <a href="?date={{ $prevDate }}"
               class="p-2 rounded-lg hover:bg-gray-100 text-gray-500">←</a>
            <div class="text-center">
                <div class="font-semibold">{{ $currentDate->isoFormat('dddd') }}</div>
                <div class="text-sm text-gray-500">{{ $currentDate->isoFormat('D [de] MMMM YYYY') }}</div>
            </div>
            <a href="?date={{ $nextDate }}"
               class="p-2 rounded-lg hover:bg-gray-100 text-gray-500">→</a>
        </div>

        {{-- Lista de citas --}}
        <div class="space-y-3">
            @forelse($appointments as $appointment)
                <div class="bg-white border rounded-xl p-4 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="font-semibold text-gray-800">
                                {{ $appointment->contact->name ?? 'Cliente' }}
                            </div>
                            <div class="text-sm text-gray-500 mt-0.5">
                                {{ $appointment->service->name }}
                            </div>
                            @if($appointment->notes)
                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->notes }}
                                </div>
                            @endif
                        </div>
                        <div class="text-right shrink-0 ml-4">
                            <div class="font-medium text-green-600">
                                {{ $appointment->scheduled_at->format('H:i') }}
                            </div>
                            <div class="text-xs text-gray-400">
                                hasta {{ $appointment->ends_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 text-gray-400">
                    <div class="text-5xl mb-3">✨</div>
                    <p class="font-medium">Sin citas para este día</p>
                </div>
            @endforelse
        </div>

        <p class="text-center text-xs text-gray-300 mt-8">Solo lectura • No compartir esta URL</p>

    </div>

</body>
</html>
