<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$laravelPath = dirname(__DIR__);

require $laravelPath . '/vendor/autoload.php';
$app = require_once $laravelPath . '/bootstrap/app.php';

// Resolver la aplicación
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$logFile = storage_path('logs/laravel.log');

echo "<html><head><title>Laravel Production Logs</title>";
echo "<style>body{font-family:monospace;background:#111827;color:#eee;padding:20px;} pre{background:#000;padding:10px;overflow:auto;border-radius:6px;white-space:pre-wrap;color:#34d399;} h1{color:#fff;}</style>";
echo "</head><body>";
echo "<h1>📋 Últimas líneas de storage/logs/laravel.log</h1>";

if (!file_exists($logFile)) {
    echo "<p style='color:red;'>El archivo de log no existe en: $logFile</p>";
} else {
    $lines = file($logFile);
    $lastLines = array_slice($lines, -150);
    echo "<pre>";
    foreach ($lastLines as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
}

echo "</body></html>";
