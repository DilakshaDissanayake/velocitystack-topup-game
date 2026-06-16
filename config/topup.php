<?php

return [
    'verification' => [
        'driver' => env('TOPUP_VERIFY_DRIVER', 'mock'),
        'ttl_minutes' => (int) env('TOPUP_VERIFY_TTL', 30),
        'providers' => [
            'digiflazz' => [
                'base_url' => env('DIGIFLAZZ_BASE_URL', 'https://api.digiflazz.com/v1'),
                'username' => env('DIGIFLAZZ_USERNAME'),
                'api_key' => env('DIGIFLAZZ_API_KEY'),
            ],
            'codashop' => [
                'base_url' => env('CODASHOP_BASE_URL'),
                'api_key' => env('CODASHOP_API_KEY'),
            ],
        ],
    ],

    'fulfillment' => [
        'driver' => env('TOPUP_FULFILL_DRIVER', 'mock'),
    ],

    'payhere' => [
        'merchant_id' => env('PAYHERE_MERCHANT_ID'),
        'merchant_secret' => env('PAYHERE_MERCHANT_SECRET'),
        'sandbox' => env('PAYHERE_SANDBOX', true),
        'checkout_url' => env('PAYHERE_SANDBOX', true)
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout',
    ],
];
