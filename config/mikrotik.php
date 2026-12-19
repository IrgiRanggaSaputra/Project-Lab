<?php

return [
    'host' => env('MIKROTIK_HOST', '192.168.88.1'),
    'user' => env('MIKROTIK_USER', 'user_laravel'),
    'pass' => env('MIKROTIK_PASS', 'password_mikrotik'),
    'port' => (int) env('MIKROTIK_PORT', 8728),
    'interface' => env('MIKROTIK_INTERFACE', 'ether1'),
    'timeout' => (int) env('MIKROTIK_TIMEOUT', 3),
];
