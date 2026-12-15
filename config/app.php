<?php

return [
    'const' => [
        'CMS_MODE' => false,
    ],
    'cache' => [
        'kind'    => $_ENV['CACHE_KIND'] ?? 'MEMCACHED',
        'host'    => $_ENV['CACHE_HOST'] ?? '127.0.0.1',
        'port'    => (int) ($_ENV['CACHE_PORT'] ?? 11211),
        'expired' => (int) ($_ENV['CACHE_EXPIRED'] ?? 100), //default lifetime in seconds for CacheRequest::Set()
        'active'  => filter_var($_ENV['CACHE_ACTIVE'] ?? false, FILTER_VALIDATE_BOOLEAN),
    ],
    'logs' => [
        'slack' => [
            'url'      => '',
            'secure'   => '',
            'username' => 'slack-pukoframework-log',
            'active'   => false,
        ],
        'hook' => [
            'url'      => '',
            'secure'   => '',
            'username' => 'hook-pukoframework-log',
            'active'   => false,
        ],
    ],
    'environment' => [
        'demo'        => [],
        'dev'         => [],
        'prod'        => [],
        'maintenance' => [],
    ],
];
