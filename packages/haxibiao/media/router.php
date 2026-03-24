<?php

use Illuminate\Support\Facades\Route;

// api routes.
Route::group(
    [
        'prefix'     => 'api',
        'middleware' => ['api'],
        'namespace'  => 'Haxibiao\Media\Http\Api',
    ],
    __DIR__ . '/routes/api.php'
);

// web routes.
Route::group(
    [
        'middleware' => ['web'],
        'namespace'  => 'Haxibiao\Media\Http\Controllers',
    ],
    __DIR__ . '/routes/web.php'
);

// page routes(去掉laravel默认cookie，适配cloudflare默认cdn源服务器控制缓存)
Route::group(
    [
        'middleware' => ['page'],
        'namespace'  => 'Haxibiao\Media\Http\Controllers',
    ],
    __DIR__ . '/routes/page.php'
);
