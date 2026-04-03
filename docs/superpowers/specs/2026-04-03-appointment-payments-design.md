# Diseño: Pagos y Abonos en Citas

**Fecha:** 2026-04-03  
**Estado:** Aprobado

## Resumen

El administrador puede registrar abonos y pagos completos por cada cita. El calendario muestra visualmente el estado de pago de cada cita mediante badges de color. Los servicios tienen un precio definido por negocio. El sistema diferencia entre sin pago, abonado y pagado totalmente.

---

## 1. Base de datos

### Modificación a `services`
Agregar columna `price` (decimal 10,2, nullable). Precio opcional por servicio, definido por cada negocio.

### Nueva tabla `appointment_payments`

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | bigint PK | |
| `appointment_id` | FK → appointments | Cita asociada |
| `type` | enum: `abono`, `final` | Tipo de pago |
| `amount` | decimal(10,2) | Monto pagado |
| `method` | enum: `efectivo`, `transferencia`, `tarjeta`, `otro` | Medio de pago |
| `paid_at` | datetime | Fecha/hora del pago |
| `notes` | string, nullable | Observaciones opcionales |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |

### Accessor `payment_status` en `Appointment`

Calculado dinámicamente desde los pagos registrados:
- `unpaid` — sin ningún pago
- `partial` — tiene abono pero no pago final
- `paid` — tiene pago final registrado

---

## 2. UI en el calendario y modales

### Badges en tarjetas del calendario
- **Sin pago (unpaid):** badge rojo o sin badge
- **Abonado (partial):** badge amarillo con símbolo "$"
- **Pagado (paid):** badge verde con "✓"

### Botón "Realizar pago"
Disponible en el modal de crear cita y en el modal de editar cita.

### Modal "Realizar pago" — campos
| Campo | Tipo | Notas |
|---|---|---|
| Tipo | radio: Abono / Pago completo | |
| Monto | decimal | Pre-rellena con precio del servicio si es pago completo |
| Medio de pago | select: Efectivo / Transferencia / Tarjeta / Otro | |
| Fecha | date | Por defecto hoy |
| Notas | string, opcional | |

### Resumen de pagos en modal de edición
- Total del servicio: `$xxx`
- Abono registrado: `$xxx` (método, fecha) — si existe
- Saldo pendiente: `$xxx`
- Botón contextual:
  - Sin pagos → "Registrar abono"
  - Con abono → "Registrar pago final"
  - Con pago final → sin botón (pagado completo)

---

## 3. Gestión de precio en servicios y validaciones

### Precio en servicios
- El formulario de crear/editar servicio agrega campo **Precio** (opcional)
- Si no tiene precio, el campo monto en el modal de pago queda vacío para ingreso manual

### Validaciones de negocio
- Máximo **un abono** por cita
- Máximo **un pago final** por cita
- El monto debe ser `> 0`
- Los pagos no se pueden eliminar (solo registrar), para mantener trazabilidad

### Fuera del alcance (esta versión)
- Reporte/listado global de pagos
- Devoluciones o correcciones de pagos
- Integración con pasarela de pago

---

## Decisiones de diseño

- **Opción A elegida** (tabla separada) sobre columnas inline (Opción B): mantiene historial limpio y permite auditar cada transacción individualmente
- **Precio en servicios es opcional** para no romper flujos existentes
- **Solo el admin** puede registrar pagos
- **Un abono + un pago final** como máximo, sin pagos múltiples acumulados en esta versión
