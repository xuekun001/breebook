<?php

return [
    'name'     => env('APP_NAME_CN', '清风CMS'),
    'manifest' => [
        'name'             => env('APP_NAME_CN', '清风CMS'),
        'short_name'       => env('APP_NAME_CN', '清风CMS'),
        'start_url'        => '/',
        'background_color' => '#ffffff',
        'theme_color'      => '#000000',
        'display'          => 'standalone',
        'orientation'      => 'any',
        'status_bar'       => 'black',
        'icons'            => [
            '192x192' => [
                'path'    => '/images/icons/icon-192x192.png',
                'purpose' => 'any maskable',
            ],
            '512x512' => [
                'path'    => '/images/icons/icon-512x512.png',
                'purpose' => 'any maskable',
            ],
        ],
        'splash'           => [
            '828x1792'  => '/images/icons/splash-828x1792.png',
            '1242x2688' => '/images/icons/splash-1242x2688.png',
        ],
        'shortcuts'        => [
            [
                'name'        => '搜索内容',
                'description' => '搜索站内博客，视频',
                'url'         => '/search',
                'icons'       => [
                    "src"     => "/images/icons/icon-192x192.png",
                    "purpose" => "any maskable",
                ],
            ],
            [
                'name'        => '发布博客',
                'description' => '发布内容和大家一起交流',
                'url'         => '/article/create',
            ],
        ],
        'custom'           => [],
    ],
];
