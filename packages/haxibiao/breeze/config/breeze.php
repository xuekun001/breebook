<?php

return [
    'enable'    => [
        //数据库升级
        'migration'         => true,
        //路由升级
        'routes'            => true,
        //邮件通知
        'mail_notification' => env('ENABLE_MAIL_NOTIFICATION', false),
        //登录功能
        'login'             => env('ENABLE_LOGIN_PAGE', true),
        //jsdelivr
        'jsdelivr'          => env('ENABLE_JSDELIVR', false),
        //默认开启Cors
        'cors'              => env('ENABLE_CORS', true),
    ],

    'cloudfare' => [
        'key'   => env('CLOUDFLARE_KEY'),
        'email' => env('CLOUDFLARE_EMAIL'),
    ],

    'force_ssl' => env('FORCE_SSL', false),
];
