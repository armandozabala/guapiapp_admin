# Diseño: Sistema de Roles y Permisos RBAC

**Fecha:** 2026-04-14  
**Estado:** Aprobado  
**Proyecto:** whatsapp-admin

---

## Contexto

El sistema actual tiene tres roles fijos (`superadmin`, `admin`, `agente`) con autorización basada en middleware y Gates de Laravel. Los usuarios admin ven todos los negocios del tenant; los agentes solo ven los negocios asignados explícitamente.

**Problema:** No existe granularidad por sucursal, no hay permisos ajustables por usuario, el rol `agente` no encaja con las necesidades operativas reales, y las sucursales no tienen integración propia de WhatsApp.

---

## Objetivo

Implementar un sistema RBAC extensible con:
- Roles configurables por tenant con permisos base definidos
- Ajustes de permisos por usuario individual
- Alcance (scope) asignable por negocio completo o por sucursales específicas
- WhatsApp propio por sucursal
- Reemplazo del rol `agente` por `recepcionista`

---

## Roles del sistema

| Rol | Descripción | Reemplaza |
|-----|-------------|-----------|
| `superadmin` | Acceso total al sistema, sin tenant | Sin cambio |
| `admin` | Gestión completa dentro de su scope | Sin cambio |
| `recepcionista` | Operaciones de agenda y config limitada | `agente` |

Los roles `admin` y `recepcionista` son roles de sistema (`is_system = true`): no se pueden eliminar, pero sí se pueden clonar como base para roles personalizados.

---

## Catálogo de permisos

### Grupo: agenda
| Clave | Descripción | Admin | Recepcionista |
|-------|-------------|-------|---------------|
| `view_agenda` | Ver agenda | ✅ | ✅ |
| `create_appointment` | Crear citas | ✅ | ✅ |
| `edit_appointment` | Editar citas | ✅ | ✅ |
| `cancel_appointment` | Cancelar citas | ✅ | ✅ |
| `confirm_appointment` | Confirmar citas | ✅ | ✅ |
| `change_appointment_status` | Cambiar estado de citas | ✅ | ✅ |
| `notify_client` | Enviar aviso al cliente | ✅ | ✅ |
| `block_schedule` | Bloquear horarios de empleados | ✅ | ✅ |

### Grupo: whatsapp
| Clave | Descripción | Admin | Recepcionista |
|-------|-------------|-------|---------------|
| `view_whatsapp` | Acceder a la bandeja de WhatsApp | ✅ | ❌ |

### Grupo: config
| Clave | Descripción | Admin | Recepcionista |
|-------|-------------|-------|---------------|
| `manage_employees` | Crear y editar empleados | ✅ | ✅ |
| `manage_services` | Crear y editar servicios | ✅ | ✅ |
| `assign_services` | Asignar servicios a empleados | ✅ | ✅ |

### Grupo: management
| Clave | Descripción | Admin | Recepcionista |
|-------|-------------|-------|---------------|
| `manage_users` | Gestionar usuarios del tenant | ✅ | ❌ |
| `manage_businesses` | Gestionar negocios y sucursales | ✅ | ❌ |
| `view_reports` | Ver reportes | ✅ | ❌ |

---

## Base de datos

### Tabla: `permissions`
```sql
id               BIGINT PK
key              VARCHAR UNIQUE NOT NULL   -- e.g. 'view_agenda'
description      VARCHAR NOT NULL
group            VARCHAR NOT NULL          -- 'agenda' | 'whatsapp' | 'config' | 'management'
created_at       TIMESTAMP
updated_at       TIMESTAMP
```

### Tabla: `roles`
```sql
id                   BIGINT PK
tenant_id            BIGINT FK nullable    -- null = rol de sistema (compartido entre todos los tenants)
name                 VARCHAR NOT NULL      -- 'Admin', 'Recepcionista'
slug                 VARCHAR NOT NULL      -- 'admin', 'recepcionista'
is_system            BOOLEAN DEFAULT false -- true = no borrable ni eliminable
default_permissions  JSON NOT NULL         -- array de keys habilitadas por defecto
created_at           TIMESTAMP
updated_at           TIMESTAMP

UNIQUE(tenant_id, slug)
-- Nota: (null, 'admin') y (1, 'admin') pueden coexistir:
--   tenant_id=null → rol de sistema, disponible para todos los tenants
--   tenant_id=X    → rol personalizado del tenant X
```

**Resolución de roles al listar para un tenant:**
```sql
SELECT * FROM roles WHERE tenant_id = :tenant_id OR tenant_id IS NULL
ORDER BY is_system DESC, name ASC
```
Los roles de sistema aparecen primero. Un tenant puede tener su propio rol `admin` personalizado sin afectar a otros.

### Tabla: `user_permission_overrides`
```sql
id               BIGINT PK
user_id          BIGINT FK NOT NULL
permission_key   VARCHAR NOT NULL
granted          BOOLEAN NOT NULL    -- true = conceder, false = revocar
created_at       TIMESTAMP
updated_at       TIMESTAMP

UNIQUE(user_id, permission_key)
```

