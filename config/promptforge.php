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

    'theme' => [
        'main_color' => 'slate',
        'accent_color' => 'cyan'
    ]
];
