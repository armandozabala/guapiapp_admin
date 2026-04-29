# Service Staff Assignment Modal Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Hacer que las pills de profesionales en la lista de servicios abran un modal para agregar/quitar profesionales asignados al servicio.

**Architecture:** Tres propiedades y tres métodos nuevos en `ServiceList.php` controlan el estado del modal. La blade reemplaza los `<span>` de pills por `<button>` clickeables y agrega el modal al final. La asignación usa `sync()` en la tabla pivot `service_staff_member` ya existente.

**Tech Stack:** Laravel 11, Livewire 3, Tailwind CSS, Alpine.js

---

## Mapa de archivos

| Archivo | Acción | Qué cambia |
|---|---|---|
| `app/Livewire/Services/ServiceList.php` | Modificar | +3 propiedades, +3 métodos |
| `resources/views/livewire/services/service-list.blade.php` | Modificar | Pills → buttons clickeables + modal al final |

---

## Task 1: Propiedades y métodos PHP en ServiceList

**Files:**
- Modify: `app/Livewire/Services/ServiceList.php`

- [ ] **Step 1: Agregar las 3 propiedades nuevas**

En `app/Livewire/Services/ServiceList.php`, después de la propiedad `public bool $saved = false;` (línea ~23), agregar:

```php
    // Staff modal
    public bool  $showStaffModal       = false;
    public ?int  $staffModalServiceId  = null;
    public array $staffModalIds        = [];
```

- [ ] **Step 2: Agregar los 3 métodos nuevos**

Después del método `toggleStaff()` (~línea 100), agregar:

```php
    public function openStaffModal(int $serviceId): void
    {
        $service = Service::where('client_id', $this->client->id)->findOrFail($serviceId);
        $this->staffModalServiceId = $serviceId;
        $this->staffModalIds       = $service->staffMembers()
            ->pluck('staff_members.id')
            ->map(fn($id) => (string) $id)
            ->toArray();
        $this->showStaffModal = true;
    }

    public function saveStaffModal(): void
    {
        $this->authorize('manage-clients');
        $service = Service::where('client_id', $this->client->id)->findOrFail($this->staffModalServiceId);
        $service->staffMembers()->sync(array_map('intval', $this->staffModalIds));
        $this->showStaffModal     = false;
        $this->staffModalServiceId = null;
        $this->staffModalIds       = [];
        $this->dispatch('toast', message: 'Profesionales actualizados', type: 'success');
    }

    public function closeStaffModal(): void
    {
        $this->showStaffModal     = false;
        $this->staffModalServiceId = null;
        $this->staffModalIds       = [];
    }
```

- [ ] **Step 3: Verificar que el archivo no tiene errores de sintaxis**

```bash
php artisan route:list --no-ansi 2>&1 | tail -3
```

Esperado: sin errores PHP.

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Services/ServiceList.php
git commit -m "feat(services): add openStaffModal, saveStaffModal, closeStaffModal methods"
```

---

## Task 2: Pills clickeables en la blade

**Files:**
- Modify: `resources/views/livewire/services/service-list.blade.php` (~líneas 195–213)

- [ ] **Step 1: Reemplazar el bloque de pills por versión clickeable**

Buscar y reemplazar el bloque actual (~líneas 195–213):

```blade
                        <div class="flex items-center gap-1 mt-1 flex-wrap">
                            @if($allAssigned)
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-500">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Todos
                                </span>
                            @else
                                @foreach($service->staffMembers as $sm)
                                    <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                        @if($sm->color)
                                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $sm->color }}"></span>
                                        @endif
                                        {{ $sm->name }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
```

Por este bloque con buttons clickeables:

```blade
                        <div class="flex items-center gap-1 mt-1 flex-wrap">
                            @if($allAssigned)
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-indigo-50 border border-dashed border-indigo-300 text-indigo-500 hover:bg-indigo-100 transition cursor-pointer">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Asignar profesionales
                                </button>
                            @else
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 flex-wrap hover:opacity-75 transition cursor-pointer"
                                    style="background:none;border:none;padding:0;">
                                    @foreach($service->staffMembers as $sm)
                                        <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                            @if($sm->color)
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $sm->color }}"></span>
                                            @endif
                                            {{ $sm->name }}
                                        </span>
                                    @endforeach
                                    <span class="text-[10px] text-gray-400 hover:text-indigo-500 transition">✎</span>
                                </button>
                            @endif
                        </div>
