<?php

return [
    'accounts'    => [
        #批量处理cf账号的数据格式
        [
            'domain'  => 'xxx.com',
            'key'     => 'd173fdd3ba8e3cf83bcc3a3e16bea7f8e596a',
            'account' => '0a66b8e68b6f5f97d235247e57a8d55a',
            'email'   => 'xxx@skiff.com',
        ],
    ],

    //CF免费edge cacheTTL 最高支持缓存1个月
    'cache_paths' => [
        'book/'    => [
            'days' => 30,
        ],
        'cartoon/' => [
            'days' => 30,
        ],
        'article/' => [
            'days' => 30,
        ],
        'video/'   => [
            'days' => 30,
        ],
        'post/'    => [
            'days' => 30,
        ],
        'movie/'   => [
            'days' => 30,
        ],
        'user/'    => [
            'days' => 3,
        ],
    ],
];