### Tabla: `user_scope_assignments`
```sql
id               BIGINT PK
user_id          BIGINT FK NOT NULL
client_id        BIGINT FK nullable
branch_id        BIGINT FK nullable
created_at       TIMESTAMP
updated_at       TIMESTAMP

-- Restricción: al menos uno de client_id o branch_id debe estar definido
```

### Cambios en tabla `users`
- Agregar columna `role_id BIGINT FK → roles.id nullable`
- Mantener columna `role` solo para detección de `superadmin`
- La columna `role` eventualmente solo tendrá valor en superadmins

### Cambios en tabla `branches`
- Agregar `phone_number_id VARCHAR nullable`
- Agregar `wa_access_token TEXT nullable`

---

## Lógica de autorización

### User model — métodos nuevos

```php
/**
 * Verifica si el usuario tiene un permiso.
 * Orden de prioridad: superadmin > override individual > permisos base del rol
 */
public function hasPermission(string $key): bool
{
    if ($this->isSuperAdmin()) return true;

    $override = $this->permissionOverrides()
        ->where('permission_key', $key)->first();
    if ($override) return $override->granted;

    return in_array($key, $this->role->default_permissions ?? []);
}

/** IDs de clientes (negocios) accesibles por este usuario */
public function getScopedClientIds(): Collection

/** IDs de sucursales accesibles por este usuario */
public function getScopedBranchIds(): Collection
```

### Middleware: `PermissionMiddleware`

```php
// Registro: 'permission' => PermissionMiddleware::class
// Uso en rutas: ->middleware('permission:manage_users')
// Resultado: 403 si el usuario no tiene el permiso
```

### Gates actualizadas

```php
Gate::define('manage-clients',  fn($u) => $u->hasPermission('manage_businesses'));
Gate::define('manage-users',    fn($u) => $u->hasPermission('manage_users'));
Gate::define('view-whatsapp',   fn($u) => $u->hasPermission('view_whatsapp'));
Gate::define('access-client',   fn($u, $client) =>
    $u->isSuperAdmin() ||
    $u->getScopedClientIds()->contains($client->id)
);
```

### InboxPanel — scoping actualizado

```php
// Solo entra si tiene permiso view_whatsapp (protegido por gate/middleware)
$clientIds = $user->isSuperAdmin()
    ? Client::where('active', true)->pluck('id')
    : $user->getScopedClientIds();
```

---

## Migración de datos existentes

| Dato actual | Destino |
|-------------|---------|
| `users.role = 'admin'` | `role_id` → rol sistema `admin`; scope = todos los clientes del tenant |
| `users.role = 'agent'` | `role_id` → rol sistema `recepcionista`; scope migrado desde pivot `client_user` |
| `users.role = 'superadmin'` | Sin cambio, `role_id` = null |
| Pivot `client_user` | Migrar a `user_scope_assignments` con `client_id` poblado |

---

## Interfaz de usuario

### Página `/usuarios` — cambios en formulario
- Selector de rol: dropdown desde tabla `roles` del tenant
- Sección **Alcance**: asignar a negocio completo o sucursales específicas con buscador
- Sección **Permisos personalizados**: checkboxes agrupados, estado base del rol indicado visualmente, overrides destacados

### Página `/roles` — nueva
- Solo accesible para usuarios con `manage_users`
- Lista roles del tenant; roles de sistema marcados como no borrables
- Crear rol personalizado: nombre + checkboxes de permisos
- Editar permisos base de roles existentes

### Página de sucursales — sección WhatsApp
- Campos `Phone Number ID` y `Access Token` en formulario de sucursal
- Indicador visual: configurado / no configurado

### Navegación condicional (sidebar)
| Sección | Admin | Recepcionista |
|---------|-------|---------------|
| Bandeja | `view_whatsapp` ✅ | ❌ |
| Agenda | ✅ | ✅ |
| Reportes | `view_reports` ✅ | ❌ |
| Config (completa) | ✅ | ❌ |
| Config (empleados + servicios) | — | ✅ (solo su scope) |
| Usuarios | `manage_users` ✅ | ❌ |
| Roles | `manage_users` ✅ | ❌ |

---

## Migraciones necesarias (orden)

1. `create_permissions_table` + seeder del catálogo de 14 permisos
2. `create_roles_table` + seeder de roles de sistema (`admin`, `recepcionista`) con sus `default_permissions`
3. `add_role_id_to_users_table` + migración de datos (`admin` → rol admin, `agent` → rol recepcionista)
4. `create_user_permission_overrides_table`
5. `create_user_scope_assignments_table` + migración desde `client_user`
6. `add_whatsapp_fields_to_branches_table`

---

## Fuera de alcance (esta iteración)

- Bandeja de WhatsApp para recepcionista
- Roles con scope diferente por negocio/sucursal en el mismo usuario
- Permisos a nivel de registro individual
