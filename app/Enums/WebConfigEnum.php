<?php

namespace App\Enums;

use App\Attributes\ConfigRetrieval;

enum WebConfigEnum {
    #[ConfigRetrieval(path: 'ainest.payment_channel.name')]
    case PaymentChannelName;
    #[ConfigRetrieval(path: 'ainest.payment_channel.instance')]
    case PaymentChannelInstance;
    #[ConfigRetrieval(path: 'ainest.payment_channel.public_key')]
    case PaymentChannelPK;
    #[ConfigRetrieval(path: 'ainest.payment_channel.secret_key')]
    case PaymentChannelSK;

    #[ConfigRetrieval(path: 'ainest.number_and_currency.currency_code')]
    case CurrencyCode;
    #[ConfigRetrieval(path: 'ainest.number_and_currency.currency_symbol')]
    case CurrencySymbol;
    #[ConfigRetrieval(path: 'ainest.number_and_currency.decimal_separator')]
    case NumberDecimalSeparator;
    #[ConfigRetrieval(path: 'ainest.number_and_currency.thousands_separator')]
    case NumberThousandSeparator;

    #[ConfigRetrieval(path: 'ainest.app.prefix')]
    case AppPrefix;
    #[ConfigRetrieval(path: 'ainest.app.main_color')]
    case AppMainColor;
    #[ConfigRetrieval(path: 'ainest.app.accent_color')]
    case AppAccentColor;
    #[ConfigRetrieval(path: 'ainest.app.desktop_logo_light')]
    case AppDesktopLogoLight;
    #[ConfigRetrieval(path: 'ainest.app.desktop_logo_dark')]
    case AppDesktopLogoDark;
    #[ConfigRetrieval(path: 'ainest.app.mobile_logo_light')]
    case AppMobileLogoLight;
    #[ConfigRetrieval(path: 'ainest.app.mobile_logo_dark')]
    case AppMobileLogoDark;
    #[ConfigRetrieval(path: 'ainest.app.auth_background_image')]
    case AppAuthBackgroundImage;
    #[ConfigRetrieval(path: 'ainest.app.landing_page.use_login_page')]
    case AppLandingPageIsLoginPage;
    #[ConfigRetrieval(path: 'ainest.app.landing_page.custom_landing_page_path')]
    case AppLandingPageCustomFilePath;

    #[ConfigRetrieval(path: 'ainest.openai.api_token')]
    case OpenAiApiToken;
    #[ConfigRetrieval(path: 'ainest.openai.organization')]
    case OpenAiOrganization;
    #[ConfigRetrieval(path: 'ainest.openai.timeout')]
    case OpenAiTimeout;
    #[ConfigRetrieval(path: 'ainest.openai.text_model')]
    case OpenAiModelText;
    #[ConfigRetrieval(path: 'ainest.openai.chat_model')]
    case OpenAiModelChat;
    #[ConfigRetrieval(path: 'ainest.openai.image_model')]
    case OpenAiModelImage;
    #[ConfigRetrieval(path: 'ainest.openai.image_token_256x256')]
    case OpenAiTokenImage256x256;
    #[ConfigRetrieval(path: 'ainest.openai.image_token_512x512')]
    case OpenAiTokenImage512x512;
    #[ConfigRetrieval(path: 'ainest.openai.image_token_1024x1024')]
    case OpenAiTokenImage1024x1024;

    #[ConfigRetrieval(path: 'ainest.other.new_user_initial_token')]
    case NewUserInitialToken;
    #[ConfigRetrieval(path: 'ainest.other.only_admin_can_create_ai')]
    case OnlyAdminCanCreateAi;
    #[ConfigRetrieval(path: 'ainest.other.api_access')]
    case ApiAccess; // 0: off, 1: on, 2: on only for admin user
    #[ConfigRetrieval(path: 'ainest.other.allow_ai_deletion')]
    case AllowAiDeletion;

    #[ConfigRetrieval(path: 'ainest.oauth.facebook')]
    case OAuthFacebook;
    #[ConfigRetrieval(path: 'ainest.oauth.google')]
    case OAuthGoogle;
    #[ConfigRetrieval(path: 'ainest.oauth.linkedin')]
    case OAuthLinkedIn;
    #[ConfigRetrieval(path: 'ainest.oauth.twitter')]
    case OAuthTwitter;

    #[ConfigRetrieval(path: 'ainest.lang.main')]
    case LangMain;
    #[ConfigRetrieval(path: 'ainest.lang.user_has_preference')]
    case LangUserHasPreference;
}
