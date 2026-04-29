<?php

// Elimina el config cache antes de que la app arranque en modo test.
// Si el cache apunta a MySQL, RefreshDatabase borraría la base de datos real.
$configCache = dirname(__DIR__) . '/bootstrap/cache/config.php';
if (file_exists($configCache)) {
    unlink($configCache);
}

require dirname(__DIR__) . '/vendor/autoload.php';
