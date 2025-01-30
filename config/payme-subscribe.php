<?php

return [
    'proxy_url' => env('PAYME_PROXY_URL', ''),
    'proxy_proto' => env('PAYME_PROXY_PROTO', ''),
    'proxy_host' => env('PAYME_PROXY_HOST', ''),
    'proxy_port' => env('PAYME_PROXY_PORT', ''),
    'base_url' => env('PAYME_BASE_URL', 'https://checkout.paycom.uz'),
    'merchant_id' => env('PAYME_MERCHANT_ID', ''),
    'key' => env('PAYME_KEY', ''),
    'request_from' => env('PAYME_REQUEST_FROM', 'Megago'),
    'enable_logs' => env('PAYME_LOGS_ENABLED', false),
];
