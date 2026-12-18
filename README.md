# GuapiApp Admin

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3%20%2B%20Volt-FB70A9?style=flat-square)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)

Plataforma SaaS **multi-tenant** construida con **Laravel 12**, **Livewire 3 (Volt)** y **Tailwind CSS** para la gestión integral de agendas, reservas en línea, atención por **WhatsApp Business** en tiempo real y administración de múltiples negocios y sucursales.

---

## Capturas de pantalla

### Landing pública
![Landing de GuapiApp](docs/screenshots/landing.png)

### Acceso al panel de administración
![Pantalla de inicio de sesión](docs/screenshots/login.png)

---

## Funcionalidades principales

### 1. Multi-tenancy y Control de Acceso (RBAC)
- **Aislamiento por organización (`Tenant`)** aplicado automáticamente mediante `TenantScope` y `TenantMiddleware`.
- **Roles y permisos granulares** (`Role`, `Permission`), con soporte para sobreescrituras individuales (`UserPermissionOverride`) y alcance por negocio/sucursal (`UserScopeAssignment`).
- **Panel de SuperAdmin (`/superadmin`)** para gestionar organizaciones, supervisar negocios globales, consultar trazabilidad de citas, administrar usuarios y aprobar solicitudes de aprovisionamiento de WhatsApp (`WhatsAppProvisionRequest`).

### 2. Gestión de Negocios, Sucursales, Profesionales y Servicios
- Administración de negocios (`Client`), sucursales (`Branch`) y profesionales/staff (`StaffMember`).
- Configuración de horarios de atención por negocio (`ClientSchedule`) y por profesional (`StaffSchedule`).
- Catálogo organizado por categorías (`ServiceCategory`) y servicios (`Service`) con duración, precio y asignación de profesionales.
- Base centralizada de clientes/contactos (`Contact`) por organización.

### 3. Agenda, Bloqueos, Cobros y Google Calendar
- Calendario interactivo (`/agenda`) con vista semanal/diaria y gestión completa de citas (`Appointment`).
- **Bloqueos de agenda (`AgendaBlock`)** para indisponibilidades, descansos o feriados.
- **Registro de cobros (`AppointmentPayment`)** vinculados a cada cita.
- **Sincronización con Google Calendar** mediante `google/apiclient` (`App\Actions\SyncGoogleCalendar`).

### 4. Portal Público de Reservas y Confirmación de Citas
- **Asistente de reservas públicas (`BookingWizard`)** accesible mediante token único:
  - Por negocio: `/reservar/{token}`
  - Por negocio y profesional: `/reservar/{token}/staff/{staffToken}`
  - Por sucursal: `/reservar/sucursal/{branchToken}`
  - Por sucursal y profesional: `/reservar/sucursal/{branchToken}/staff/{staffToken}`
- **Portal de agenda e historial** para negocios (`/portal/{token}`) y profesionales (`/portal/staff/{staffToken}`).
- **Confirmación y cancelación autogestionada** por el cliente mediante enlaces con token (`/confirmar/{token}`, `/cancelar/{token}`).

### 5. Bandeja de WhatsApp Business en Tiempo Real
- **Webhook oficial de WhatsApp Cloud API** (`/webhook/whatsapp`) para verificación (`GET`) y recepción de eventos/mensajes (`POST`).
- **Bandeja unificada (`/bandeja`)** con actualización en tiempo real mediante **Laravel Reverb / Pusher** (`MessageReceived`) y creación de citas directamente desde la conversación (`AppointmentModal`).
- Gestión de **plantillas de mensajes (`MessageTemplate`)** y soporte para mensajes de bienvenida automáticos (`SendWelcomeMessage`).

### 6. Recordatorios y Notificaciones Automatizadas
- Comando programado `SendAppointmentReminders` para envío de recordatorios **24 horas** y **2 horas** antes de la cita.
- Correos transaccionales para reserva pendiente, reserva confirmada, cancelación (por negocio o cliente), recordatorios y estado de aprovisionamiento de WhatsApp (`app/Mail/`).
- Vista previa de correos para SuperAdmin en `/mail-preview/*`.

### 7. Reportes y Analítica
- Paneles en `/reportes` con métricas detalladas por:
  - Resumen general (`/reportes`)
  - Negocios (`/reportes/negocios`)
  - Servicios (`/reportes/servicios`)
  - Empleados/Profesionales (`/reportes/empleados`)
  - Cobros y pagos (`/reportes/cobros`)

---

## Arquitectura y estructura del proyecto

