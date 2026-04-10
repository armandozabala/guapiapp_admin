<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guapi — Reservas online para tu negocio</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="antialiased" style="background:#f0f2f8">

{{-- ── Nav ─────────────────────────────────────────────── --}}
<header class="bg-white border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between">
        <span class="text-xl font-black text-indigo-600 tracking-tight">Guapi</span>
        <div class="flex items-center gap-3">
            @if(Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                        Ir al panel →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-slate-600 hover:text-slate-900 transition">
                        Iniciar sesión
                    </a>
                    @if(Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition">
                        Comenzar gratis
                    </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</header>

{{-- ── Hero ─────────────────────────────────────────────── --}}
<section style="background: linear-gradient(150deg, #312e81 0%, #4338ca 50%, #6366f1 100%)">
    <div class="max-w-4xl mx-auto px-5 py-20 text-center">
        <span class="inline-flex items-center gap-2 text-xs font-bold text-indigo-200 uppercase tracking-widest mb-6 bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
            <span style="width:6px;height:6px;border-radius:50%;background:#6ee7b7;display:inline-block"></span>
            Reservas online en tiempo real
        </span>
        <h1 class="text-4xl sm:text-5xl font-black text-white leading-tight mb-5" style="letter-spacing:-0.02em">
            Gestiona tu negocio,<br>
            <span style="color:#a5b4fc">tus sedes y tu equipo</span>
        </h1>
        <p class="text-lg text-indigo-200 max-w-2xl mx-auto mb-8 leading-relaxed">
            Guapi permite que tus clientes reserven online 24/7. Soporta múltiples sucursales, empleados con agendas independientes y horarios personalizados por sede.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            @if(Route::has('register'))
            <a href="{{ route('register') }}"
               class="bg-white text-indigo-700 font-bold px-6 py-3 rounded-xl hover:bg-indigo-50 transition text-sm"
               style="box-shadow: 0 4px 20px rgba(0,0,0,0.2)">
                Crear cuenta gratis →
            </a>
            @endif
            @if(Route::has('login'))
            <a href="{{ route('login') }}"
               class="text-white/80 hover:text-white font-medium px-6 py-3 rounded-xl border border-white/20 hover:border-white/40 transition text-sm">
                Ya tengo cuenta
            </a>
            @endif
        </div>
    </div>
</section>

{{-- ── Features ─────────────────────────────────────────── --}}
<section class="max-w-6xl mx-auto px-5 py-16">

    <div class="text-center mb-12">
        <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Todo lo que necesita tu negocio</h2>
        <p class="text-slate-500 text-sm">Desde una sede hasta múltiples sucursales con equipos independientes</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

        {{-- Sucursales --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Múltiples sucursales</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Cada sede tiene su propio portal de reservas, horario de atención y configuración independiente. Tus clientes eligen la más conveniente.
            </p>
        </div>

        {{-- Empleados --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-violet-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Equipo por sede</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Asigna empleados a cada sucursal. Los clientes pueden elegir con quién quieren su cita, o reservar con el primero disponible.
            </p>
        </div>

        {{-- Horarios --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Horarios independientes</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Cada sede define sus propios días y horarios de atención. Configurá también la anticipación mínima para aceptar reservas.
            </p>
        </div>

        {{-- Reservas online --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Reservas 24/7</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Tus clientes reservan cuando quieran desde su celular. Sin llamadas, sin mensajes — solo un link y listo.
            </p>
        </div>

        {{-- Agenda admin --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Agenda visual</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Panel de administración con calendario por día, semana o mes. Filtrá por sede, empleado o servicio para ver todo de un vistazo.
            </p>
        </div>

        {{-- Servicios --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-100" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
            <div class="w-11 h-11 rounded-xl bg-rose-50 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-1.5">Servicios por sede</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Cada sucursal ofrece sus propios servicios con duración y precio. El cliente solo ve lo disponible en la sede que eligió.
            </p>
        </div>

    </div>
</section>

{{-- ── How it works ────────────────────────────────────────── --}}
<section class="max-w-3xl mx-auto px-5 pb-16">
    <div class="bg-white rounded-2xl border border-slate-100 p-8" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06)">
        <h2 class="text-xl font-extrabold text-slate-900 mb-6 text-center">¿Cómo funciona?</h2>
        <div class="space-y-5">
            @foreach([
                ['1', 'Creás tu negocio y configurás las sedes', 'Agregá cada sucursal con su dirección, horarios y servicios propios.'],
                ['2', 'Asignás tu equipo', 'Cada empleado pertenece a una sede y tiene su propio link de reserva.'],
                ['3', 'Compartís el link con tus clientes', 'Ellos eligen sede, servicio, profesional y horario — todo en menos de 1 minuto.'],
                ['4', 'Gestionás todo desde el panel', 'Calendario, historial, pagos y bloqueos de agenda en un solo lugar.'],
            ] as [$n, $title, $desc])
            <div class="flex items-start gap-4">
                <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-bold text-sm flex items-center justify-center shrink-0">
                    {{ $n }}
                </div>
                <div>
                    <p class="font-semibold text-slate-900 text-sm">{{ $title }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Footer ───────────────────────────────────────────────── --}}
<footer class="border-t border-slate-200 bg-white">
    <div class="max-w-6xl mx-auto px-5 py-6 flex items-center justify-between text-xs text-slate-400">
        <span class="font-bold text-slate-600">Guapi</span>
        <span>© {{ date('Y') }} · Todos los derechos reservados</span>
    </div>
</footer>

</body>
</html>
