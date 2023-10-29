<?php

return [
    'payment_repository' => App\Actions\Payments\Stripe::class,

    'stripe_pk' => env('STRIPE_PUBLIC_KEY', ''),
    'stripe_sk' => env('STRIPE_SECRET_KEY', ''),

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
