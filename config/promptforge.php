<?php

return [
    'payment_channel' => [
        'name' => 'stripe',
        'instance' => 'App\Actions\Payments\Stripe',
        'public_key' => env('STRIPE_PUBLIC_KEY', ''),
        'secret_key' => env('STRIPE_SECRET_KEY', '')
    ],

    'number_and_currency' => [
        'currency_code' => 'USD',
        'currency_symbol' => '$',
        'decimal_separator' => '.',
        'thousands_separator' => ','
    ],

    'membership' => [
        'quota_word_limit' => false,
        'quota_word_limit_visibility' => false,
        'quota_token_limit' => true,
        'quota_token_limit_visibility' => true
    ],

    'app' => [
        'main_color' => 'slate',
        'accent_color' => 'cyan',
        'desktop_logo_light' => '/storage/app/desktop_light.svg',
        'desktop_logo_dark' => '/storage/app/desktop_dark.svg',
        'mobile_logo_light' => '/storage/app/mobile_light.svg',
        'mobile_logo_dark' => '/storage/app/mobile_dark.svg',
    ]
];
