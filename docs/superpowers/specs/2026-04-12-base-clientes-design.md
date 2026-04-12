# Design Spec: Base de Clientes

**Fecha:** 2026-04-12  
**Estado:** Aprobado  
**Acceso:** Solo administradores (`admin-only` middleware)

---

## 1. Objetivo

Crear una sección dedicada a la base de clientes del negocio, que permita a los administradores ver, filtrar, analizar y exportar el historial completo de clientes registrados a través de las reservas.

Los datos provienen del modelo `Contact` enriquecido con información de `Appointment` (reservas históricas), `Service`, `StaffMember` y `Client`/`Branch`.

---

## 2. Acceso y Ruta

- **Ruta:** `/clientes`
- **Nombre de ruta:** `customers.index`
- **Middleware:** `auth`, `verified`, `tenant`, `admin-only`
- **Navegación:** Enlace "Clientes" en `navigation.blade.php`, visible solo para rol `admin` (mismo nivel que Negocios y Usuarios)

---

## 3. Layout General

**Opción elegida:** Filtros en barra superior + tabla ancho completo.

```
┌──────────────────────────────────────────────────────────┐
│  [Header: título + botón Exportar CSV]                    │
├──────────────────────────────────────────────────────────┤
│  [Stats rápidas: 4 cards]                                 │
├──────────────────────────────────────────────────────────┤
│  [Barra de filtros: search + pills por categoría]         │
├──────────────────────────────────────────────────────────┤
│  [Tabla paginada con scroll horizontal]                   │
│  [Paginación]                                             │
└──────────────────────────────────────────────────────────┘
```

---

## 4. Cards de Stats Rápidas

Cuatro métricas calculadas en tiempo real sobre los contactos del tenant:

| Card | Métrica | Cálculo |
|------|---------|---------|
| Total de clientes | COUNT de `contacts` del tenant | `Contact::count()` |
| Activos (últimos 30 días) | Contactos con al menos 1 cita en los últimos 30 días | `Appointment::where('scheduled_at', '>=', now()->subDays(30))` |
| Clientes frecuentes | Contactos con 5 o más citas en total | `Appointment groupBy contact_id HAVING count >= 5` |
| Inactivos (+60 días sin visita) | Contactos cuya última cita fue hace más de 60 días | `last appointment scheduled_at < now()->subDays(60)` |

Las stats se calculan en el `render()` del componente Livewire y se pasan a la vista.

---

## 5. Filtros

Barra de filtros compacta con:

| Filtro | Tipo | Implementación |
|--------|------|----------------|
| Búsqueda libre | Text input | Busca en `name`, `phone`, `email` del `Contact` |
| Servicios adquiridos | Select dropdown | Lista de `Service` del tenant; filtra por `appointments.service_id` |
| Profesional | Select dropdown | Lista de `StaffMember` del tenant; filtra por `appointments.staff_member_id` |
| Negocio / Sucursal | Select dropdown | Lista de `Branch`/`Client` del tenant; filtra por `appointments.branch_id` |
| Rango de fechas | Date range (2 inputs: desde / hasta) | Filtra por `appointments.scheduled_at` |
| Estado | Select dropdown | Nuevo / Regular / Frecuente / Inactivo (calculado, ver abajo) |

Los filtros son propiedades públicas de Livewire con `wire:model.live` para reactividad inmediata. Al cambiar cualquier filtro se resetea la paginación a página 1.

**Implementación del filtro por Estado:** Como el estado se calcula sobre campos agregados (`appointments_count` y `appointments_max_scheduled_at`), se aplica con cláusulas `havingRaw` o `whereHas` sobre la subquery de conteos:

| Valor | Condición SQL equivalente |
|-------|--------------------------|
| `nuevo` | `appointments_count < 3` AND `appointments_max_scheduled_at >= NOW() - 60 days` |
| `regular` | `appointments_count BETWEEN 3 AND 4` AND `appointments_max_scheduled_at >= NOW() - 60 days` |
| `frecuente` | `appointments_count >= 5` AND `appointments_max_scheduled_at >= NOW() - 60 days` |
| `inactivo` | `appointments_max_scheduled_at < NOW() - 60 days` OR `appointments_count = 0` |

---

## 6. Columnas de la Tabla

| # | Columna | Fuente | Notas |
|---|---------|--------|-------|
| 1 | Nombre + avatar | `Contact.name` | Avatar con iniciales y color dinámico (hash del id) |
| 2 | Teléfono (WhatsApp) | `Contact.phone` | Con icono WhatsApp verde; abre conversación en nueva pestaña |
| 3 | Email | `Contact.email` | Muestra `—` si está vacío |
| 4 | Servicios adquiridos | `Appointment → Service.name` DISTINCT | Pills/tags; máx. 2 visibles + "+N" si hay más |
| 5 | Profesional asignado | `Appointment → StaffMember.name` más frecuente | El staff que más veces lo atendió |
| 6 | Negocio / Sucursal | `Appointment → Branch/Client.name` más frecuente | El branch que más veces visitó |
| 7 | Total reservas | COUNT de `Appointment` del contact | Número destacado en índigo |
| 8 | Última visita | MAX `Appointment.scheduled_at` | Formato relativo ("Hace 3 días"); rojo si > 60 días |
| 9 | Primera visita | MIN `Appointment.scheduled_at` | Formato mes/año |
| 10 | Estado | Calculado | Badge de color (ver sección 7) |

