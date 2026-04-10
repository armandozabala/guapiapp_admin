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
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
        .pulse-dot { animation: pulse-dot 1.8s ease-in-out infinite; }
        body { background-color: #020617; }
    </style>
</head>
<body class="min-h-screen">

    {{-- Background gradient + blobs --}}
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none"
         style="background: linear-gradient(135deg, #020617 0%, #0f0a2e 50%, #020617 100%)">
        <div class="absolute -top-60 -right-60 w-[500px] h-[500px] rounded-full"
             style="background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 70%)"></div>
        <div class="absolute top-1/2 -left-40 w-80 h-80 rounded-full"
             style="background: radial-gradient(circle, rgba(139,92,246,0.12) 0%, transparent 70%)"></div>
        <div class="absolute -bottom-40 right-1/3 w-72 h-72 rounded-full"
             style="background: radial-gradient(circle, rgba(79,70,229,0.12) 0%, transparent 70%)"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col">

        {{-- ── Top navbar ──────────────────────────────────────────────── --}}
        <nav style="background: rgba(2,6,23,0.7); border-bottom: 1px solid rgba(255,255,255,0.06); backdrop-filter: blur(16px);">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center gap-3">
                @if($client->logo_path)
                    <img src="{{ $client->logo_url }}"
                         class="w-9 h-9 rounded-xl object-cover shrink-0"
                         alt="{{ $client->name }}">
                @else
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 bg-indigo-600 text-white">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <span class="font-bold text-white text-sm truncate flex-1">{{ $client->name }}</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0"
                      style="background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.2); color: #6ee7b7;">
                    <span class="pulse-dot w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Reservas online
                </span>
            </div>
        </nav>

        {{-- ── Main ───────────────────────────────────────────────────── --}}
        <div class="flex-1 flex justify-center px-4 sm:px-6 py-8 lg:py-12">
            <div class="w-full max-w-5xl flex flex-col lg:flex-row gap-8 items-start">

                {{-- ── Left sidebar (desktop only) ──────────────────────── --}}
                <aside class="hidden lg:block w-72 xl:w-80 shrink-0">
                    <div class="sticky top-8 space-y-3">

                        {{-- Identity --}}
                        <div class="rounded-2xl p-5"
                             style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(10px)">
                            @if($client->logo_path)
                                <img src="{{ $client->logo_url }}"
                                     class="w-14 h-14 rounded-2xl object-cover mb-4 shadow-xl"
                                     alt="{{ $client->name }}">
                            @else
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-extrabold text-xl mb-4 bg-indigo-600 text-white shadow-xl">
                                    {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                                </div>
                            @endif
                            <h2 class="text-base font-bold text-white leading-snug">{{ $client->name }}</h2>
                            @if($client->description)
                                <p class="text-sm leading-relaxed mt-2" style="color: #94a3b8">{{ $client->description }}</p>
                            @endif
                        </div>

                        {{-- Staff locked --}}
                        @if(!empty($staffMember))
                        @php $sIn = collect(explode(' ', $staffMember->name))->take(2)->map(fn($w)=>strtoupper(substr($w,0,1)))->implode(''); @endphp
                        <div class="rounded-2xl p-4"
                             style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(10px)">
                            <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color: #64748b">Tu especialista</p>
                            <div class="flex items-center gap-3">
                                @if($staffMember->avatar_path)
                                    <img src="{{ asset('uploads/'.$staffMember->avatar_path) }}" alt="{{ $staffMember->name }}"
                                         class="w-10 h-10 rounded-xl object-cover shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 text-white"
                                         style="background-color: {{ $staffMember->color ?? '#4f46e5' }}">{{ $sIn ?: '?' }}</div>
                                @endif
                                <div>
                                    <p class="font-semibold text-sm text-white">{{ $staffMember->name }}</p>
                                    @if($staffMember->phone)
                                        <p class="text-xs mt-0.5" style="color: #64748b">{{ $staffMember->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Address --}}
                        @php $addr = !empty($branch) ? $branch->address : $client->address; @endphp
                        @if($addr)
                        <a href="https://maps.google.com/?q={{ urlencode($addr) }}"
                           target="_blank" rel="noopener"
                           class="flex items-start gap-3 rounded-2xl p-4 transition-all group block"
                           style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(10px)"
                           onmouseover="this.style.background='rgba(255,255,255,0.08)'"
                           onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5"
                                 style="background: rgba(99,102,241,0.2)">
                                <svg class="w-4 h-4" style="color:#818cf8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider mb-0.5" style="color:#475569">
                                    @if(!empty($branch)) {{ $branch->name }} @else Ubicación @endif
                                </p>
                                <p class="text-sm leading-snug" style="color:#cbd5e1">{{ $addr }}</p>
                                <p class="text-xs mt-1 transition-colors" style="color:#475569">Ver en Google Maps →</p>
                            </div>
                        </a>
                        @endif

                        <p class="text-center text-xs pt-1" style="color: #334155">Powered by Guapi</p>
                    </div>
                </aside>

                {{-- ── Right: wizard card ────────────────────────────────── --}}
                <div class="flex-1 min-w-0">

                    {{-- Mobile business header --}}
                    <div class="lg:hidden flex items-center gap-3 mb-5">
                        @if($client->logo_path)
                            <img src="{{ $client->logo_url }}"
                                 class="w-10 h-10 rounded-xl object-cover shrink-0"
                                 alt="{{ $client->name }}">
                        @else
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base shrink-0 bg-indigo-600 text-white">
                                {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-bold text-white text-sm leading-tight">{{ $client->name }}</p>
                            @if($client->description)
                                <p class="text-xs truncate mt-0.5" style="color:#94a3b8">{{ $client->description }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Wizard --}}
                    <div class="bg-white rounded-2xl overflow-hidden"
                         style="box-shadow: 0 25px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05)">
                        <livewire:portal.booking-wizard
                            :client="$client"
                            :branch="$branch ?? null"
                            :staff-member="$staffMember ?? null" />
                    </div>

                    <p class="lg:hidden text-center text-xs mt-5" style="color:#334155">Powered by Guapi</p>
                </div>

            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
