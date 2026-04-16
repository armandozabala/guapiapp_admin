<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar — {{ $client->name }} · Guapi</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        * { font-family: 'Inter', sans-serif; }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="min-h-screen" style="background:#eef2f7">

{{-- ══════════════════════════════════════════════════════
     HERO — blurred background + compact overlay
══════════════════════════════════════════════════════ --}}
@php $addr = !empty($branch) ? $branch->address : $client->address; @endphp
<div class="relative overflow-hidden" style="min-height: 230px">

    {{-- Blurred background layer --}}
    @if($client->logo_path)
        <img src="{{ $client->logo_url }}" alt=""
             aria-hidden="true"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(22px);transform:scale(1.15);opacity:0.75">
    @endif

    {{-- Gradient overlay (always applied, doubles as fallback when no logo) --}}
    <div style="position:absolute;inset:0;background:linear-gradient(170deg,rgba(30,27,75,0.72) 0%,rgba(67,56,202,0.82) 60%,rgba(49,46,129,0.88) 100%)"></div>

    {{-- Content --}}
    <div class="relative max-w-xl mx-auto px-5 pt-14 pb-8 flex flex-col items-center text-center">

        {{-- Medium icon --}}
        <div class="mb-4" style="margin-top:4px">
            @if($client->logo_path)
                <img src="{{ $client->logo_url }}"
                     alt="{{ $client->name }}"
                     style="width:68px;height:68px;border-radius:20px;object-fit:cover;box-shadow:0 8px 32px rgba(0,0,0,0.35);border:2px solid rgba(255,255,255,0.25)">
            @else
                <div style="width:68px;height:68px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:28px;color:#fff;background:rgba(255,255,255,0.2);box-shadow:0 8px 32px rgba(0,0,0,0.3);border:2px solid rgba(255,255,255,0.25)">
                    {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                </div>
            @endif
        </div>

        {{-- Business name --}}
        <h1 style="font-size:22px;font-weight:800;color:#ffffff;line-height:1.2;margin-bottom:10px;letter-spacing:-0.01em">
            {{ $client->name }}
        </h1>

        {{-- Online badge --}}
        <span class="inline-flex items-center gap-2 pulse-badge"
              style="padding:5px 14px;border-radius:999px;font-size:11px;font-weight:600;color:#fff;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.28);margin-bottom:12px">
            <span class="pulse-dot" style="width:7px;height:7px;border-radius:50%;background:#6ee7b7;display:inline-block;flex-shrink:0"></span>
            Reservas online disponibles
        </span>

        {{-- Description (max 2 lines) --}}
        @if($client->description)
        <p style="color:rgba(199,210,254,0.9);font-size:13px;line-height:1.55;max-width:280px;margin-bottom:10px;
                  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
            {{ $client->description }}
        </p>
        @endif

        {{-- Branch badge (solo cuando hay sucursal específica seleccionada) --}}
        @if(!empty($branch))
        <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);border-radius:999px;padding:4px 12px;margin-bottom:8px">
            <svg style="width:11px;height:11px;flex-shrink:0;color:rgba(199,210,254,0.85)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span style="font-size:11px;font-weight:600;color:rgba(224,231,255,0.95)">
                {{ $branch->is_main ? 'Sede principal' : $branch->name }}
            </span>
        </div>
        @endif

        {{-- Address --}}
        @if($addr)
        <a href="https://maps.google.com/?q={{ urlencode($addr) }}"
           target="_blank" rel="noopener"
           style="display:inline-flex;align-items:center;gap:6px;color:rgba(199,210,254,0.85);font-size:12px;text-decoration:none;margin-bottom:4px">
            <svg style="width:13px;height:13px;flex-shrink:0;color:rgba(199,210,254,0.7)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            {{ $addr }}
        </a>
        @endif

        {{-- Staff locked info --}}
        @if(!empty($staffMember))
        @php $sIn = collect(explode(' ', $staffMember->name))->take(2)->map(fn($w)=>strtoupper(substr($w,0,1)))->implode(''); @endphp
        <div style="margin-top:14px;display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.22);border-radius:16px;padding:10px 16px">
            @if($staffMember->avatar_path)
                <img src="{{ asset('uploads/'.$staffMember->avatar_path) }}"
                     alt="{{ $staffMember->name }}"
                     style="width:36px;height:36px;border-radius:10px;object-fit:cover;border:2px solid rgba(255,255,255,0.25);flex-shrink:0">
            @else
                <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;flex-shrink:0;border:2px solid rgba(255,255,255,0.25);background-color:{{ $staffMember->color ?? '#4f46e5' }}">{{ $sIn ?: '?' }}</div>
            @endif
            <div style="text-align:left">
                <p style="font-size:10px;font-weight:700;color:rgba(199,210,254,0.8);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px">Tu especialista</p>
                <p style="font-size:13px;font-weight:600;color:#fff">{{ $staffMember->name }}</p>
            </div>
        </div>
        @endif

        {{-- Scroll hint --}}
        <div style="margin-top:18px">
            <svg class="animate-bounce" style="width:18px;height:18px;color:rgba(199,210,254,0.7)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════════════
     BOOKING SECTION
══════════════════════════════════════════════════════ --}}
<div class="mx-auto px-4 pb-12" style="max-width: 600px; margin-top: -16px; position: relative; z-index: 10">

    {{-- Wizard card --}}
    <div class="bg-white rounded-3xl overflow-hidden"
         style="box-shadow: 0 24px 64px rgba(79,70,229,0.18), 0 4px 20px rgba(0,0,0,0.07)">
        <livewire:portal.booking-wizard
            :client="$client"
            :branch="$branch ?? null"
            :staff-member="$staffMember ?? null" />
    </div>

    {{-- Footer --}}
    <p class="text-center text-xs text-slate-400 mt-6">
        Powered by <span class="font-semibold text-slate-500">Guapi</span>
    </p>
</div>

@livewireScripts
</body>
</html>
