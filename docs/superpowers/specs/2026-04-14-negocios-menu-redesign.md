# Diseño: Reorganización Menú Negocios

**Fecha:** 2026-04-14  
**Estado:** Aprobado  
**Proyecto:** whatsapp-admin

---

## Contexto

La sección de gestión de negocios está actualmente dispersa:
- `/negocios` muestra la lista de negocios (ClientList)
- `/negocios/{id}/servicios` muestra una página con todas las secciones apiladas: BranchList, ServiceList, StaffMemberList, ScheduleEditor, MessageTemplateList

Este diseño no escala bien y mezcla responsabilidades. Se necesita una reorganización con navegación clara, secciones dedicadas y mejoras funcionales (categorías de servicios, renombre de empleados a profesionales).

---

## Objetivo

Reorganizar la gestión de negocios en tres secciones dedicadas accesibles desde un dropdown en la top nav, con:
- Vista global de profesionales y servicios (con filtro por negocio)
- Categorías de servicios por negocio
- Sucursales como tab dentro del modal de negocio
- Renombre de "Empleados" a "Profesionales" en toda la UI

---

## Decisiones de diseño

| Pregunta | Decisión |
|----------|----------|
| ¿Dónde vive el menú? | Dropdown en la top nav bajo "Negocios" |
| ¿Vista global o por negocio? | Global con filtro por negocio (profesionales y servicios) |
| ¿Categorías de servicio por negocio o global? | Por negocio |
| ¿Cómo se organizan los servicios? | Acordeón agrupado por categoría |
| ¿Cómo se edita un negocio? | Modal con 2 tabs: Info + Sucursales |

---

## Sección 1: Navegación

El ítem "Negocios" en la top nav pasa a ser un **dropdown** con 3 entradas:

```
🏢  Negocios         → /negocios
    Info y sucursales

👤  Profesionales    → /profesionales
    Gestionar equipo

✂️  Servicios        → /servicios
    Catálogo y categorías
```

- El trigger se llama **"Negocios"** (no "Gestión") para mantener familiaridad
- El dropdown se cierra al hacer click fuera o al navegar
- Visible solo para usuarios con permiso `manage_businesses`
- En mobile: los 3 ítems se acceden desde el menú de configuración

### Archivos modificados
- `resources/views/livewire/layout/navigation.blade.php` — agregar dropdown
- `resources/views/components/layouts/app.blade.php` — ajustar mobile nav si aplica

---

## Sección 2: Página de Negocios (`/negocios`)

### Listado (sin cambios)
La lista de negocios permanece igual: cards con nombre, logo, estado, botones Editar/Activar.

### Modal de editar negocio — CAMBIA
El modal actual solo tiene "Info del negocio". Ahora agrega un **segundo tab**:

```
Modal: [Nombre del negocio]
├── Tab: Info del negocio
│   ├── Nombre, email, descripción
│   ├── Logo, color
│   ├── WhatsApp: phone_number_id + wa_access_token
│   ├── Portal token (link de reservas)
│   └── Booking advance minutes
└── Tab: Sucursales
    ├── Lista de sucursales (nombre, dirección, teléfono, estado)
    ├── WhatsApp propio por sucursal (phone_number_id + wa_access_token)
    ├── Horarios inline por sucursal
    └── Botón "+ Nueva sucursal"
```

La `BranchList` existente se embebe dentro del tab "Sucursales".

### Archivos modificados/creados
- `app/Livewire/Clients/ClientList.php` — agregar lógica de tab activo en modal
- `resources/views/livewire/clients/client-list.blade.php` — agregar tabs al modal

### Ruta obsoleta
`GET /negocios/{client}/servicios` → se elimina (todo su contenido migra a las 3 secciones).

---

## Sección 3: Página de Profesionales (`/profesionales`)

Nueva ruta y componente. Reemplaza la gestión de staff embebida en `clients/show.blade.php`.

### Layout
```
/profesionales
├── Header: "Profesionales" + botón "Agregar"
├── Filtro: selector de negocio (dropdown, default "Todos")
└── Lista de profesionales
    ├── Card: avatar · nombre · negocio · sucursal · estado
    ├── Chips: servicios asignados
    └── Botones: Editar · Activar/Desactivar
```

