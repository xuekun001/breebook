<?php

// Vite编译出的build目录
return [
    'build'     => [
        'driver'     => 'local',
        'root'       => public_path('build'),
        'url'        => env('APP_URL') . '/build',
        'visibility' => 'public',
        'throw'      => false,
    ]
];
