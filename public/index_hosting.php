<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Si el proyecto está en la raíz del dominio (public/ dentro del proyecto)
$laravelPath = __DIR__ . '/..';

// Si el proyecto está en una subcarpeta, cambiá por:
// $laravelPath = __DIR__ . '/../whatsapp-admin';

// Verificar mantenimiento
if (file_exists($maintenance = $laravelPath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Cargar autoloader
require $laravelPath . '/vendor/autoload.php';

// Cargar aplicación (Laravel 13)
/** @var Application $app */
$app = require_once $laravelPath . '/bootstrap/app.php';

// Manejar request
$app->handleRequest(Request::capture());
