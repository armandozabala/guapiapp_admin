<?php
/**
 * SCRIPT DE CONFIGURACIÓN INICIAL PARA CPANEL
 *
 * 1. Sube este archivo junto con el proyecto
 * 2. Abre en el navegador: https://tudominio.com/setup.php
 * 3. BORRA ESTE ARCHIVO INMEDIATAMENTE DESPUÉS
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$laravelPath = dirname(__DIR__);

// Si el proyecto está en subcarpeta (estructura cPanel)
if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    $laravelPath = dirname(__DIR__) . '/whatsapp-admin';
}

echo "<html><head><title>Setup WhatsApp Admin</title>";
echo "<style>
body{font-family:monospace;background:#111827;color:#eee;padding:20px;}
.error{color:#f87171;} .ok{color:#34d399;} .warn{color:#fbbf24;}
pre{background:#000;padding:15px;border-radius:6px;overflow-x:auto;}
h1{color:#fff;} h2{color:#a78bfa;} h3{color:#60a5fa;}
table{border-collapse:collapse;width:100%;margin:10px 0;}
td,th{padding:6px 12px;text-align:left;border:1px solid #374151;}
th{background:#1f2937;}
</style>";
echo "</head><body>";
echo "<h1>⚙️ WhatsApp Admin — Setup</h1>";

// ─── VERIFICAR EXTENSIONES PHP ───────────────────────────────────────────────
echo "<h2>1. Verificación del entorno</h2><pre>";
echo "<h3>PHP " . PHP_VERSION . "</h3>";

$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'curl', 'json', 'xml', 'tokenizer', 'ctype', 'bcmath'];
$allOk = true;

echo "<table><tr><th>Extensión</th><th>Estado</th></tr>";
foreach ($required as $ext) {
    $loaded = extension_loaded($ext);
    if (!$loaded) $allOk = false;
    echo "<tr><td>$ext</td><td>" . ($loaded ? "<span class='ok'>✅ OK</span>" : "<span class='error'>❌ FALTA</span>") . "</td></tr>";
}
echo "</table>";

if (!$allOk) {
    echo "<span class='error'>❌ Faltan extensiones PHP. Activarlas en cPanel → PHP Extensions antes de continuar.</span>\n";
    echo "</pre></body></html>";
    exit;
}
echo "<span class='ok'>✅ Todas las extensiones están disponibles</span>\n";
echo "</pre>";

// ─── VERIFICAR PROYECTO ───────────────────────────────────────────────────────
if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    echo "<pre><span class='error'>❌ No se encuentra el proyecto en: $laravelPath</span>\n";
    echo "<span class='warn'>Abre debug.php primero para encontrar la ruta correcta.</span></pre>";
    echo "</body></html>";
    exit;
}

require $laravelPath . '/vendor/autoload.php';
$app = require_once $laravelPath . '/bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Artisan;

echo "<h2>2. Configuración de la aplicación</h2><pre>";

// ─── GENERAR APP_KEY SI FALTA ─────────────────────────────────────────────────
echo "=== APP KEY ===\n";
try {
    if (empty(config('app.key'))) {
        Artisan::call('key:generate', ['--force' => true]);
        echo Artisan::output();
        echo "<span class='ok'>✅ APP_KEY generado</span>\n\n";
    } else {
        echo "<span class='ok'>✅ APP_KEY ya configurado</span>\n\n";
    }
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── LIMPIAR CACHE ────────────────────────────────────────────────────────────
echo "=== LIMPIANDO CACHE ===\n";
try {
    Artisan::call('config:clear');  echo Artisan::output();
    Artisan::call('cache:clear');   echo Artisan::output();
    Artisan::call('view:clear');    echo Artisan::output();
    Artisan::call('route:clear');   echo Artisan::output();
    echo "<span class='ok'>✅ Cache limpiado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── EJECUTAR MIGRACIONES ─────────────────────────────────────────────────────
echo "=== EJECUTANDO MIGRACIONES ===\n";
try {
    Artisan::call('migrate', ['--force' => true]);
    echo Artisan::output();
    echo "<span class='ok'>✅ Migraciones completadas</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error en migraciones: " . $e->getMessage() . "</span>\n\n";
}

// ─── STORAGE LINK ─────────────────────────────────────────────────────────────
echo "=== STORAGE LINK ===\n";
try {
    Artisan::call('storage:link');
    echo Artisan::output();
    echo "<span class='ok'>✅ Storage link creado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='warn'>⚠️ " . $e->getMessage() . " (puede ignorarse si ya existe)</span>\n\n";
}

// ─── CACHE DE PRODUCCIÓN ──────────────────────────────────────────────────────
echo "=== GENERANDO CACHE DE PRODUCCIÓN ===\n";
try {
    Artisan::call('config:cache');  echo Artisan::output();
    Artisan::call('route:cache');   echo Artisan::output();
    Artisan::call('view:cache');    echo Artisan::output();
    echo "<span class='ok'>✅ Cache de producción generado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── VERIFICAR PERMISOS ───────────────────────────────────────────────────────
echo "=== VERIFICANDO PERMISOS ===\n";
$paths = [
    $laravelPath . '/storage' => 'storage/',
    $laravelPath . '/bootstrap/cache' => 'bootstrap/cache/',
];
foreach ($paths as $path => $label) {
    if (is_writable($path)) {
        echo "<span class='ok'>✅ $label es escribible</span>\n";
    } else {
        echo "<span class='error'>❌ $label NO es escribible — cambiar permisos a 755 en cPanel</span>\n";
    }
}

echo "</pre>";
echo "<h2 class='warn'>⚠️ IMPORTANTE: BORRA ESTE ARCHIVO (setup.php) AHORA MISMO</h2>";
echo "<p><a href='/' style='color:#34d399;font-size:18px;'>Ir a WhatsApp Admin →</a></p>";
echo "</body></html>";
