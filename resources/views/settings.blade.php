<x-app-layout>
    @php
        $user = auth()->user();
    @endphp

    <div class="p-4 sm:p-6 overflow-auto h-full max-w-4xl">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-gray-900">Configuración</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $user->isSuperAdmin() ? 'Panel de configuración del sistema global' : 'Administra la configuración general del sistema' }}
            </p>
        </div>

        <div class="space-y-6">

            {{-- Perfil --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-start gap-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shrink-0
                            {{ $user->isSuperAdmin() ? 'bg-rose-500' : 'bg-indigo-500' }}">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-gray-900 truncate">{{ $user->name }}</div>
                            <div class="text-sm text-gray-500 truncate">{{ $user->email }}</div>
                            @if($user->isSuperAdmin())
                                <span class="inline-flex mt-1 items-center text-xs font-medium px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">
                                    Super Admin
                                </span>
                            @else
                                <span class="inline-flex mt-1 items-center text-xs font-medium px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700">
                                    Administrador
                                </span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('profile') }}"
                        class="text-sm px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium shrink-0">
                        Editar perfil
                    </a>
                </div>
            </div>

            @if($user->isSuperAdmin())

                {{-- ── VISTA SUPERADMIN ── --}}
                @php
                    $totalTenants      = \App\Models\Tenant::count();
                    $totalClients      = \App\Models\Client::withoutGlobalScopes()->count();
                    $totalUsers        = \App\Models\User::withoutGlobalScopes()->whereIn('role', ['admin','agent'])->count();
                    $totalConversations = \App\Models\Conversation::withoutGlobalScopes()->count();
                @endphp

                {{-- Estadísticas globales --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h2 class="font-semibold text-gray-900 mb-4">Estadísticas globales</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center p-3 bg-purple-50 rounded-lg">
                            <div class="text-2xl font-bold text-purple-700">{{ $totalTenants }}</div>
                            <div class="text-xs text-gray-500 mt-1">Organizaciones</div>
                        </div>
                        <div class="text-center p-3 bg-emerald-50 rounded-lg">
                            <div class="text-2xl font-bold text-emerald-700">{{ $totalClients }}</div>
                            <div class="text-xs text-gray-500 mt-1">Negocios</div>
                        </div>
                        <div class="text-center p-3 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-700">{{ $totalUsers }}</div>
                            <div class="text-xs text-gray-500 mt-1">Usuarios</div>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-700">{{ $totalConversations }}</div>
                            <div class="text-xs text-gray-500 mt-1">Conversaciones</div>
                        </div>
                    </div>
                </div>

                {{-- Accesos rápidos superadmin --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h2 class="font-semibold text-gray-900 mb-4">Accesos rápidos</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <a href="{{ route('superadmin.tenants') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Organizaciones</div>
                                <div class="text-xs text-gray-500">Crear y gestionar tenants</div>
                            </div>
                        </a>
                        <a href="{{ route('superadmin.clients') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Negocios</div>
                                <div class="text-xs text-gray-500">Ver negocios de todas las orgs</div>
                            </div>
                        </a>
                        <a href="{{ route('superadmin.users') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Usuarios</div>
                                <div class="text-xs text-gray-500">Todos los usuarios del sistema</div>
                            </div>
                        </a>
                        <a href="{{ route('superadmin.stats') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Trazabilidad</div>
                                <div class="text-xs text-gray-500">Estadísticas de citas globales</div>
                            </div>
                        </a>
                    </div>
                </div>

            @else

                {{-- ── VISTA ADMIN ── --}}
                @php
                    $totalClients       = \App\Models\Client::count();
                    $totalUsers         = \App\Models\User::count();
                    $totalConversations = \App\Models\Conversation::count();
                    $totalMessages      = \App\Models\Message::count();
                @endphp

                {{-- Estadísticas del sistema --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h2 class="font-semibold text-gray-900 mb-4">Estadísticas del sistema</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-900">{{ $totalClients }}</div>
                            <div class="text-xs text-gray-500 mt-1">Negocios</div>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</div>
                            <div class="text-xs text-gray-500 mt-1">Usuarios</div>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-900">{{ $totalConversations }}</div>
                            <div class="text-xs text-gray-500 mt-1">Conversaciones</div>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-900">{{ $totalMessages }}</div>
                            <div class="text-xs text-gray-500 mt-1">Mensajes</div>
                        </div>
                    </div>
                </div>

                {{-- Accesos rápidos --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h2 class="font-semibold text-gray-900 mb-4">Accesos rápidos</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <a href="{{ route('clients.index') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Negocios</div>
                                <div class="text-xs text-gray-500">Gestionar negocios y tokens</div>
                            </div>
                        </a>
                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Usuarios</div>
                                <div class="text-xs text-gray-500">Administrar agentes y admins</div>
                            </div>
                        </a>
                        <a href="{{ route('profile') }}"
                            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Mi perfil</div>
                                <div class="text-xs text-gray-500">Cambiar contraseña y datos</div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- WhatsApp Config --}}
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden" x-data="{ step: null }">

                    <div class="flex items-center gap-3 p-5 border-b border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.558 4.121 1.533 5.851L.057 23.786a.5.5 0 00.616.637l6.059-1.527A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.907 0-3.698-.51-5.24-1.397l-.373-.222-3.865.974.947-3.77-.239-.386A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-semibold text-gray-900">Configuración de WhatsApp</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Integración con WhatsApp Business API (Meta)</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-5">

                        @php $clientsWA = \App\Models\Client::where('active', true)->get(); @endphp
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-sm font-semibold text-gray-800">Negocios</h3>
                                <a href="{{ route('clients.index') }}" class="text-xs text-green-600 hover:text-green-700 font-medium transition">
                                    Administrar →
                                </a>
                            </div>
                            <div class="space-y-2">
                                @foreach($clientsWA as $wClient)
                                    @php
                                        $hasToken  = !empty($wClient->wa_access_token);
                                        $hasPhoneId = !empty($wClient->phone_number_id);
                                        $ready = $hasToken && $hasPhoneId;
                                    @endphp
                                    <div class="flex items-center gap-3 px-4 py-3 rounded-xl border
                                        {{ $ready ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                                        <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-sm font-bold shrink-0
                                            {{ $ready ? 'bg-green-500' : 'bg-gray-400' }}">
                                            {{ strtoupper(substr($wClient->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $wClient->name }}</div>
                                            <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                                <span class="text-xs flex items-center gap-1 {{ $hasPhoneId ? 'text-green-600' : 'text-gray-400' }}">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $hasPhoneId ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                                                    </svg>
                                                    Phone ID
                                                </span>
                                                <span class="text-xs flex items-center gap-1 {{ $hasToken ? 'text-green-600' : 'text-gray-400' }}">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $hasToken ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                                                    </svg>
                                                    Token
                                                </span>
                                            </div>
                                        </div>
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0
                                            {{ $ready ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                            {{ $ready ? 'Listo' : 'Incompleto' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="text-sm font-semibold text-gray-800">Guía de configuración</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <button @click="step = step === 1 ? null : 1"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition">
                                        <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                                        <span class="flex-1 text-sm font-medium text-gray-800">Crear una app en Meta for Developers</span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="step === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="step === 1" x-collapse class="border-t border-gray-100 bg-gray-50 px-4 py-4 text-sm text-gray-600 space-y-3">
                                        <ol class="space-y-2">
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> Entra a <strong>developers.facebook.com</strong> con tu cuenta de Facebook/Meta.</li>
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> Clic en <strong>"Mis apps"</strong> → <strong>"Crear app"</strong>.</li>
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> Selecciona el tipo <strong>"Empresa"</strong> o <strong>"Business"</strong>.</li>
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> Una vez creada, ve a <strong>"Agregar productos"</strong> y selecciona <strong>WhatsApp</strong>.</li>
                                        </ol>
                                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                                            💡 Necesitas una cuenta de <strong>Meta Business</strong>. Si no tienes una, créala primero de forma gratuita.
                                        </div>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <button @click="step = step === 2 ? null : 2"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition">
                                        <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                                        <span class="flex-1 text-sm font-medium text-gray-800">Obtener el Phone Number ID y Access Token</span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="step === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="step === 2" x-collapse class="border-t border-gray-100 bg-gray-50 px-4 py-4 text-sm text-gray-600 space-y-3">
                                        <ol class="space-y-2">
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> En tu app, ve a <strong>WhatsApp → Configuración de API</strong>.</li>
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> Ahí verás el <strong>Phone Number ID</strong> — es un número largo. <em>No es un teléfono real</em>, es el ID que Meta asigna.</li>
                                            <li class="flex gap-2"><span class="text-blue-500 font-bold shrink-0">→</span> También verás el <strong>Token de acceso temporal</strong> — válido 24 horas, ideal para pruebas.</li>
                                        </ol>
                                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-700">
                                            ⚠️ Para producción, crea un <strong>System User</strong> en Business Manager y genera un token permanente desde allí.
                                        </div>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <button @click="step = step === 3 ? null : 3"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition">
                                        <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                                        <span class="flex-1 text-sm font-medium text-gray-800">Configurar el Webhook en Meta</span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="step === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="step === 3" x-collapse class="border-t border-gray-100 bg-gray-50 px-4 py-4 text-sm text-gray-600 space-y-3">
                                        <p>En tu app de Meta, ve a <strong>WhatsApp → Configuración → Webhooks</strong> y completa:</p>
                                        <div class="space-y-2">
                                            <div>
                                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">URL de devolución de llamada</p>
                                                <div class="flex items-center gap-2" x-data="{ copied: false }">
                                                    <code class="flex-1 text-xs bg-white border border-gray-200 rounded-lg px-3 py-2 font-mono text-gray-700 truncate">
                                                        {{ url('/webhook/whatsapp/{ID_del_negocio}') }}
                                                    </code>
                                                    <button @click="navigator.clipboard.writeText('{{ url('/webhook/whatsapp/') }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                                        class="shrink-0 px-3 py-2 border border-gray-200 rounded-lg text-xs font-medium transition"
                                                        :class="copied ? 'bg-green-50 text-green-700 border-green-200' : 'bg-white text-gray-600 hover:bg-gray-50'">
                                                        <span x-text="copied ? '✓ Copiado' : 'Copiar'"></span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Campos a suscribir</p>
                                                <code class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-lg font-semibold">messages</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <button @click="step = step === 4 ? null : 4"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition">
                                        <span class="w-7 h-7 rounded-full bg-green-500 text-white text-xs font-bold flex items-center justify-center shrink-0">4</span>
                                        <span class="flex-1 text-sm font-medium text-gray-800">Verificar que funciona</span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="step === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="step === 4" x-collapse class="border-t border-gray-100 bg-gray-50 px-4 py-4 text-sm text-gray-600 space-y-3">
                                        <ol class="space-y-2">
                                            <li class="flex gap-2"><span class="text-green-500 font-bold shrink-0">→</span> Desde el número de prueba de Meta, envía un mensaje de WhatsApp a tu número de negocio.</li>
                                            <li class="flex gap-2"><span class="text-green-500 font-bold shrink-0">→</span> El mensaje debe aparecer en la <a href="{{ route('inbox') }}" class="text-green-600 font-semibold hover:underline">Bandeja de entrada</a>.</li>
                                            <li class="flex gap-2"><span class="text-green-500 font-bold shrink-0">→</span> Responde desde la bandeja — si llega al número de WhatsApp, la integración está completa.</li>
                                        </ol>
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-xs text-green-700">
                                            ✅ Si el webhook falla con error 401, verifica que el <strong>Access Token</strong> sea correcto y no haya expirado.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
