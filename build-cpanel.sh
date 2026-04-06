#!/bin/bash
# ============================================================
#  build-cpanel.sh — Genera el ZIP listo para subir a cPanel
#
#  Uso: bash build-cpanel.sh
#  Resultado: cpanel-deploy.zip
#
#  Estructura del ZIP:
#    whatsapp-admin/        ← proyecto completo
#    whatsapp-admin/public/ ← apuntar document root aquí en cPanel
# ============================================================

set -e

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"
ZIP_NAME="cpanel-deploy.zip"
TMP_DIR="$(mktemp -d)"

echo ""
echo "╔══════════════════════════════════════════╗"
echo "║   WhatsApp Admin — Build para cPanel     ║"
echo "╚══════════════════════════════════════════╝"
echo ""

# ─── 1. BUILD ASSETS ─────────────────────────────────────────
echo "▶ Compilando assets (npm run build)..."
cd "$PROJECT_DIR"
VITE_PUSHER_APP_KEY=256abc30664cf74694db \
VITE_PUSHER_APP_CLUSTER=us2 \
npm run build --silent
echo "  ✅ Assets compilados"

# ─── 2. INSTALAR DEPS SIN DEV ────────────────────────────────
echo "▶ Instalando dependencias composer (sin dev)..."
composer install --no-dev --optimize-autoloader --quiet
echo "  ✅ Vendor listo"

# ─── 3. CREAR ESTRUCTURA EN TMP ──────────────────────────────
echo "▶ Creando estructura de carpetas..."
mkdir -p "$TMP_DIR/whatsapp-admin"

# ─── 4. COPIAR PROYECTO COMPLETO → whatsapp-admin/ ───────────
echo "▶ Copiando proyecto → whatsapp-admin/..."

EXCLUDE=(
    "node_modules"
    ".git"
    "tests"
    ".env"
    "*.zip"
    "*.sql"
    "build-cpanel.sh"
    "phpunit.xml"
    "vite.config.js"
    "tailwind.config.js"
    "postcss.config.js"
    "package.json"
    "package-lock.json"
    "README.md"
    "docs"
    ".DS_Store"
    "public/storage"
)

RSYNC_EXCLUDES=()
for item in "${EXCLUDE[@]}"; do
    RSYNC_EXCLUDES+=(--exclude="$item")
done

rsync -a "${RSYNC_EXCLUDES[@]}" "$PROJECT_DIR/" "$TMP_DIR/whatsapp-admin/"

# ─── 5. CREAR CARPETAS DE STORAGE VACÍAS ─────────────────────
mkdir -p "$TMP_DIR/whatsapp-admin/storage/logs"
mkdir -p "$TMP_DIR/whatsapp-admin/storage/framework/cache"
mkdir -p "$TMP_DIR/whatsapp-admin/storage/framework/sessions"
mkdir -p "$TMP_DIR/whatsapp-admin/storage/framework/views"
mkdir -p "$TMP_DIR/whatsapp-admin/storage/app/public"
mkdir -p "$TMP_DIR/whatsapp-admin/bootstrap/cache"

touch "$TMP_DIR/whatsapp-admin/storage/logs/.gitkeep"
touch "$TMP_DIR/whatsapp-admin/storage/framework/cache/.gitkeep"
touch "$TMP_DIR/whatsapp-admin/storage/framework/sessions/.gitkeep"
touch "$TMP_DIR/whatsapp-admin/storage/framework/views/.gitkeep"
touch "$TMP_DIR/whatsapp-admin/storage/app/public/.gitkeep"
touch "$TMP_DIR/whatsapp-admin/bootstrap/cache/.gitkeep"

# ─── 5b. REEMPLAZAR SYMLINK public/storage POR CARPETA REAL ──
# En cPanel los symlinks no funcionan entre directorios.
# Eliminamos el symlink y creamos una carpeta real que apunta
# al mismo contenido que storage/app/public.
echo "▶ Convirtiendo public/storage de symlink a carpeta real..."
rm -f "$TMP_DIR/whatsapp-admin/public/storage"
mkdir -p "$TMP_DIR/whatsapp-admin/public/storage"
# Copiar archivos subidos (logos, etc.) si existen localmente
if [ -d "$PROJECT_DIR/storage/app/public" ] && [ "$(ls -A "$PROJECT_DIR/storage/app/public" 2>/dev/null)" ]; then
    cp -r "$PROJECT_DIR/storage/app/public/." "$TMP_DIR/whatsapp-admin/public/storage/"