### Modal crear/editar profesional
```
├── Foto de perfil (upload)
├── Nombre
├── Teléfono
├── Negocio asignado (selector)
├── Sucursal asignada (selector dependiente del negocio)
└── Servicios asignados (checkboxes — filtrados por negocio)
```

### Renombre global
"Empleados" → **"Profesionales"** en toda la UI (labels, títulos, descripciones).

### Archivos creados
- `app/Livewire/Professionals/ProfessionalList.php`
- `resources/views/livewire/professionals/professional-list.blade.php`
- Nueva ruta: `GET /profesionales` → `ProfessionalList` (middleware: `admin-only`)

---

## Sección 4: Página de Servicios (`/servicios`)

Nueva ruta y componente. Introduce el modelo `ServiceCategory`.

### Layout
```
/servicios
├── Header: "Servicios" + botón "Nueva categoría"
├── Filtro: selector de negocio
└── Acordeón por categoría
    ├── Header: [emoji] Nombre · (N servicios) · [Editar] [Eliminar]
    └── Body expandido:
        ├── Lista de servicios: nombre · duración · precio · estado · [Editar]
        └── Botón "+ Nuevo servicio"
    
    └── Sección especial: "Sin categoría" (servicios sin categoría asignada)
```

### Modal crear/editar categoría
```
├── Nombre
├── Emoji (selector simple)
├── Color (selector de color)
└── Negocio (selector)
```

### Modal crear/editar servicio
```
├── Nombre
├── Categoría (selector — filtrado por negocio)
├── Duración (minutos)
├── Precio
├── Negocio + Sucursal
└── Profesionales asignados (checkboxes)
```

### Archivos creados
- `app/Livewire/Services/ServiceCategoryList.php`
- `resources/views/livewire/services/service-category-list.blade.php`
- Nueva ruta: `GET /servicios` → `ServiceCategoryList` (middleware: `admin-only`)

---

## Base de datos

### Nueva tabla: `service_categories`
```sql
id               BIGINT PK
client_id        BIGINT FK → clients.id (CASCADE DELETE)
name             VARCHAR(100) NOT NULL
emoji            VARCHAR(10) nullable
color            VARCHAR(7) nullable DEFAULT '#6366f1'
active           BOOLEAN DEFAULT true
order            INT DEFAULT 0
created_at       TIMESTAMP
updated_at       TIMESTAMP
```

### Cambio en tabla: `services`
```sql
-- Nueva columna nullable (servicios existentes → sin categoría)
service_category_id  BIGINT FK → service_categories.id nullable (SET NULL)
```

### Nuevos modelos
- `App\Models\ServiceCategory` — con relaciones `belongsTo(Client)`, `hasMany(Service)`
- `App\Models\Service` — agregar `belongsTo(ServiceCategory)` y `service_category_id` en fillable

---

## Rutas resultantes

```php
Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    // Solo admin (manage_businesses)
    Route::get('/negocios', ClientList::class)
        ->middleware('admin-only')
        ->name('clients.index');
    
    // Admin y recepcionista (manage_employees)
    Route::get('/profesionales', ProfessionalList::class)
        ->middleware('permission:manage_employees')
        ->name('professionals.index');
    
    // Admin y recepcionista (manage_services)
    Route::get('/servicios', ServiceCategoryList::class)
        ->middleware('permission:manage_services')
        ->name('services.index');
    
    // Eliminada:
    // Route::get('/negocios/{client}/servicios', ...) ← OBSOLETA
});
```

---

## Fuera de alcance (esta iteración)

- Gestión de horarios (schedules) — sigue en la vista de sucursales dentro del modal
- Templates de mensajes — se dejan en la página de configuración general
- Reordenamiento drag-and-drop de categorías
- Colores personalizados por servicio

---

## Impacto en roles

| Sección | Admin | Recepcionista | Permiso requerido |
|---------|-------|---------------|-------------------|
| Negocios (`/negocios`) | ✅ | ❌ | `manage_businesses` |
| Profesionales (`/profesionales`) | ✅ | ✅ | `manage_employees` |
| Servicios (`/servicios`) | ✅ | ✅ | `manage_services` |

El dropdown de la top nav solo muestra los ítems para los que el usuario tiene permiso. Si el recepcionista no ve Negocios, el dropdown muestra solo Profesionales y Servicios.
