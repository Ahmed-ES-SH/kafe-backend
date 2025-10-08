<?php

return [
    'mode' => env('SPACEREMIT_MODE', 'test'),

    'public_key' => [
        'test' => env('SPACEREMIT_TEST_PUBLIC_KEY'),
        'live' => env('SPACEREMIT_LIVE_PUBLIC_KEY'),
    ],

    'secret_key' => [
        'test' => env('SPACEREMIT_TEST_SECRET_KEY'),
        'live' => env('SPACEREMIT_LIVE_SECRET_KEY'),
    ],

    'base_url' => [
        'test' => 'https://sandbox.spaceremit.com/api/v2',
        'live' => 'https://spaceremit.com/api/v2',
    ],
];
