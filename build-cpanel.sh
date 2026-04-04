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

# ─── 6. GENERAR .env.production de ejemplo ───────────────────
echo "▶ Generando .env.production (ejemplo)..."
cat > "$TMP_DIR/whatsapp-admin/.env.production" << 'EOF'
# Renombrar este archivo a .env en el servidor

APP_NAME="WhatsApp Admin"
APP_ENV=production
APP_KEY=                          # Se genera automáticamente en setup.php
APP_DEBUG=false
APP_URL=https://tudominio.com
APP_TIMEZONE=America/Bogota

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nombre_base_de_datos
DB_USERNAME=usuario_cpanel
DB_PASSWORD=password_cpanel

QUEUE_CONNECTION=sync
BROADCAST_CONNECTION=null

CACHE_STORE=database
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=noreply@tudominio.com
MAIL_FROM_NAME="WhatsApp Admin"
# Si prefieres SMTP en lugar de sendmail, comenta la línea de arriba y descomenta estas:
#MAIL_MAILER=smtp
#MAIL_HOST=mail.tudominio.com
#MAIL_PORT=465
#MAIL_USERNAME=noreply@tudominio.com
#MAIL_PASSWORD=
#MAIL_ENCRYPTION=ssl

WHATSAPP_VERIFY_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=
WHATSAPP_BUSINESS_ACCOUNT_ID=
WHATSAPP_API_TOKEN=

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=https://tudominio.com/google/callback
EOF
echo "  ✅ .env.production creado"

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
echo "   3. Renombrar whatsapp-admin/.env.production a .env y configurarlo"
echo "   4. Abrir https://tudominio.com/setup.php"
echo "   5. Borrar setup.php al terminar"
echo ""