**Ordenamiento:** Por defecto, tabla ordenada por `última visita` descendente (más recientes primero). Columnas con indicador de sort clickeable: Nombre, Total reservas, Última visita, Primera visita.

---

## 7. Lógica de Estado del Cliente

Estado calculado dinámicamente basado en historial de citas:

| Estado | Condición | Badge |
|--------|-----------|-------|
| **Nuevo** | Menos de 3 citas en total | Violeta claro |
| **Regular** | Entre 3 y 4 citas | Índigo claro |
| **Frecuente** | 5 o más citas | Verde claro |
| **Inactivo** | Sin citas en los últimos 60 días (independiente del total) | Gris |

> El estado "Inactivo" tiene prioridad sobre los demás si no hay visitas recientes.

---

## 8. Paginación

- 15 registros por página (igual que otros listados de la app)
- Usa `WithPagination` de Livewire
- Muestra "Mostrando X–Y de Z clientes" debajo de la tabla
- Al cambiar filtros, resetea a página 1 con `$this->resetPage()`

---

## 9. Exportar CSV

Botón "Exportar CSV" en el header de la página:

- Exporta **todos los registros que coincidan con los filtros activos** (no solo la página actual)
- Columnas del CSV: Nombre, Teléfono, Email, Servicios, Profesional, Negocio, Total Reservas, Última Visita, Primera Visita, Estado
- Implementado como acción Livewire que retorna `response()->streamDownload()`
- Nombre del archivo: `clientes-export-YYYY-MM-DD.csv`

---

## 10. Componente Livewire

**Clase:** `App\Livewire\Customers\CustomerList`  
**Vista:** `resources/views/livewire/customers/customer-list.blade.php`

### Propiedades públicas (filtros)
```php
public string $search = '';
public ?int $filterService = null;
public ?int $filterStaff = null;
public ?int $filterBranch = null;
public string $filterDateFrom = '';
public string $filterDateTo = '';
public string $filterStatus = '';
public string $sortBy = 'last_appointment';
public string $sortDir = 'desc';
```

### Método `getCustomersQuery()`
Construye la query base con todos los filtros aplicados. Reutilizada tanto en `render()` (con paginación) como en `exportCsv()` (sin paginación).

### Método `render()`
Ejecuta `getCustomersQuery()->paginate(15)` y pasa también los datos para los selects de filtros (servicios, staff, branches) y las 4 stats.

### Método `exportCsv()`
Retorna un `streamDownload` con los datos filtrados en formato CSV.

### Método `updatedSearch()`, `updatedFilterService()`, etc.
Cada `updated*` llama a `$this->resetPage()`.

---

## 11. Query Principal

La query agrega datos de `Appointment` sobre `Contact`:

```php
Contact::query()
    ->withCount('appointments')                          // total_reservas
    ->withMax('appointments', 'scheduled_at')            // ultima_cita
    ->withMin('appointments', 'scheduled_at')            // primera_cita
    // Joins para filtros y columnas extras via subqueries o eager loading
    ->when($search, fn($q) => $q->where(fn($q2) => 
        $q2->where('name', 'like', "%{$search}%")
           ->orWhere('phone', 'like', "%{$search}%")
           ->orWhere('email', 'like', "%{$search}%")
    ))
    ->when($filterService, fn($q) => $q->whereHas('appointments', fn($q2) =>
        $q2->where('service_id', $this->filterService)
    ))
    // ... demás filtros
    ->orderBy(...)
    ->paginate(15);
```

Las columnas "Servicios", "Profesional más frecuente" y "Negocio más frecuente" se obtienen con subqueries o eager loading adicional sobre el resultado paginado.

---

## 12. Ruta y Navegación

**En `routes/web.php`**, dentro del grupo `admin-only`:
```php
Route::get('/clientes', CustomerList::class)->name('customers.index');
```

**En `navigation.blade.php`**, dentro del bloque del rol admin, después de "Agenda" o "Reportes":
```blade
<a href="{{ route('customers.index') }}" wire:navigate 
   class="{{ request()->routeIs('customers.*') ? $activeClass : $inactiveClass }}">
    <!-- Icono usuarios grupo -->
    Clientes
</a>
```

---

## 13. Archivos a Crear/Modificar

| Acción | Archivo |
|--------|---------|
| CREAR | `app/Livewire/Customers/CustomerList.php` |
| CREAR | `resources/views/livewire/customers/customer-list.blade.php` |
| MODIFICAR | `routes/web.php` — agregar ruta `/clientes` |
| MODIFICAR | `resources/views/livewire/layout/navigation.blade.php` — agregar link |

---

## 14. Decisiones de Diseño

- **Sin nuevo modelo**: Se usa `Contact` con relaciones existentes. No se necesita migración.
- **Stats calculadas en PHP**: Las 4 cards usan queries agregadas directas, no columnas extras en la tabla.
- **Estado calculado en PHP**: El badge de estado se calcula como atributo sobre `appointments_count` y `appointments_max_scheduled_at` ya obtenidos por `withCount`/`withMax`.
- **CSV del lado del servidor**: Descarga directa vía `streamDownload`, sin jobs ni queues dado que el volumen esperado es manejable síncronamente.
