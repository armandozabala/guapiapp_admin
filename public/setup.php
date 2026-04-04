<?php
/**
 * SCRIPT DE CONFIGURACIÓN INICIAL
 *
 * 1. Sube este archivo junto con el proyecto
 * 2. Abre en el navegador: https://tudominio.com/setup.php
 * 3. BORRA ESTE ARCHIVO INMEDIATAMENTE DESPUÉS
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$laravelPath = dirname(__DIR__);

// Si el proyecto está en una subcarpeta
if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    $laravelPath = dirname(__DIR__) . '/whatsapp-admin';
}

echo "<html><head><title>Setup WhatsApp Admin</title>";
echo "<style>body{font-family:monospace;background:#111827;color:#eee;padding:20px;} .error{color:#f87171;} .ok{color:#34d399;} .warn{color:#fbbf24;} pre{background:#000;padding:15px;border-radius:6px;} h1{color:#fff;} h2{color:#a78bfa;}</style>";
echo "</head><body>";
echo "<h1>⚙️ WhatsApp Admin — Setup</h1>";

if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    echo "<p class='error'>❌ No se encuentra el proyecto en: $laravelPath</p>";
    echo "<p class='warn'>Abre debug.php primero para encontrar la ruta correcta.</p>";
    echo "</body></html>";
    exit;
}

require $laravelPath . '/vendor/autoload.php';
$app = require_once $laravelPath . '/bootstrap/app.php';

// En Laravel 13 usamos el Application para comandos Artisan
use Illuminate\Support\Facades\Artisan;

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<pre>";

// Limpiar cache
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

// Ejecutar migraciones
echo "=== EJECUTANDO MIGRACIONES ===\n";
try {
    Artisan::call('migrate', ['--force' => true]);
    echo Artisan::output();
    echo "<span class='ok'>✅ Migraciones completadas</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error en migraciones: " . $e->getMessage() . "</span>\n\n";
}

// Storage link
echo "=== STORAGE LINK ===\n";
try {
    Artisan::call('storage:link');
    echo Artisan::output();
    echo "<span class='ok'>✅ Storage link creado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// Cache de producción
echo "=== GENERANDO CACHE DE PRODUCCIÓN ===\n";
try {
    Artisan::call('config:cache');  echo Artisan::output();
    Artisan::call('route:cache');   echo Artisan::output();
    echo "<span class='ok'>✅ Cache de producción generado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

echo "</pre>";
echo "<h2 class='warn'>⚠️ IMPORTANTE: BORRA ESTE ARCHIVO (setup.php) AHORA MISMO</h2>";
echo "<p><a href='/' style='color:#34d399;font-size:18px;'>Ir a WhatsApp Admin →</a></p>";
echo "</body></html>";
