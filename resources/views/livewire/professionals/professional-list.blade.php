<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Profesionales</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona el equipo de trabajo</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Filtro de negocio --}}
    @if($clients->count() > 1)
    <div class="mb-4 flex items-center gap-3">
        <label class="text-sm text-gray-600 font-medium">Negocio:</label>
        <select wire:model.live="filterClientId"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
            <option value="">Todos</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    {{-- Lista --}}
    <div class="space-y-3">
        @forelse($professionals as $professional)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-sm transition">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full shrink-0 overflow-hidden flex items-center justify-center font-semibold text-sm text-white"
                         style="{{ $professional->avatar_path ? '' : 'background-color: '.$professional->color.';' }}">
                        @if($professional->avatar_path)
                            <img src="{{ asset('uploads/' . $professional->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($professional->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm">{{ $professional->name }}</span>
                            <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $professional->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $professional->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $professional->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $professional->client?->name }}
                            @if($professional->branch) · {{ $professional->branch->name }} @endif
                        </div>
                        @if($professional->services->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @foreach($professional->services->take(3) as $service)
                                    <span class="text-xs px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-full">{{ $service->name }}</span>
                                @endforeach
                                @if($professional->services->count() > 3)
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full">+{{ $professional->services->count() - 3 }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                    <button wire:click="openEdit({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $professional->active ? 'Desactivar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm font-medium">No hay profesionales todavía</p>
                <p class="text-xs mt-1">Agrega tu primer profesional para comenzar</p>
            </div>
        @endforelse
    </div>

    {{-- Modal crear/editar con tabs --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data="{ tab: 'perfil' }"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header con avatar --}}
                <div class="flex items-center gap-4 px-6 py-5 border-b shrink-0">
                    {{-- Avatar con overlay de cámara --}}
                    <label class="relative cursor-pointer shrink-0 group">
                        <div class="w-16 h-16 rounded-full overflow-hidden flex items-center justify-center font-bold text-2xl text-white ring-2 ring-gray-100 shadow-sm"
                             style="background-color: {{ $color ?: '#6366f1' }}">
                            @if($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif($existingPhoto)
                                <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                            @else
                                {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                            @endif
                        </div>
                        {{-- Overlay de cámara al hacer hover --}}
                        <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <input wire:model="photo" type="file" accept="image/*" class="hidden">
                    </label>

                    {{-- Nombre + subtítulo --}}
                    <div class="flex-1 min-w-0">
                        <h2 class="text-base font-semibold text-gray-900">
                            {{ $editingId ? 'Editar profesional' : 'Nuevo profesional' }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-0.5 truncate">
                            {{ $name ?: ($editingId ? 'Sin nombre' : 'Agrega un nuevo integrante al equipo') }}
                        </p>
                        <p class="text-[10px] text-gray-300 mt-1">Click en el avatar para cambiar foto · PNG, JPG · máx 2MB</p>
                    </div>

                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Tabs --}}
                <div class="flex gap-0 px-6 border-b border-gray-200 shrink-0">
                    <button type="button" @click="tab = 'perfil'"
                        class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'perfil' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Perfil
                    </button>
                    <button type="button" @click="tab = 'asignacion'"
                        class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'asignacion' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Asignación
                    </button>
                    <button type="button" @click="tab = 'servicios'"
                        class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'servicios' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Servicios
                        @if(count($selectedServiceIds) > 0)
                            <span class="ml-1.5 inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold bg-indigo-100 text-indigo-600 rounded-full">{{ count($selectedServiceIds) }}</span>
                        @endif
                    </button>
                    <button type="button" @click="tab = 'horario'"
                        class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'horario' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Horario
                    </button>
                </div>

                {{-- Form (todos los campos están en el DOM, los tabs solo controlan visibilidad) --}}
                <div class="overflow-y-auto flex-1">
                    <form wire:submit="save" id="prof-form-modal">

                        {{-- ── TAB: Perfil ── --}}
                        <div x-show="tab === 'perfil'" class="px-6 py-5 space-y-4">

                            {{-- Nombre --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Ej: María García"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Teléfono --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Teléfono</label>
                                <div class="flex gap-2">
                                    <select wire:model="phoneCode"
                                        class="w-28 shrink-0 border border-gray-300 rounded-lg px-2 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                        @foreach(['+57'=>'🇨🇴 +57','+1'=>'🇺🇸 +1','+52'=>'🇲🇽 +52','+34'=>'🇪🇸 +34','+44'=>'🇬🇧 +44','+55'=>'🇧🇷 +55','+54'=>'🇦🇷 +54','+56'=>'🇨🇱 +56','+51'=>'🇵🇪 +51'] as $c => $l)
                                            <option value="{{ $c }}">{{ $l }}</option>
                                        @endforeach
                                    </select>
                                    <input wire:model="phoneNumber" type="tel" placeholder="300 123 4567"
                                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                </div>
                            </div>

                            {{-- Biografía --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Biografía
                                    <span class="text-gray-400 font-normal">(opcional)</span>
                                </label>
                                <textarea wire:model="bio" rows="3"
                                    placeholder="Especialidades, años de experiencia, formación..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none"></textarea>
                                <p class="text-xs text-gray-400 mt-1 text-right">{{ strlen($bio) }} / 500</p>
                                @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Color identificador --}}
                            <div class="pt-1 border-t border-gray-100">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Color identificador</label>
                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach(['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9'] as $swatch)
                                    <button type="button"
                                        wire:click="$set('color', '{{ $swatch }}')"
                                        class="w-7 h-7 rounded-full border-2 transition-all"
                                        style="background-color: {{ $swatch }}; border-color: {{ $color === $swatch ? '#1e293b' : 'transparent' }}; box-shadow: {{ $color === $swatch ? '0 0 0 2px white, 0 0 0 4px '.$swatch : 'none' }};">
                                    </button>
                                    @endforeach
                                    <label class="relative w-7 h-7 rounded-full overflow-hidden border-2 border-dashed border-gray-300 hover:border-gray-400 cursor-pointer transition-all"
                                           style="{{ !in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']) ? 'background-color:'.$color.'; border-color:#1e293b; box-shadow: 0 0 0 2px white, 0 0 0 4px '.$color : '' }}">
                                        <input type="color" wire:model.live="color" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                        @if(in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']))
                                        <svg class="w-3.5 h-3.5 text-gray-400 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                        </svg>
                                        @endif
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- ── TAB: Asignación ── --}}
                        <div x-show="tab === 'asignacion'" class="px-6 py-5 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Negocio <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="clientId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    <option value="">Selecciona un negocio</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                                @error('clientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Sucursal</label>
                                <select wire:model="branchId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition
                                        {{ !$clientId ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ !$clientId ? 'disabled' : '' }}>
                                    <option value="">Sede principal (por defecto)</option>
                                    @if($clientId)
                                        @foreach($this->branchesForSelectedClient as $branch)
                                            <option value="{{ $branch->id }}">
                                                {{ $branch->name }}{{ $branch->is_main ? ' (Principal)' : '' }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if(!$clientId)
                                        Seleccioná primero un negocio
                                    @else
                                        Sin selección → se asigna a la sede principal
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- ── TAB: Servicios ── --}}
                        <div x-show="tab === 'servicios'" class="px-6 py-5">
                            @if(!$clientId)
                                <div class="text-center py-10 text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <p class="text-sm font-medium">Asigná un negocio primero</p>
                                    <p class="text-xs mt-1">Los servicios disponibles dependen del negocio</p>
                                    <button type="button" @click="tab = 'asignacion'"
                                        class="mt-3 text-sm text-indigo-600 hover:text-indigo-700 font-medium transition">
                                        Ir a Asignación →
                                    </button>
                                </div>
                            @elseif($this->servicesForSelectedClient->isEmpty())
                                <div class="text-center py-10 text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-sm font-medium">Sin servicios en este negocio</p>
                                    <p class="text-xs mt-1">Creá servicios en la sección de Servicios</p>
                                </div>
                            @else
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Servicios que realiza
                                    @if(count($selectedServiceIds) > 0)
                                        <span class="ml-1 text-xs font-normal text-indigo-600">({{ count($selectedServiceIds) }} seleccionados)</span>
                                    @endif
                                </label>
                                <div class="space-y-1.5">
                                    @foreach($this->servicesForSelectedClient as $service)
                                        <label class="flex items-center gap-3 p-2.5 rounded-lg cursor-pointer border transition
                                            {{ in_array((string)$service->id, $selectedServiceIds) ? 'bg-indigo-50 border-indigo-200' : 'bg-gray-50 border-transparent hover:border-gray-200' }}">
                                            <input type="checkbox"
                                                wire:model="selectedServiceIds"
                                                value="{{ $service->id }}"
                                                class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                                            <div class="flex-1 min-w-0">
                                                <span class="text-sm {{ in_array((string)$service->id, $selectedServiceIds) ? 'text-indigo-700 font-medium' : 'text-gray-700' }} truncate block">
                                                    {{ $service->name }}
                                                </span>
                                            </div>
                                            <span class="text-xs {{ in_array((string)$service->id, $selectedServiceIds) ? 'text-indigo-500' : 'text-gray-400' }} shrink-0">
                                                {{ $service->duration_label }}
                                                @if($service->price !== null) · ${{ number_format((float)$service->price, 0, ',', '.') }} @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </form>

                    {{-- ── TAB: Horario ── --}}
                    <div x-show="tab === 'horario'" class="px-6 py-5">
                        <p class="text-xs text-gray-400 mb-4">Activá los días disponibles y definí el horario de atención.</p>

                        <div class="rounded-xl border border-gray-200 overflow-hidden">
                            @foreach([0=>'Dom',1=>'Lun',2=>'Mar',3=>'Mié',4=>'Jue',5=>'Vie',6=>'Sáb'] as $i => $dayShort)
                            @php $isActive = $scheduleDays[$i]['active'] ?? false; @endphp
                            <div class="flex items-center gap-3 px-4 py-3 transition
                                {{ $isActive ? 'bg-green-50' : 'bg-white' }}
                                {{ $i < 6 ? 'border-b border-gray-100' : '' }}">

                                {{-- Toggle verde cuando activo --}}
                                <label class="cursor-pointer shrink-0">
                                    <div class="relative">
                                        <input type="checkbox" wire:model.live="scheduleDays.{{ $i }}.active" class="sr-only peer">
                                        <div class="w-9 h-5 rounded-full transition-colors
                                            {{ $isActive ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform
                                            {{ $isActive ? 'translate-x-4' : '' }}"></div>
                                    </div>
                                </label>

                                {{-- Nombre del día --}}
                                <span class="text-sm w-8 shrink-0 font-medium
                                    {{ $isActive ? 'text-green-700' : 'text-gray-400' }}">
                                    {{ $dayShort }}
                                </span>

                                {{-- Horas o estado --}}
                                @if($isActive)
                                <div class="flex items-center gap-2 flex-1 justify-end">
                                    <div class="flex items-center gap-1.5 bg-white rounded-lg border border-green-200 px-2 py-1.5 shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <input wire:model="scheduleDays.{{ $i }}.opens_at" type="time"
                                            class="text-sm text-gray-700 font-medium outline-none bg-transparent w-[4.5rem]">
                                    </div>
                                    <span class="text-gray-300 text-sm font-light">—</span>
                                    <div class="flex items-center gap-1.5 bg-white rounded-lg border border-green-200 px-2 py-1.5 shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <input wire:model="scheduleDays.{{ $i }}.closes_at" type="time"
                                            class="text-sm text-gray-700 font-medium outline-none bg-transparent w-[4.5rem]">
                                    </div>
                                </div>
                                @else
                                <span class="flex-1 text-right text-xs text-gray-300">No disponible</span>
                                @endif
                            </div>
                            @endforeach
                        </div>

                        <button wire:click="saveSchedule" type="button"
                            class="mt-4 w-full bg-green-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2"
                            wire:loading.attr="disabled" wire:loading.class="opacity-70">
                            <svg wire:loading.remove wire:target="saveSchedule" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span wire:loading.remove wire:target="saveSchedule">Guardar horario</span>
                            <span wire:loading wire:target="saveSchedule">Guardando...</span>
                        </button>
                    </div>
                </div>

                {{-- Footer (visible en todos los tabs excepto Horario) --}}
                <div x-show="tab !== 'horario'" class="px-6 py-4 border-t border-gray-100 shrink-0 flex gap-3">
                    <button type="submit" form="prof-form-modal"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70">
                        <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear profesional' }}</span>
                        <span wire:loading>Guardando...</span>
                    </button>
                    <button type="button" wire:click="$set('showForm', false)"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar profesional"
        message="¿Estás seguro de que deseas eliminar este profesional? Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
