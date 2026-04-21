<div class="p-6 overflow-auto h-full space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Organizaciones</h1>
            <p class="text-sm text-gray-400 mt-0.5">Panel de superadmin · {{ $tenants->total() }} {{ $tenants->total() === 1 ? 'organización' : 'organizaciones' }}</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva organización
        </button>
    </div>

    {{-- Tabla --}}
    @if($tenants->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
            </svg>
            <p class="text-sm font-semibold text-gray-500">Sin organizaciones</p>
            <p class="text-xs text-gray-400 mt-1">Creá la primera organización para comenzar</p>
        </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/60">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Organización</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden md:table-cell">Creada</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Usuarios</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Negocios</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Estado</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($tenants as $tenant)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                                <span class="text-red-700 text-sm font-bold">
                                    {{ strtoupper(mb_substr($tenant->name, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $tenant->name }}</p>
                                <p class="text-xs text-gray-400">ID #{{ $tenant->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-500 hidden md:table-cell">
                        {{ $tenant->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-700 text-sm font-bold">
                            {{ $tenant->users_count }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 text-sm font-bold">
                            {{ $tenant->clients_count }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                            {{ $tenant->active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $tenant->active ? 'bg-emerald-500' : 'bg-red-400' }}"></span>
                            {{ $tenant->active ? 'Activo' : 'Suspendido' }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button wire:click="openAdmins({{ $tenant->id }})"
                                class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                title="Gestionar admins">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                            <button wire:click="openEdit({{ $tenant->id }})"
                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button wire:click="askDelete({{ $tenant->id }})"
                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Eliminar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{ $tenants->links() }}

    {{-- ── Modal editar ─────────────────────────────────────── --}}
    @if($showEdit)
    <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="$set('showEdit', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm z-50">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Editar organización</h3>
                </div>
                <button wire:click="$set('showEdit', false)" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Nombre</label>
                    <input wire:model="editName" type="text"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition">
                    @error('editName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Estado</label>
                    <div class="flex gap-3">
                        <button type="button" wire:click="$set('editActive', true)"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl border-2 text-sm font-semibold transition
                                {{ $editActive ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-gray-200 text-gray-500 hover:border-gray-300' }}">
                            <span class="w-2 h-2 rounded-full {{ $editActive ? 'bg-emerald-500' : 'bg-gray-300' }}"></span>
                            Activo
                        </button>
                        <button type="button" wire:click="$set('editActive', false)"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl border-2 text-sm font-semibold transition
                                {{ !$editActive ? 'border-red-400 bg-red-50 text-red-600' : 'border-gray-200 text-gray-500 hover:border-gray-300' }}">
                            <span class="w-2 h-2 rounded-full {{ !$editActive ? 'bg-red-400' : 'bg-gray-300' }}"></span>
                            Suspendido
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" wire:click="$set('showEdit', false)"
                    class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="saveEdit"
                    class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Guardar
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Modal crear ──────────────────────────────────────── --}}
    @if($showCreate)
    <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="$set('showCreate', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md z-50">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Nueva organización</h3>
                </div>
                <button wire:click="$set('showCreate', false)" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if($createdPassword)
            <div class="px-6 py-5">
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-semibold text-emerald-800">¡Organización creada!</p>
                    </div>
                    <p class="text-xs text-emerald-700 mb-2">Contraseña temporal del administrador:</p>
                    <code class="block bg-white border border-emerald-200 rounded-lg px-3 py-2.5 text-sm font-mono text-emerald-900 select-all tracking-wide">{{ $createdPassword }}</code>
                    <p class="text-xs text-emerald-600 mt-2">Copiá esta contraseña — no se mostrará de nuevo.</p>
                </div>
                <button wire:click="$set('showCreate', false)"
                    class="w-full bg-red-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-red-700 transition">
                    Listo
                </button>
            </div>
            @else
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Nombre de la organización</label>
                    <input wire:model="newOrgName" type="text" placeholder="Ej: Barbería Don Luis"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition">
                    @error('newOrgName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Nombre del administrador</label>
                    <input wire:model="newAdminName" type="text" placeholder="Nombre completo"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition">
                    @error('newAdminName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Correo del administrador</label>
                    <input wire:model="newAdminEmail" type="email" placeholder="admin@empresa.com"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition">
                    @error('newAdminEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" wire:click="$set('showCreate', false)"
                    class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="createTenant"
                    class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Crear organización
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- ── Modal confirmar eliminación ────────────────────────── --}}
    @if($showConfirm)
    <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="$set('showConfirm', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="px-6 py-5 text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">Eliminar organización</h3>
                <p class="text-sm text-gray-500">¿Estás seguro? La organización quedará desactivada y no aparecerá en el listado. Esta acción se puede revertir desde la base de datos.</p>
            </div>
            <div class="flex gap-3 px-6 pb-5">
                <button wire:click="$set('showConfirm', false)"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                    Cancelar
                </button>
                <button wire:click="deleteTenant"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Sí, eliminar
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal: gestionar admins --}}
    @if($showAdmins)
    <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="closeAdmins">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg z-50 flex flex-col max-h-[90vh]">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Administradores</h3>
                        <p class="text-xs text-gray-400">{{ $adminsTenantName }}</p>
                    </div>
                </div>
                <button wire:click="closeAdmins" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Lista de admins actuales --}}
            <div class="overflow-y-auto flex-1 px-6 py-4 space-y-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Admins actuales</p>
                @forelse($tenantAdmins as $admin)
                <div class="flex items-center gap-3 px-3 py-2.5 bg-gray-50 rounded-xl border border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                        <span class="text-indigo-700 text-xs font-bold">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $admin->name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $admin->email }}</p>
                    </div>
                    <button wire:click="askRemoveAdmin({{ $admin->id }})"
                        class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition shrink-0"
                        title="Eliminar admin">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">Sin admins registrados</p>
                @endforelse
            </div>

            {{-- Formulario agregar admin --}}
            <div class="border-t border-gray-100 px-6 py-4 shrink-0 space-y-3">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Agregar admin</p>

                @if($addedPassword)
                <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                    <p class="text-xs font-semibold text-green-700 mb-1">✅ Admin creado — guardá esta contraseña, no se mostrará de nuevo:</p>
                    <p class="font-mono text-sm font-bold text-green-800 bg-white border border-green-200 rounded-lg px-3 py-1.5 text-center tracking-widest">{{ $addedPassword }}</p>
                </div>
                @endif

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <input wire:model="addAdminName" type="text" placeholder="Nombre completo"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        @error('addAdminName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input wire:model="addAdminEmail" type="email" placeholder="correo@ejemplo.com"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        @error('addAdminEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button wire:click="addAdmin"
                    wire:loading.attr="disabled" wire:loading.class="opacity-70"
                    class="w-full px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition">
                    <span wire:loading.remove wire:target="addAdmin">+ Agregar admin</span>
                    <span wire:loading wire:target="addAdmin">Creando...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal: confirmar eliminar admin --}}
    @if($showConfirmRemoveAdmin)
    <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="cancelRemoveAdmin">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="px-6 py-5 text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">Eliminar admin</h3>
                <p class="text-sm text-gray-500">El usuario perderá acceso a esta organización. Esta acción no se puede deshacer.</p>
            </div>
            <div class="flex gap-3 px-6 pb-5">
                <button wire:click="cancelRemoveAdmin"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                    Cancelar
                </button>
                <button wire:click="removeAdmin"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Sí, eliminar
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
