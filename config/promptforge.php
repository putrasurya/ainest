<?php

return [
    'payment_repository' => App\Actions\Payments\Stripe::class,

    'stripe_pk' => env('STRIPE_PUBLIC_KEY', ''),
    'stripe_sk' => env('STRIPE_SECRET_KEY', ''),

    'number_format' => [
        'decimal_separator' => '.',
        'thousands_separator' => ','
    ]
];
