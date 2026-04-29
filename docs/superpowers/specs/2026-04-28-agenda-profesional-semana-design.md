# Diseño: Ver semana por profesional en la agenda

**Fecha:** 2026-04-28  
**Estado:** Aprobado

## Contexto

La vista de agenda (`CalendarView`) muestra columnas por profesional cuando hay un negocio seleccionado con staff activo (`$isStaffView = true`). Actualmente no hay forma rápida de ver la semana completa de un solo profesional desde esa vista. El usuario debe usar el select de mobile o no tiene opción en desktop.

## Objetivo

Permitir que al hacer click en un botón de ojo (👁) debajo del nombre del profesional en la vista de columnas, se cargue la semana completa filtrada para ese profesional. Un chip pequeño en el header permite volver a la vista de todos los profesionales.

---

## Diseño

### 1. Botón "Ver semana" en columna de profesional

**Dónde:** En la cabecera de cada columna de staff (`calendar-view.blade.php` líneas ~1016–1043), debajo del contador de citas.

**Apariencia:** Botón pequeño con ícono de ojo:
```
[👁 Semana]
```
- Solo se muestra cuando `$staffMembers->count() > 1`
- Tiene `wire:loading` spinner mientras recarga
- `wire:target="selectStaffWeek"` para el loading estado

### 2. Método PHP: `selectStaffWeek(int $staffId)`

**Archivo:** `app/Livewire/Calendar/CalendarView.php`

```php
public function selectStaffWeek(int $staffId): void
{
    $this->filterStaffId = $staffId;
    $this->view = 'week';
    $this->currentDate = now()->format('Y-m-d');
}
```

### 3. Método PHP: `clearStaffWeek()`

```php
public function clearStaffWeek(): void
{
    $this->filterStaffId = null;
    $this->view = '3days'; // vuelve a la vista por defecto (staff view re-activa)
}
```

> Nota: al limpiar `filterStaffId`, `$isStaffView` vuelve a ser `true` (si hay staff), lo que devuelve automáticamente la vista de columnas por profesional.

### 4. Chip pequeño en el header del calendario

**Dónde:** En el toolbar principal del calendario (líneas ~400–615), junto a los controles de navegación (Hoy / flechas). Se muestra solo cuando `$filterStaffId` está seteado.

**Apariencia:**
```
[foto 20px] [Nombre] [×]
```
- Avatar circular de 20px (o inicial con color del staff)
- Nombre truncado máximo ~100px
- Botón `×` llama a `clearStaffWeek()`
- Fondo `bg-indigo-50`, borde `border-indigo-200`, texto `text-indigo-700`
- Solo muestra el `×` si `$staffMembers->count() > 1`

---

## Flujo de interacción

```
Vista columnas (staff view)
    └─ Click ojo en profesional "María"
         └─ wire:loading muestra spinner en el botón
         └─ selectStaffWeek(id) → filterStaffId = id, view = 'week'
         └─ Livewire recarga → vista semana filtrada para "María"
         └─ Chip aparece: [foto] María [×]
              └─ Click × → clearStaffWeek()
                   └─ filterStaffId = null, view = '3days'
                   └─ Livewire recarga → vuelve a vista de columnas
```

---

## Archivos a modificar

| Archivo | Cambio |
|---|---|
| `app/Livewire/Calendar/CalendarView.php` | Agregar `selectStaffWeek()` y `clearStaffWeek()` |
| `resources/views/livewire/calendar/calendar-view.blade.php` | Botón ojo en columnas + chip en toolbar |

---

## Criterios de aceptación

- [ ] El botón de ojo solo aparece cuando hay 2+ profesionales
- [ ] Al hacer click, el botón muestra loading mientras recarga
- [ ] La vista cambia a semana filtrada por ese profesional
- [ ] El chip aparece con foto/inicial + nombre del profesional seleccionado
- [ ] El chip tiene X solo si hay 2+ profesionales
- [ ] Hacer click en X vuelve a la vista de columnas
- [ ] No hay regressions en el flujo de agenda sin staff
