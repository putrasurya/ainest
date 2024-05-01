<?php

return [
    'demo_mode' => env('AINEST_DEMO_MODE', false),
    'settings_locked' => env('AINEST_SETTINGS_LOCKED', false),

    'payment_channel' => [
        'name' => env('AINEST_PAYMENT_CHANNEL_NAME', 'stripe'),
        'instance' => env('AINEST_PAYMENT_CHANNEL_INSTANCE', 'App\Actions\Payments\Stripe'),
        'public_key' => env('AINEST_PAYMENT_CHANNEL_PUBLIC_KEY', ''),
        'secret_key' => env('AINEST_PAYMENT_CHANNEL_SECRET_KEY', '')
    ],

    'number_and_currency' => [
        'currency_code' => env('AINEST_CURRENCY_CODE', 'USD'),
        'currency_symbol' => env('AINEST_CURRENCY_SYMBOL', '$'),
        'decimal_separator' => env('AINEST_NUMBER_DECIMAL_SEPARATOR', '.'),
        'thousands_separator' => env('AINEST_NUMBER_THOUSAND_SEPARATOR', ',')
    ],

    'app' => [
        'prefix' => env('AINEST_APP_PREFIX', ''),
        'main_color' => env('AINEST_APP_MAIN_COLOR', 'slate'),
        'accent_color' => env('AINEST_APP_ACCENT_COLOR', 'cyan'),
        'desktop_logo_light' => env('AINEST_APP_DESKTOP_LOGO_LIGHT', '/images/desktop_light.svg'),
        'desktop_logo_dark' => env('AINEST_APP_DESKTOP_LOGO_DARK', '/images/desktop_dark.svg'),
        'mobile_logo_light' => env('AINEST_APP_MOBILE_LOGO_LIGHT', '/images/mobile_light.svg'),
        'mobile_logo_dark' => env('AINEST_APP_MOBILE_LOGO_DARK', '/images/mobile_dark.svg'),
        'auth_background_image' => env('AINEST_APP_AUTH_BACKGROUND_IMAGE', '/images/auth_background.jpg'),
        'landing_page' => [
            'use_login_page' => env('AINEST_APP_LANDING_PAGE_USE_LOGIN', true),
            'custom_landing_page_path' => env('AINEST_APP_LANDING_PAGE_CUSTOM_PATH', 'frontpage.welcome')
        ]
    ],

    'openai' => [
        'api_token' => env('AINEST_OPENAI_API_TOKEN', ''),
        'organization' => env('AINEST_OPENAI_ORGANIZATION', ''),
        'timeout' => env('AINEST_OPENAI_TIMEOUT', 60),
        'text_model' => env('AINEST_OPENAI_TEXT_MODEL', 'gpt-4'),
        'chat_model' => env('AINEST_OPENAI_CHAT_MODEL', 'gpt-3.5-turbo'),
        'image_model' => env('AINEST_OPENAI_IMAGE_MODEL', 'dall-e-2'),
        'image_token_256x256' => env('AINEST_OPENAI_IMAGE_TOKEN_256', 7000),
        'image_token_512x512' => env('AINEST_OPENAI_IMAGE_TOKEN_512', 12000),
        'image_token_1024x1024' => env('AINEST_OPENAI_IMAGE_TOKEN_1024', 17000)
    ],

    'other' => [
        'new_user_initial_token' => env('AINEST_OTHER_NEW_USER_INITIAL_TOKEN', 10000),
        'only_admin_can_create_ai' => env('AINEST_OTHER_ONLY_ADMIN_CAN_CREATE_AI', false),
        'api_access' => env('AINEST_OTHER_API_ACCESS', 0),
        'allow_ai_deletion' => env('AINEST_OTHER_ALLOW_AI_DELETION', true)
    ],

    'oauth' => [
        'facebook' => false,
        'google' => false,
        'linkedin' => false,
        'twitter' => false
    ],

    'lang' => [
        'main' => env('AINEST_LANG_MAIN', 'en'),
        'user_has_preference' => env('AINEST_LANG_USER_HAS_PREFERENCE', false)
    ]
];
