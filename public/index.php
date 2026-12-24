<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Normalize base path casing on Windows/XAMPP when URL case differs from directory case
if (isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if ($scriptDir !== '/' && stripos($_SERVER['REQUEST_URI'], $scriptDir) === 0) {
        $actualPrefix = substr($_SERVER['REQUEST_URI'], 0, strlen($scriptDir));
        $_SERVER['SCRIPT_NAME'] = $actualPrefix . substr($_SERVER['SCRIPT_NAME'], strlen($scriptDir));
        if (isset($_SERVER['PHP_SELF'])) {
            $_SERVER['PHP_SELF'] = $actualPrefix . substr($_SERVER['PHP_SELF'], strlen($scriptDir));
        }
    }
}

$app->handleRequest(Request::capture());
