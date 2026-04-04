<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Detect Laravel root: local dev (../), or cPanel (../whatsapp-admin/)
$laravelRoot = __DIR__ . '/..';
if (!file_exists($laravelRoot . '/vendor/autoload.php')) {
    $laravelRoot = __DIR__ . '/../whatsapp-admin';
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $laravelRoot . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $laravelRoot . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $laravelRoot . '/bootstrap/app.php';

$app->handleRequest(Request::capture());
