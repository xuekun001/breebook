<?php

// 目前breeze安装支持的2种云磁盘(支持app层config/filesystems覆盖)
return [
    //逐步淘汰国内的存储
    'cos' => [
        'driver'          => 'cosv5',
        'region'          => env('COS_REGION', 'ap-guangzhou'),
        'bucket'          => env('COS_BUCKET'),
        'credentials'     => [
            'appId'     => env('COS_APP_ID'),
            'secretId'  => env('COS_SECRET_ID'),
            'secretKey' => env('COS_SECRET_KEY'),
        ],
        'timeout'         => 60,
        'connect_timeout' => 60,
        'cdn'             => "https://" . env('COS_DOMAIN'),
        'scheme'          => 'https',
        'read_from_cdn'   => true, //默认从cdn读取，预热
        'cdn_key' => null,
        'encrypt'         => false,
        'disable_asserts' => true,
    ],
    //转移到海外的b2存储
    'b2'  => [
        'driver'     => 's3',
        'key'        => env('B2_ACCESS_KEY_ID', '0042f7d40c433420000000001'),
        'secret'     => env('B2_SECRET_ACCESS_KEY'),
        'region'     => env('B2_DEFAULT_REGION', 'us-west-004'),
        'bucket'     => env('B2_BUCKET', 'movieimage'),
        'url'        => env('B2_URL', 'https://b2.ainicheng.com/file/movieimage'),
        'endpoint'   => env('B2_ENDPOINT', 'https://s3.us-west-004.backblazeb2.com'),
        'visibility' => 'public',
    ],
];
