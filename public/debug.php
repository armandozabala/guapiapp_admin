<?php
/**
 * SCRIPT DE DIAGNÓSTICO - BORRA DESPUÉS DE USAR
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<html><head><title>Debug WhatsApp Admin</title>";
echo "<style>body{font-family:monospace;background:#111827;color:#eee;padding:20px;} .ok{color:#34d399;} .error{color:#f87171;} .warn{color:#fbbf24;} pre{background:#000;padding:10px;overflow:auto;border-radius:6px;} h2{color:#a78bfa;} h1{color:#fff;}</style>";
echo "</head><body>";
echo "<h1>🔍 Diagnóstico WhatsApp Admin</h1>";

// 1. Info PHP
echo "<h2>1. PHP</h2>";
$phpVersion = phpversion();
echo "<p>Versión PHP: <strong>$phpVersion</strong>";
echo (version_compare($phpVersion, '8.3.0', '>=') ? " <span class='ok'>✅ OK (requiere 8.3+)</span>" : " <span class='error'>❌ Necesitas PHP 8.3+ — tu hosting tiene $phpVersion</span>") . "</p>";

// 2. Extensiones requeridas
echo "<h2>2. Extensiones PHP</h2>";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'curl', 'fileinfo', 'intl'];
foreach ($required as $ext) {
    $loaded = extension_loaded($ext);
    echo "<p>$ext: " . ($loaded ? "<span class='ok'>✅ OK</span>" : "<span class='error'>❌ FALTA</span>") . "</p>";
}

// 3. Rutas
echo "<h2>3. Rutas</h2>";
echo "<p>Directorio actual (public/): <code>" . __DIR__ . "</code></p>";
echo "<p>Directorio padre: <code>" . dirname(__DIR__) . "</code></p>";

$possiblePaths = [
    dirname(__DIR__),
    dirname(__DIR__) . '/whatsapp-admin',
    '/home/' . get_current_user() . '/whatsapp-admin',
];

echo "<h2>4. Buscando proyecto Laravel</h2>";
$laravelPath = null;

foreach ($possiblePaths as $path) {
    $vendorExists  = file_exists($path . '/vendor/autoload.php');
    $envExists     = file_exists($path . '/.env');
    $bootstrapExists = file_exists($path . '/bootstrap/app.php');

    echo "<p>Probando: <code>$path</code></p><ul>";
    echo "<li>vendor/autoload.php: " . ($vendorExists   ? "<span class='ok'>✅</span>" : "<span class='error'>❌</span>") . "</li>";
    echo "<li>.env: "               . ($envExists       ? "<span class='ok'>✅</span>" : "<span class='error'>❌</span>") . "</li>";
    echo "<li>bootstrap/app.php: "  . ($bootstrapExists ? "<span class='ok'>✅</span>" : "<span class='error'>❌</span>") . "</li>";
    echo "</ul>";

    if ($vendorExists && $bootstrapExists) {
        $laravelPath = $path;
        echo "<p class='ok'>✅ ENCONTRADO en: $path</p>";
        break;
    }
}

if (!$laravelPath) {
    echo "<p class='error'>❌ No se encontró el proyecto Laravel</p>";
    echo "<h3>Estructura de directorios:</h3><pre>";
    $parentDir = dirname(__DIR__);
    if (is_dir($parentDir)) {
        foreach (scandir($parentDir) as $file) {
            if ($file !== '.' && $file !== '..') {
                echo (is_dir("$parentDir/$file") ? '📁' : '📄') . " $file\n";
            }
        }
    }
    echo "</pre>";
    echo "<p class='warn'>⚠️ Ajustá la ruta en index.php: <code>\$laravelPath = '" . dirname(__DIR__) . "/whatsapp-admin';</code></p>";
    echo "</body></html>";
    exit;
}

// 5. Permisos
echo "<h2>5. Permisos</h2>";
$storagePath = $laravelPath . '/storage';
$cachePath   = $laravelPath . '/bootstrap/cache';
echo "<p>storage/: "          . (is_writable($storagePath) ? "<span class='ok'>✅ Escribible</span>" : "<span class='error'>❌ NO escribible — ejecutá: chmod -R 775 storage/</span>") . "</p>";
echo "<p>bootstrap/cache/: "  . (is_writable($cachePath)   ? "<span class='ok'>✅ Escribible</span>" : "<span class='error'>❌ NO escribible — ejecutá: chmod -R 775 bootstrap/cache/</span>") . "</p>";

// 6. .env
echo "<h2>6. Archivo .env</h2>";
$envPath = $laravelPath . '/.env';
if (file_exists($envPath)) {
    echo "<p class='ok'>✅ Existe</p>";
    $envContent = file_get_contents($envPath);
    preg_match('/APP_KEY=(.*)/',      $envContent, $key);
    preg_match('/APP_DEBUG=(.*)/',    $envContent, $debug);
    preg_match('/DB_DATABASE=(.*)/',  $envContent, $db);
    preg_match('/DB_USERNAME=(.*)/',  $envContent, $dbuser);
    echo "<p>APP_KEY: "     . (isset($key[1])    && strlen(trim($key[1])) > 10 ? "<span class='ok'>✅ Configurada</span>" : "<span class='error'>❌ VACÍA — ejecutá php artisan key:generate</span>") . "</p>";
    echo "<p>APP_DEBUG: "   . (isset($debug[1])  ? trim($debug[1]) : 'no definido') . "</p>";
    echo "<p>DB_DATABASE: " . (isset($db[1])     && trim($db[1]) ? "<span class='ok'>✅ " . trim($db[1]) . "</span>" : "<span class='error'>❌ Vacío</span>") . "</p>";
    echo "<p>DB_USERNAME: " . (isset($dbuser[1]) && trim($dbuser[1]) ? "<span class='ok'>✅ Configurado</span>" : "<span class='error'>❌ Vacío</span>") . "</p>";
} else {
    echo "<p class='error'>❌ NO existe — Creá el archivo .env copiando .env.example</p>";
}

// 7. Intentar cargar Laravel
echo "<h2>7. Carga de Laravel 13</h2>";
try {
    require $laravelPath . '/vendor/autoload.php';
    echo "<p class='ok'>✅ Autoloader cargado</p>";

    $app = require_once $laravelPath . '/bootstrap/app.php';
    echo "<p class='ok'>✅ Aplicación iniciada</p>";
    echo "<p class='ok' style='font-size:18px;'>🎉 ¡Laravel carga correctamente!</p>";
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<pre class='error'>" . $e->getTraceAsString() . "</pre>";
}

// 8. Código sugerido para index.php
echo "<h2>8. Código para usar en public/index.php</h2>";
echo "<pre>";
echo htmlspecialchars('<?php
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define(\'LARAVEL_START\', microtime(true));

$laravelPath = \'' . $laravelPath . '\';

if (file_exists($maintenance = $laravelPath . \'/storage/framework/maintenance.php\')) {
    require $maintenance;
}

require $laravelPath . \'/vendor/autoload.php\';

/** @var Application $app */
$app = require_once $laravelPath . \'/bootstrap/app.php\';

$app->handleRequest(Request::capture());');
echo "</pre>";

echo "<p class='warn'>⚠️ BORRA este archivo (debug.php) cuando termines</p>";
echo "</body></html>";
