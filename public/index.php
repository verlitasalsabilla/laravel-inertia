<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Memuat halaman pemeliharaan jika aplikasi sedang dalam mode maintenance.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Memuat autoloader Composer untuk menemukan kelas aplikasi dan dependensi.
require __DIR__.'/../vendor/autoload.php';

// Menyiapkan aplikasi lalu meneruskan permintaan HTTP yang masuk.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