```text
app/
├── Actions/          # Acciones reutilizables (SendWhatsAppMessage, SyncGoogleCalendar)
├── Console/Commands/ # Comandos Artisan (SendAppointmentReminders)
├── Events/           # Eventos broadcast en tiempo real (MessageReceived)
├── Http/
│   ├── Controllers/  # Webhooks de WhatsApp, portal público, confirmaciones, mapas
│   └── Middleware/   # TenantMiddleware, PermissionMiddleware, AdminOnly, SuperAdminOnly
├── Jobs/             # Trabajos en cola (SendWelcomeMessage)
├── Livewire/         # Componentes interactivos (Calendar, Inbox, Portal, Reports, Clients, SuperAdmin, etc.)
├── Mail/             # Plantillas Mailable de notificaciones y recordatorios
├── Models/           # Modelos Eloquent y TenantScope
└── Services/         # Integraciones externas (WhatsAppService, MapService)
docs/
├── screenshots/      # Capturas de pantalla para documentación
├── superpowers/      # Especificaciones de diseño y planes técnicos por módulo
├── whatsapp_admin.sql
└── whatsapp-meta-app-multitenant.md
```

---

## Stack tecnológico

| Capa | Tecnología |
| :--- | :--- |
| **Backend** | PHP 8.2+, Laravel 12 |
| **Frontend** | Livewire 3, Livewire Volt, Tailwind CSS, Vite |
| **Tiempo real** | Laravel Reverb, Pusher PHP Server, Laravel Echo |
| **Integraciones** | WhatsApp Cloud API (Meta), Google Calendar API (`google/apiclient`) |
| **Base de datos** | MySQL 8+ (compatible con SQLite en desarrollo/pruebas) |
| **Testing** | PHPUnit 11, Mockery |

---

## Requisitos

- PHP `>= 8.2` (con extensión `pcntl`)
- Composer
- Node.js `>= 18` y npm
- MySQL 8+ (o SQLite)

---

## Instalación local

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/armandozabala/guapiapp_admin.git
   cd guapiapp_admin
   ```

2. **Instalar dependencias y preparar el archivo de entorno:**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configurar variables clave en `.env`:**
   ```env
   APP_NAME="Guapi"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=whatsapp_admin
   DB_USERNAME=root
   DB_PASSWORD=

   BROADCAST_CONNECTION=reverb
   QUEUE_CONNECTION=database
   ```

4. **Ejecutar migraciones:**
   ```bash
   php artisan migrate
   ```

---

## Ejecutar en desarrollo

- **Laravel + Vite (modo rápido):**
  ```bash
  npm run dev:full
  ```
  - Aplicación: `http://127.0.0.1:8000` (landing en `/` y acceso a la app en `/app`)
  - Vite: `http://localhost:5173`

- **Entorno completo (servidor, colas, logs en vivo y Vite):**
  ```bash
  composer dev
  ```

- **Servidor WebSocket (Laravel Reverb):**
  ```bash
  php artisan reverb:start
  ```

- **Scheduler local (recordatorios automáticos):**
  ```bash
  php artisan schedule:work
  ```

---

## Rutas principales

| Ruta | Acceso | Descripción |
| :--- | :--- | :--- |
| `/` | Público | Landing page |
| `/app` | Público / Auth | Redirige a `/dashboard` o `/login` |
| `/registro` | Invitado | Registro de nueva organización (tenant) |
| `/dashboard` | Autenticado (Tenant) | Panel principal |
| `/agenda` | Autenticado (Tenant) | Calendario, citas y bloqueos |
| `/bandeja` | Permiso `view_whatsapp` | Bandeja de WhatsApp en tiempo real |
| `/profesionales` | Permiso `manage_employees` | Gestión de profesionales |
| `/servicios` | Permiso `manage_services` | Categorías y servicios |
| `/negocios`, `/usuarios`, `/roles`, `/clientes` | Admin del Tenant | Administración del tenant |
| `/reportes/*` | Permiso `view_reports` | Reportes de negocios, servicios, empleados y cobros |
| `/reservar/{token}` | Público (throttled) | Portal público de reservas |
| `/portal/{token}` | Público (throttled) | Portal de agenda e historial |
| `/confirmar/{token}` / `/cancelar/{token}` | Público (throttled) | Confirmación y cancelación de citas |
| `/webhook/whatsapp` | Meta Webhook | Verificación y recepción de mensajes de WhatsApp |
| `/superadmin/*` | SuperAdmin | Administración global de tenants, negocios y WhatsApp |

---

## Despliegue en cPanel

El proyecto incluye el script [`build-cpanel.sh`](build-cpanel.sh) para empaquetar una versión lista para producción:

```bash
bash build-cpanel.sh
```

El script compila los assets con Vite, instala las dependencias de Composer sin paquetes de desarrollo (`--no-dev --optimize-autoloader`) y genera `cpanel-deploy.zip` listo para subir y extraer en cPanel (configurando el Document Root en `public`).

---

## Pruebas

```bash
composer test
```

---

## Documentación técnica adicional

En la carpeta [`docs/`](docs/) se encuentran guías, el esquema SQL inicial (`docs/whatsapp_admin.sql`), la documentación de WhatsApp multi-tenant (`docs/whatsapp-meta-app-multitenant.md`) y las especificaciones de diseño de cada módulo en `docs/superpowers/`.
