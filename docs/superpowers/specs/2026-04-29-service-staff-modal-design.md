# Diseño: Modal de asignación de profesionales en servicios

**Fecha:** 2026-04-29  
**Estado:** Aprobado

## Contexto

La sección de servicios (`/servicios → ServiceList`) muestra una pill por cada servicio con los profesionales asignados. Cuando no hay ninguno específico se muestra "Todos". Actualmente para cambiar las asignaciones hay que abrir el form inline (botón Editar). El usuario quiere una UX más directa: click en la pill → modal dedicado.

## Objetivo

Hacer que las pills de profesionales (tanto "Todos" como los nombres asignados) sean clickeables y abran un modal que permita agregar o quitar profesionales del servicio sin usar el form inline.

---

## Diseño

### 1. Pills clickeables

**Pill "Todos" (sin asignación específica):**
```
[ 👥 Asignar profesionales ]   ← estilo pill indigo con borde punteado
```
- `wire:click="openStaffModal({{ $service->id }})"`

**Pills con profesionales asignados:**
```
[ ● María ] [ ● Carlos ] [ ✎ editar ]
```
- Cada pill existente queda clickeable con `wire:click="openStaffModal({{ $service->id }})"`
- Cursor pointer, hover sutil

### 2. Modal

**Header:** "Profesionales — Corte de cabello"

**Cuerpo:** Lista de todos los profesionales activos del negocio (ya disponible como `$clientStaff` en el render):
```
[✓] ● María González
[ ] ● Carlos Mendoza  
[✓] ● Luis Herrera
```
- Avatar circular con color del profesional (o inicial)
- Checkbox por profesional
- Los ya asignados aparecen pre-marcados al abrir

**Nota al pie del listado:**
> "Sin selección = cualquier profesional puede realizar este servicio"

**Botones:**
- "Guardar" → `saveStaffModal()` 
- "Cancelar" → `closeStaffModal()`

### 3. Backend — ServiceList.php

**Propiedades nuevas:**
```php
public bool $showStaffModal       = false;
public ?int  $staffModalServiceId = null;
public array $staffModalIds       = [];
```

**Métodos nuevos:**

```php
public function openStaffModal(int $serviceId): void
{
    $service = Service::where('client_id', $this->client->id)->findOrFail($serviceId);
    $this->staffModalServiceId = $serviceId;
    $this->staffModalIds       = $service->staffMembers()->pluck('staff_members.id')
                                    ->map(fn($id) => (string) $id)->toArray();
    $this->showStaffModal      = true;
}

public function saveStaffModal(): void
{
    $service = Service::where('client_id', $this->client->id)->findOrFail($this->staffModalServiceId);
    $service->staffMembers()->sync(array_map('intval', $this->staffModalIds));
    $this->closeStaffModal();
    $this->dispatch('toast', message: 'Profesionales actualizados', type: 'success');
}

public function closeStaffModal(): void
{
    $this->showStaffModal      = false;
    $this->staffModalServiceId = null;
    $this->staffModalIds       = [];
}
```

### 4. Blade — service-list.blade.php

**Pills** — reemplazar el bloque actual de pills por versión clickeable.

**Modal** — agregar al final del archivo, antes del cierre del `<div>` raíz:
```blade
@if($showStaffModal)
    @php $modalService = $services->firstWhere('id', $staffModalServiceId); @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
            <!-- header, lista con checkboxes, footer con botones -->
        </div>
    </div>
@endif
```

---

## Archivos a modificar

| Archivo | Cambio |
|---|---|
| `app/Livewire/Services/ServiceList.php` | +3 propiedades, +3 métodos |
| `resources/views/livewire/services/service-list.blade.php` | Pills clickeables + modal |

## Criterios de aceptación

- [ ] Click en pill "Todos" abre el modal con todos los profesionales sin marcar
- [ ] Click en pills de profesionales asignados abre el modal con los correspondientes pre-marcados
- [ ] El modal muestra avatar/color + nombre de cada profesional activo
- [ ] Guardar hace `sync()` y muestra toast "Profesionales actualizados"
- [ ] Cancelar cierra sin guardar cambios
- [ ] Nota "Sin selección = todos" visible en el modal
