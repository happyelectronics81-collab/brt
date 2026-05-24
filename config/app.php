<?php

return [
    'name'  => env('APP_NAME', 'ohhyess'),
    'env'   => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    'url'   => env('APP_URL', 'http://localhost:8000'),
    'key'   => env('APP_KEY', ''),

    'currency'    => env('CURRENCY', 'USD'),
    'tax_percent' => (float) env('TAX_PERCENT', 0),

    'mail' => [
        'from_address' => env('MAIL_FROM_ADDRESS', 'no-reply@ohhyess.test'),
        'from_name'    => env('MAIL_FROM_NAME', 'ohhyess'),
    ],
];
