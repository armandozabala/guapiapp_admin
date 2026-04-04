# WhatsApp Business API — Arquitectura Multitenant con Meta

## Una sola Meta App para todos los tenants

No es necesario registrar una app por tenant. Con **una sola app en developers.facebook.com** se pueden manejar todos los negocios del sistema.

## Cómo funciona

- Una app de Meta puede tener **múltiples Phone Number IDs** — uno por negocio.
- Cada negocio almacena su propio `phone_number_id` y `wa_access_token` (tabla `clients`).
- El webhook es uno solo: `/webhook/whatsapp/{client}` — el `{client}` identifica a qué negocio pertenece cada mensaje entrante.

## Lo que necesita cada negocio

| Campo | Descripción |
|---|---|
| `phone_number_id` | ID asignado por Meta al registrar el número en la app |
| `wa_access_token` | Token de acceso (puede ser compartido via System User) |

## Recomendación para producción

1. Crear un **System User** en Meta Business Manager con permisos sobre todos los números.
2. Generar un token permanente para ese System User.
3. Usar ese token en todos los negocios → evita tokens temporales que expiran cada 24h.

## Resumen

> Una sola app de Meta + múltiples números de WhatsApp = arquitectura multitenant lista.