```

- [ ] **Step 2: Agregar el modal al final del archivo, antes del `</div>` de cierre**

Insertar antes de la línea final `</div>`:

```blade
    {{-- ── Modal: asignar profesionales a servicio ──────────────── --}}
    @if($showStaffModal)
    @php $modalService = $services->firstWhere('id', $staffModalServiceId); @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40"
         x-data
         @keydown.escape.window="$wire.closeStaffModal()">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Profesionales</h3>
                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[260px]">{{ $modalService?->name }}</p>
                </div>
                <button wire:click="closeStaffModal"
                    class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Lista de profesionales --}}
            <div class="overflow-y-auto flex-1 px-6 py-4 space-y-2">
                @forelse($clientStaff as $staff)
                    @php $checked = in_array((string)$staff->id, $staffModalIds); @endphp
                    <label class="flex items-center gap-3 p-3 rounded-xl cursor-pointer border-2 transition-all
                        {{ $checked ? 'border-indigo-300 bg-indigo-50' : 'border-gray-100 hover:border-indigo-200 hover:bg-gray-50' }}">
                        <input type="checkbox"
                            wire:model="staffModalIds"
                            value="{{ $staff->id }}"
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background-color: {{ $staff->color ?? '#6366f1' }}">
                            @if($staff->avatar_path)
                                <img src="{{ asset('uploads/' . $staff->avatar_path) }}" class="w-full h-full rounded-full object-cover">
                            @else
                                {{ strtoupper(mb_substr($staff->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="text-sm font-medium text-gray-800">{{ $staff->name }}</span>
                    </label>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">No hay profesionales activos en este negocio.</p>
                @endforelse
            </div>

            {{-- Nota y footer --}}
            <div class="px-6 pb-4 pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-4">Sin selección = cualquier profesional puede realizar este servicio.</p>
                <div class="flex gap-3">
                    <button wire:click="saveStaffModal"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                        <span wire:loading.remove wire:target="saveStaffModal">Guardar</span>
                        <span wire:loading wire:target="saveStaffModal">Guardando...</span>
                    </button>
                    <button wire:click="closeStaffModal"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
```

- [ ] **Step 3: Compilar vistas y verificar sin errores**

```bash
php artisan view:clear && php artisan optimize
```

Esperado: `views ... DONE` sin errores.

Verificar en el navegador: ir a `/servicios` con un negocio seleccionado, hacer click en la pill "Asignar profesionales" de un servicio → debe aparecer el modal con la lista de profesionales.

- [ ] **Step 4: Verificar flujo completo**

1. Click en "Asignar profesionales" (pill sin asignados) → modal abre ✓
2. Seleccionar 1 o 2 profesionales → click "Guardar" → modal cierra, toast "Profesionales actualizados" ✓
3. El servicio ahora muestra las pills con los nombres en lugar de "Asignar profesionales" ✓
4. Click en las pills de profesionales asignados → modal abre con los pre-marcados ✓
5. Desmarcar todos → "Guardar" → vuelve a mostrar "Asignar profesionales" ✓
6. Presionar Escape → modal cierra sin guardar ✓

- [ ] **Step 5: Limpiar config cache y commit**

```bash
php artisan config:clear
git add resources/views/livewire/services/service-list.blade.php
git commit -m "feat(services): clickable staff pills open assignment modal"
```

---

## Checklist de criterios de aceptación

- [ ] Click en pill "Asignar profesionales" abre el modal
- [ ] Click en pills de profesionales asignados abre el modal con pre-marcados
- [ ] Modal muestra avatar/color + nombre de cada profesional activo
- [ ] Guardar hace `sync()` y muestra toast "Profesionales actualizados"
- [ ] Cancelar / Escape cierra sin guardar
- [ ] Nota "Sin selección = todos" visible en el modal
