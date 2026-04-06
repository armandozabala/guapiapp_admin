<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Usuarios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona administradores y agentes</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Lista --}}
    <div class="space-y-3">
        @foreach($users as $user)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-sm transition">

                {{-- Fila superior: avatar + info --}}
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
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm">{{ $user->name }}</span>
                            @if($user->isSuperAdmin())
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-red-100 text-red-700">Super Admin</span>
                            @elseif($user->isAdmin())
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">Admin</span>
                            @else
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">Agente</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500 mt-0.5 truncate">{{ $user->email }}</div>
                        @if($isSuperAdmin && $user->tenant)
                            <div class="text-xs text-gray-400 mt-0.5">{{ $user->tenant->name }}</div>
                        @elseif($user->role === 'agent')
                            <div class="text-xs text-gray-400 mt-0.5 truncate">
                                {{ $user->clients->pluck('name')->join(', ') ?: 'Sin negocios asignados' }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Fila inferior: botones --}}
                <div class="mt-3 pt-3 border-t border-gray-100">
                    {{-- Mobile: badge arriba, botones abajo en dos columnas --}}
                    <div class="flex items-center justify-between sm:hidden mb-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                            {{ $user->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $user->active ? 'Activo' : 'Inactivo' }}
                        </span>
                        <button wire:click="askDelete({{ $user->id }})"
                            class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                            Eliminar
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2 sm:hidden">
                        <button wire:click="openEdit({{ $user->id }})"
                            class="text-xs px-3 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium text-center">
                            Editar
                        </button>
                        <button wire:click="toggleActive({{ $user->id }})"
                            class="text-xs px-3 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium text-center">
                            {{ $user->active ? 'Desactivar' : 'Activar' }}
                        </button>
                    </div>

                    {{-- Desktop: fila única --}}
                    <div class="hidden sm:flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                            {{ $user->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $user->active ? 'Activo' : 'Inactivo' }}
                        </span>
                        <button wire:click="openEdit({{ $user->id }})"
                            class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            Editar
                        </button>
                        <button wire:click="toggleActive({{ $user->id }})"
                            class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            {{ $user->active ? 'Desactivar' : 'Activar' }}
                        </button>
                        <button wire:click="askDelete({{ $user->id }})"
                            class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                            Eliminar
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Modal formulario ───────────────────────────────── --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            {{-- Dialog --}}
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-4 py-3 sm:px-6 sm:py-4 border-b shrink-0">
                    <div>
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900">
                            {{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                            {{ $editingId ? 'Modifica los datos del usuario' : 'Crea un nuevo administrador o agente' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)"
                        class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form --}}
                <div class="overflow-y-auto px-4 py-4 sm:px-6 sm:py-6">
                    <form wire:submit="save" class="space-y-4 sm:space-y-5">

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
                                        <span class="text-indigo-600 text-xl font-bold">
                                            {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                                        </span>
                                    @endif
                                </div>
                                <div class="space-y-1">
                                    <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        {{ $existingAvatar ? 'Cambiar foto' : 'Subir foto' }}
                                        <input wire:model="avatar" type="file" accept="image/*" class="hidden">
                                    </label>
                                    <p class="text-xs text-gray-400">PNG, JPG · máx 2MB</p>
                                    @error('avatar') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Nombre completo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Rol <span class="text-red-500">*</span>
                                </label>
                                <select wire:model="role"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent transition bg-white">
                                    <option value="agent">Agente</option>
                                    <option value="admin">Administrador</option>
                                    @if($isSuperAdmin)
                                        <option value="superadmin">Super Admin</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="email" type="email" placeholder="correo@ejemplo.com"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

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
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if($role === 'agent')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Negocios asignados</label>
                                <div class="space-y-2 border border-gray-200 rounded-lg p-3 bg-gray-50">
                                    @foreach($clients as $client)
                                        <label class="flex items-center gap-3 text-sm cursor-pointer">
                                            <input type="checkbox"
                                                wire:model="selectedClients"
                                                value="{{ $client->id }}"
                                                class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                            <span class="text-gray-700">{{ $client->name }}</span>
                                        </label>
                                    @endforeach
                                    @if($clients->isEmpty())
                                        <p class="text-xs text-gray-400">No hay negocios activos</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-700 transition text-sm font-medium"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-70">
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