fi
touch "$TMP_DIR/whatsapp-admin/public/storage/.gitkeep"
echo "  ✅ public/storage como carpeta real"

# ─── 6. GENERAR .env listo para usar ─────────────────────────
echo "▶ Generando .env..."
cat > "$TMP_DIR/whatsapp-admin/.env" << 'EOF'
APP_NAME="Guapi"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://agenda.armandozabala.dev
APP_TIMEZONE=America/Bogota

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=qneiynco_whatsapp_admin
DB_USERNAME=qneiynco_administrador
DB_PASSWORD=$DriArm2704$

QUEUE_CONNECTION=sync
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=2137334
PUSHER_APP_KEY=256abc30664cf74694db
PUSHER_APP_SECRET=1ab20bfd3c96e0687680
PUSHER_APP_CLUSTER=us2
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https

VITE_PUSHER_APP_KEY=256abc30664cf74694db
VITE_PUSHER_APP_CLUSTER=us2

CACHE_STORE=database
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp
MAIL_HOST=mail.armandozabala.dev
MAIL_PORT=465
MAIL_USERNAME=info@armandozabala.dev
MAIL_PASSWORD=ArmZba1986
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=info@armandozabala.dev
MAIL_FROM_NAME="Guapi"

WHATSAPP_VERIFY_TOKEN=guapi2026
WHATSAPP_PHONE_NUMBER_ID=1108271542362327
WHATSAPP_BUSINESS_ACCOUNT_ID=1298279688914464
WHATSAPP_API_TOKEN=EAAVHDYwKOUEBRGpyyLwLPMZA99H3Kt3NExzkvDZCrskfpBSJ7t6Q88PYEZCxMDSTuQQbZAHvY6Rh435cKhw1fZBGf6hrhx45u4sl0tnQAmKrN5amAhk6YSeey2zIixtsGQdEzl5ODkJh0R49AtrHzQFTZC9ZC9X4i9ZCtXexWaesTcPIOW5uin5jS2KVNF3pAPHrqSySoz4gr13rqpimu8muH71HDAYjemnKghgQbC1cC9F1PdZAz4Md7gYALH8dQUQiYWQjl4rFJH2txgPFri4L0NZBL4OqNszIQZD

GUAPI_SUPERADMIN_EMAIL=armandozabala@gmail.com

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=https://agenda.armandozabala.dev/google/callback
EOF
echo "  ✅ .env creado"

# ─── 7. CREAR ZIP ────────────────────────────────────────────
echo "▶ Creando ZIP..."
cd "$TMP_DIR"
zip -r "$PROJECT_DIR/$ZIP_NAME" . -x "*.DS_Store" > /dev/null
echo "  ✅ ZIP creado"

# ─── 8. LIMPIAR TMP ──────────────────────────────────────────
rm -rf "$TMP_DIR"

# Restaurar vendor completo para desarrollo local
echo "▶ Restaurando vendor de desarrollo..."
cd "$PROJECT_DIR"
composer install --quiet
echo "  ✅ Vendor restaurado"

# ─── RESULTADO ───────────────────────────────────────────────
ZIP_SIZE=$(du -sh "$PROJECT_DIR/$ZIP_NAME" | cut -f1)
echo ""
echo "╔══════════════════════════════════════════╗"
echo "║   ✅ ZIP listo: $ZIP_NAME ($ZIP_SIZE)   "
echo "╚══════════════════════════════════════════╝"
echo ""
echo "📂 Estructura dentro del ZIP:"
echo "   whatsapp-admin/        → subir a la raíz del hosting"
echo "   whatsapp-admin/public/ → apuntar document root aquí en cPanel"
echo ""
echo "📋 Pasos finales:"
echo "   1. Subir el ZIP y descomprimirlo en cPanel File Manager"
echo "   2. En cPanel → Domains → cambiar Document Root a: whatsapp-admin/public"
echo "   3. Editar whatsapp-admin/.env → completar DB_DATABASE, DB_USERNAME, DB_PASSWORD"
echo "   4. Abrir https://agenda.armandozabala.dev/setup.php"
echo "   5. Borrar setup.php al terminar"
echo ""
