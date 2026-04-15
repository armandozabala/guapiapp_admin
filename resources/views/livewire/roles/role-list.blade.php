<div class="p-6 overflow-auto h-full">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Roles</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona los roles y permisos de tu organización</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuevo rol
        </button>
    </div>

    <div class="space-y-3">
        @foreach($roles as $role)
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                            {{ strtoupper(substr($role->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900 text-sm">{{ $role->name }}</span>
                                @if($role->is_system)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Sistema</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ count($role->default_permissions ?? []) }} permisos activos
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="openEdit({{ $role->id }})"
                            class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            {{ $role->is_system ? 'Ver permisos' : 'Editar' }}
                        </button>
                        @if(!$role->is_system)
                            <button wire:click="askDelete({{ $role->id }})"
                                class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                                Eliminar
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $editingId ? 'Editar rol' : 'Nuevo rol' }}</h2>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-6">
                    <form wire:submit="save" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre del rol <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="name" type="text" placeholder="Ej: Coordinador"
                                {{ $editingId && $roles->find($editingId)?->is_system ? 'disabled' : '' }}
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 {{ $editingId && $roles->find($editingId)?->is_system ? 'bg-gray-50 text-gray-400' : '' }}">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Permisos</label>
                            <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-64 overflow-y-auto">
                                @foreach($allPerms as $group => $perms)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $group }}</p>
                                        <div class="pl-2 space-y-1">
                                            @foreach($perms as $perm)
                                                <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                    <input type="checkbox"
                                                        wire:model="selectedPerms"
                                                        value="{{ $perm->key }}"
                                                        class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <span class="text-gray-700">{{ $perm->description }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar' : 'Crear rol' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700">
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
        title="Eliminar rol"
        message="¿Estás seguro de que deseas eliminar este rol? Los usuarios con este rol quedarán sin rol asignado."
        action="delete"
        label="Sí, eliminar"
    />
</div>
