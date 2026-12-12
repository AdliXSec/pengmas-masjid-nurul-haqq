<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Deteksi otomatis lokasi inti Laravel: lokal (../) atau shared hosting Hostinger (../nurulhaqq).
$basePath = is_file(__DIR__.'/../vendor/autoload.php')
    ? __DIR__.'/..'
    : __DIR__.'/../nurulhaqq';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $basePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $basePath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $basePath.'/bootstrap/app.php';

// Folder publik = folder tempat file ini berada. Di shared hosting isi folder public dipindah ke
// public_html, jadi storage link, build Vite, dan public_path() harus mengikuti folder ini.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
