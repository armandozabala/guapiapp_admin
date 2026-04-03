# Diseño: Bloqueo de Agenda

**Fecha:** 2026-04-03  
**Estado:** Aprobado

## Resumen

El administrador puede bloquear franjas horarias en la agenda (días completos o rangos de horas) con un motivo. Los bloqueos aplican globalmente a todos los negocios. Durante esos períodos no se pueden crear citas, y el portal público no muestra esos horarios como disponibles.

---

## 1. Base de datos y modelo

### Tabla `agenda_blocks`

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | bigint PK | |
| `starts_at` | datetime | Inicio del bloqueo |
| `ends_at` | datetime | Fin del bloqueo |
| `all_day` | boolean | Si cubre el día completo (ignora hora) |
| `reason` | string | Motivo del bloqueo (requerido) |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |

### Modelo `AgendaBlock`

- Scope `active()`: filtra bloqueos donde `ends_at > now()`
- Scope `overlapping($start, $end)`: filtra bloqueos que se solapan con un rango dado
- Solo accesible/modificable por usuarios admin

---

## 2. UI en el calendario del admin

### Botón nuevo en la barra superior
- Botón **"Bloquear horario"** junto a "Nueva cita" (icono candado, color rojo/naranja)

### Modal de creación
Campos:
- **Fecha inicio** (date, requerido)
- **¿Todo el día?** (checkbox) — oculta los campos de hora cuando está activo
- **Hora inicio** (time, requerido si no es todo el día)
- **Hora fin** (time, requerido si no es todo el día, debe ser > hora inicio)
- **Motivo** (string, requerido)

### Visualización en el calendario
- Franjas **rojas semitransparentes** que cubren el rango horario del bloqueo
- El motivo se muestra en texto dentro de la franja
- En vista `all_day`, la franja cubre la columna completa del día

### Eliminación
- Click sobre la franja de bloqueo abre confirmación
- Al confirmar, se elimina el registro

---

## 3. Validaciones y portal

### Al crear una cita
- Antes de guardar, verificar que el rango `[scheduled_at, ends_at]` no se solape con ningún bloqueo activo
- Si hay conflicto: error de validación *"Ese horario está bloqueado: [motivo]"*

### Portal público (`/portal/{token}/agenda`)
- Los slots que coincidan con un bloqueo activo no se muestran como disponibles
- El motivo **no** se expone al cliente final
- Filtro en backend al generar los slots disponibles

### Bloqueos pasados
- No se eliminan automáticamente
- El scope `active()` excluye bloqueos con `ends_at` pasado
- No afectan validaciones ni portal

---

## Decisiones de diseño

- **Opción A elegida** sobre reutilizar `appointments` (Opción B) o JSON (Opción C): mantiene separación limpia de concerns y deja abierta la extensión futura a bloqueos por negocio específico
- **Solo admin** puede crear/eliminar bloqueos
- **Bloqueos globales** (no por negocio) en esta versión
