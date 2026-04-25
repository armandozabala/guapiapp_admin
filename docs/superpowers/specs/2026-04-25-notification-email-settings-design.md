# Email de Notificaciones Configurable — Design Spec

**Fecha:** 2026-04-25
**Estado:** Aprobado

---

## Problema

El administrador de la cuenta recibe todas las notificaciones de reservas y cancelaciones en su correo personal de admin. No hay forma de redirigirlas a un correo dedicado sin que el admin también las siga recibiendo.

---

## Solución

Permitir configurar un email dedicado por negocio (`booking_email`) que, cuando está presente, reemplaza completamente los emails de los admins como destinatario de notificaciones. Si no está configurado, se mantiene el comportamiento actual (enviar a los admins activos del tenant).

---

## Alcance

- Sin migraciones — el campo `booking_email` ya existe en la tabla `clients`.
- No afecta emails enviados al cliente final, solo los que van al admin/negocio.
- Aplica a: reservas nuevas y cancelaciones de clientes (todos los lugares que llaman `adminNotificationEmails()`).

---

## Cambios

### 1. Lógica — `app/Models/Client.php`

Modificar `adminNotificationEmails()` para comportamiento exclusivo:

```php
public function adminNotificationEmails(): array
{
    if ($this->booking_email) {
        return [$this->booking_email];
    }

    return User::withoutGlobalScopes()
        ->where('tenant_id', $this->tenant_id)
        ->where('role', 'admin')
        ->where('active', true)
        ->pluck('email')
        ->toArray();
}
```

**Antes:** `booking_email` se agregaba como destinatario adicional junto a los admins.
**Después:** si `booking_email` está configurado, es el único destinatario.

### 2. Nuevo componente Livewire — `NotificationSettings`

**Archivo PHP:** `app/Livewire/Settings/NotificationSettings.php`

Responsabilidades:
- Cargar los negocios activos del tenant del usuario autenticado
- Exponer un array de emails editables indexados por `client_id`
- Método `save(int $clientId)` para guardar el email de un negocio puntual
- Validación: `nullable|email|max:255`
- Despachar toast de éxito/error tras guardar

**Archivo Blade:** `resources/views/livewire/settings/notification-settings.blade.php`

UI: card con header "Notificaciones por email", descripción explicando el comportamiento, y por cada negocio activo un campo `<input type="email">` inline con botón "Guardar". Sin modal.

### 3. Integración en Settings — `resources/views/settings.blade.php`

Agregar la nueva card dentro del bloque `@else` (vista admin, no superadmin), entre "Accesos rápidos" y "Configuración de WhatsApp":

```blade
<livewire:settings.notification-settings />
```

---

## Comportamiento esperado

| Escenario | Destinatarios |
|-----------|---------------|
| `booking_email` configurado | Solo `booking_email` |
| `booking_email` vacío/null | Todos los admins activos del tenant |

---

## Fuera de alcance

- No se elimina el campo `booking_email` del modal de credenciales de WhatsApp (queda como acceso alternativo).
- No se agrega lógica de verificación del email (enviar un mail de prueba).
- No hay soporte para múltiples emails de notificación por negocio.
