<?php

return [
    'default' => env('PAYMENT_DEFAULT', 'stripe'),

    'gateways' => [
        'stripe' => [
            'public_key' => env('STRIPE_PUBLIC_KEY', ''),
            'secret_key' => env('STRIPE_SECRET_KEY', ''),
        ],
        'razorpay' => [
            'key_id'     => env('RAZORPAY_KEY_ID', ''),
            'key_secret' => env('RAZORPAY_KEY_SECRET', ''),
        ],
        'paypal' => [
            'client_id' => env('PAYPAL_CLIENT_ID', ''),
            'secret'    => env('PAYPAL_SECRET', ''),
        ],
    ],
];
