<div class="p-3 sm:p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-4 sm:mb-6">
        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Usuarios</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Gestiona administradores y recepcionistas</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Lista --}}
    <div class="space-y-2.5 sm:space-y-3">
        @foreach($users as $user)
            <div class="bg-white border border-gray-200 rounded-xl p-3 sm:p-4 hover:shadow-sm transition">
                <div class="flex items-start gap-3">
                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full shrink-0 overflow-hidden flex items-center justify-center font-semibold text-sm text-white
                        {{ $user->avatar_path ? '' : ($user->isSuperAdmin() ? 'bg-red-500' : ($user->isAdmin() ? 'bg-purple-500' : 'bg-blue-500')) }}">
                        @if($user->avatar_path)
                            <img src="{{ asset('uploads/' . $user->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm truncate flex-1 min-w-0">{{ $user->name }}</span>
                            @if($user->isSuperAdmin())
                                <span class="text-[10px] sm:text-xs font-medium px-2 py-0.5 rounded-full bg-red-100 text-red-700 shrink-0">Super Admin</span>
                            @elseif($user->isAdmin())
                                <span class="text-[10px] sm:text-xs font-medium px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 shrink-0">Admin</span>
                            @else
                                <span class="text-[10px] sm:text-xs font-medium px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 shrink-0 truncate max-w-[140px]">
                                    {{ $user->assignedRole?->name ?? 'Sin rol' }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gray-500 mt-0.5 truncate">
                            <svg class="w-3 h-3 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="truncate">{{ $user->email }}</span>
                        </div>

                        {{-- Scope display --}}
                        @if(!$user->isSuperAdmin())
                            @php
                                $scopeItems = collect();
                                foreach($user->scopeAssignments as $a) {
                                    if($a->client) $scopeItems->push($a->client->name);
                                    elseif($a->branch) $scopeItems->push($a->branch->name . ' (suc.)');
                                }
                            @endphp
                            <div class="flex items-center gap-1 text-xs text-gray-400 mt-0.5 truncate">
                                <svg class="w-3 h-3 shrink-0 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span class="truncate">{{ $scopeItems->join(', ') ?: 'Acceso completo al tenant' }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Botones --}}
                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-1.5 sm:gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-medium px-2 sm:px-2.5 py-1 rounded-full shrink-0
                        {{ $user->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $user->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $user->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    <button wire:click="openEdit({{ $user->id }})"
                        class="flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                        title="Editar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Editar</span>
                    </button>
                    <button wire:click="toggleActive({{ $user->id }})"
                        class="flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                        title="{{ $user->active ? 'Desactivar' : 'Activar' }}">
                        @if($user->active)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="hidden sm:inline">Desactivar</span>
                            <span class="sm:hidden">Pausar</span>
                        @else
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Activar</span>
                        @endif
                    </button>
                    <button wire:click="askDelete({{ $user->id }})"
                        class="flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto sm:px-3 sm:py-1.5 sm:gap-1 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium sm:ml-auto text-xs"
                        title="Eliminar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="hidden sm:inline">Eliminar</span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal formulario --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-4 border-b shrink-0">
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900 truncate">
                            {{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5 truncate">
                            {{ $editingId ? 'Modifica los datos del usuario' : 'Crea un nuevo usuario' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-4 sm:px-6 py-5 sm:py-6">
                    <form wire:submit="save" class="space-y-5">

                        {{-- Avatar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto de perfil</label>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full overflow-hidden shrink-0 bg-indigo-100 flex items-center justify-center">
                                    @if($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($existingAvatar)
                                        <img src="{{ asset('uploads/' . $existingAvatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-indigo-600 text-xl font-bold">{{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}</span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        {{ $existingAvatar || $avatar ? 'Cambiar foto' : 'Subir foto' }}
                                        <input wire:model="avatar" type="file" accept="image/*" class="hidden">
                                    </label>
                                    @if($existingAvatar || $avatar)
                                    <button type="button" wire:click="removeAvatar"
                                        class="inline-flex items-center gap-1.5 text-sm font-medium text-red-500 border border-red-200 rounded-lg px-3 py-2 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Quitar foto
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Nombre + Rol --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Nombre completo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Rol <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="roleId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">Selecciona un rol</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('roleId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="email" type="email" placeholder="correo@ejemplo.com"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Contraseña --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Contraseña
                                @if($editingId)
                                    <span class="text-gray-400 font-normal">(dejar vacío para no cambiar)</span>
                                @else
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>
                            <input wire:model="password" type="password" placeholder="Mínimo 8 caracteres"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Alcance (scope) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Alcance — Negocios y sucursales
                                <span class="text-gray-400 font-normal text-xs">(dejar vacío = acceso completo al tenant)</span>
                            </label>
                            <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-52 overflow-y-auto">
                                @foreach($clients as $client)
                                    @if($client->branches->count() <= 1)
                                        <label class="flex items-center gap-3 text-sm cursor-pointer">
                                            <input type="checkbox" wire:model="scopeClientIds" value="{{ $client->id }}"
                                                class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <span class="font-medium text-gray-700">{{ $client->name }}</span>
                                        </label>
                                    @else
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $client->name }}</p>
                                            <div class="pl-3 space-y-1">
                                                @foreach($client->branches as $branch)
                                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                        <input type="checkbox" wire:model="scopeBranchIds" value="{{ $branch->id }}"
                                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="text-gray-700">{{ $branch->name }}{{ $branch->is_main ? ' (principal)' : '' }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                                @if($clients->isEmpty())
                                    <p class="text-xs text-gray-400">No hay negocios activos</p>
                                @endif
                            </div>
                        </div>

                        {{-- Permisos personalizados --}}
                        @if($currentRole)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Permisos personalizados
                                    <span class="text-gray-400 font-normal text-xs">(ajustes sobre los permisos base del rol)</span>
                                </label>
                                <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50">
                                    @foreach($allPermissions as $group => $perms)
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $group }}</p>
                                            <div class="pl-2 space-y-1">
                                                @foreach($perms as $perm)
                                                    @php
                                                        $key         = $perm->key;
                                                        $roleDefault = in_array($key, $currentRole->default_permissions ?? []);
                                                        $overrideVal = $permissionOverrides[$key] ?? null;
                                                        $effective   = $overrideVal !== null ? $overrideVal : $roleDefault;
                                                        $isOverridden = $overrideVal !== null && (bool)$overrideVal !== $roleDefault;
                                                    @endphp
                                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                        <input type="checkbox"
                                                            wire:model="permissionOverrides.{{ $key }}"
                                                            @checked($effective)
                                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="{{ $isOverridden ? 'font-semibold text-indigo-700' : 'text-gray-700' }}">
                                                            {{ $perm->description }}
                                                            @if(!$roleDefault)
                                                                <span class="text-xs text-gray-400">(no incluido en el rol)</span>
                                                            @endif
                                                            @if($isOverridden)
                                                                <span class="text-xs text-indigo-500">(ajustado)</span>
                                                            @endif
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear usuario' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar usuario"
        message="¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
