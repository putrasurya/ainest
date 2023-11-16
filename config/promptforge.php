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
        'prefix' => '',
        'main_color' => 'slate',
        'accent_color' => 'cyan',
        'desktop_logo_light' => '/images/desktop_light.svg',
        'desktop_logo_dark' => '/images/desktop_dark.svg',
        'mobile_logo_light' => '/images/mobile_light.svg',
        'mobile_logo_dark' => '/images/mobile_dark.svg',
        'auth_background_image' => '/images/auth_background.jpg',
        'landing_page' => [
            'use_login_page' => true,
            'custom_landing_page_path' => 'frontpage.welcome'
        ]
    ],

    'openai' => [
        'api_token' => 'REMOVED_OPENAI_KEY',
        'organization' => '',
        'timeout' => 60,
        'text_model' => 'gpt-4',
        'chat_model' => 'gpt-3.5-turbo',
        'image_model' => 'dall-e',
        'image_token_256x256' => 7000,
        'image_token_512x512' => 12000,
        'image_token_1024x1024' => 17000
    ]
];
