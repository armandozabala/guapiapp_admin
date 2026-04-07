<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($state === 'pending') Confirmá tu reserva
        @elseif($state === 'already_confirmed') Reserva ya confirmada
        @else Reserva cancelada
        @endif
        — {{ $appointment->client->name }}
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>body { font-family: 'Roboto', sans-serif; background: #f1f3f4; }</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">

        {{-- Header --}}
        <div class="p-8 text-center
            @if($state === 'pending') bg-gradient-to-br from-amber-400 to-amber-600
            @elseif($state === 'already_confirmed') bg-gradient-to-br from-blue-500 to-blue-700
            @else bg-gradient-to-br from-red-400 to-red-600
            @endif">

            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                @if($state === 'pending')
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                @elseif($state === 'already_confirmed')
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @endif
            </div>

            <h1 class="text-xl font-bold text-white leading-tight">
                @if($state === 'pending') ¿Confirmás tu reserva?
                @elseif($state === 'already_confirmed') ¡Tu reserva ya está confirmada!
                @else Esta reserva fue cancelada
                @endif
            </h1>
            <p class="text-white/80 text-sm mt-2">{{ $appointment->client->name }}</p>
        </div>

        {{-- Details --}}
        <div class="p-6">
            <div class="space-y-3 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Servicio</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $appointment->service->name }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Fecha y hora</p>
                        <p class="font-semibold text-gray-900 text-sm capitalize">
                            {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY') }}
                        </p>
                        <p class="text-amber-600 font-bold text-base">{{ $appointment->scheduled_at->format('H:i') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Duración</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $appointment->service->duration_minutes }} min</p>
                    </div>
                </div>

                @if($appointment->service->price)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Precio</p>
                        <p class="font-semibold text-gray-900 text-sm">${{ number_format($appointment->service->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endif

                @if($appointment->client->address)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Lugar</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $appointment->client->address }}</p>
                    </div>
                </div>
                @endif
            </div>

            {{-- CTA o mensaje según estado --}}
            @if($state === 'pending')
                <form method="POST" action="{{ route('appointment.confirm.do', $appointment->confirmation_token) }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700
                               text-white font-bold py-3 px-6 rounded-xl transition-all text-sm shadow-md hover:shadow-lg">
                        ✅ Confirmar mi reserva
                    </button>
                </form>
            @elseif($state === 'already_confirmed')
                <div class="p-3 bg-blue-50 rounded-xl border border-blue-100 text-center">
                    <p class="text-sm text-blue-700 font-medium">
                        Tu reserva ya fue confirmada. ¡Te esperamos!
                    </p>
                    @if($appointment->confirmed_by && $appointment->confirmed_by !== ($appointment->contact->name ?? ''))
                        <p class="text-xs text-blue-500 mt-1">Confirmada por el negocio</p>
                    @endif
                </div>
            @else
                <div class="p-3 bg-red-50 rounded-xl border border-red-100 text-center">
                    <p class="text-sm text-red-600">
                        Esta reserva fue cancelada. Si querés reagendar, contactá directamente al negocio.
                    </p>
                </div>
            @endif
        </div>

        <div class="px-6 pb-6 text-center">
            <p class="text-xs text-gray-400">Powered by AgendaApp</p>
        </div>
    </div>
</div>

</body>
</html>
