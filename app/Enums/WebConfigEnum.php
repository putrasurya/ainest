<?php

namespace App\Enums;

use App\Attributes\ConfigRetrieval;

enum WebConfigEnum {
    #[ConfigRetrieval(path: 'promptforge.payment_channel.name')]
    case PaymentChannelName;
    #[ConfigRetrieval(path: 'promptforge.payment_channel.instance')]
    case PaymentChannelInstance;
    #[ConfigRetrieval(path: 'promptforge.payment_channel.public_key')]
    case PaymentChannelPK;
    #[ConfigRetrieval(path: 'promptforge.payment_channel.secret_key')]
    case PaymentChannelSK;

    #[ConfigRetrieval(path: 'promptforge.membership.quota_word_limit')]
    case MembershipQuotaWordLimitEnabled;
    #[ConfigRetrieval(path: 'promptforge.membership.quota_word_limit_visibility')]
    case MembershipQuotaWordLimitVisible;
    #[ConfigRetrieval(path: 'promptforge.membership.quota_token_limit')]
    case MembershipQuotaTokenLimitEnabled;
    #[ConfigRetrieval(path: 'promptforge.membership.quota_token_limit_visibility')]
    case MembershipQuotaTokenLimitVisible;

    #[ConfigRetrieval(path: 'promptforge.number_and_currency.currency_code')]
    case CurrencyCode;
    #[ConfigRetrieval(path: 'promptforge.number_and_currency.currency_symbol')]
    case CurrencySymbol;
    #[ConfigRetrieval(path: 'promptforge.number_and_currency.decimal_separator')]
    case NumberDecimalSeparator;
    #[ConfigRetrieval(path: 'promptforge.number_and_currency.thousands_separator')]
    case NumberThousandSeparator;

    #[ConfigRetrieval(path: 'promptforge.app.prefix')]
    case AppPrefix;
    #[ConfigRetrieval(path: 'promptforge.app.main_color')]
    case AppMainColor;
    #[ConfigRetrieval(path: 'promptforge.app.accent_color')]
    case AppAccentColor;
    #[ConfigRetrieval(path: 'promptforge.app.desktop_logo_light')]
    case AppDesktopLogoLight;
    #[ConfigRetrieval(path: 'promptforge.app.desktop_logo_dark')]
    case AppDesktopLogoDark;
    #[ConfigRetrieval(path: 'promptforge.app.mobile_logo_light')]
    case AppMobileLogoLight;
    #[ConfigRetrieval(path: 'promptforge.app.mobile_logo_dark')]
    case AppMobileLogoDark;
    #[ConfigRetrieval(path: 'promptforge.app.auth_background_image')]
    case AppAuthBackgroundImage;
    #[ConfigRetrieval(path: 'promptforge.app.landing_page.use_login_page')]
    case AppLandingPageIsLoginPage;
    #[ConfigRetrieval(path: 'promptforge.app.landing_page.custom_landing_page_path')]
    case AppLandingPageCustomFilePath;

    #[ConfigRetrieval(path: 'promptforge.openai.api_token')]
    case OpenAiApiToken;
    #[ConfigRetrieval(path: 'promptforge.openai.organization')]
    case OpenAiOrganization;
    #[ConfigRetrieval(path: 'promptforge.openai.timeout')]
    case OpenAiTimeout;
    #[ConfigRetrieval(path: 'promptforge.openai.text_model')]
    case OpenAiModelText;
    #[ConfigRetrieval(path: 'promptforge.openai.chat_model')]
    case OpenAiModelChat;
    #[ConfigRetrieval(path: 'promptforge.openai.image_model')]
    case OpenAiModelImage;
    #[ConfigRetrieval(path: 'promptforge.openai.image_token_256x256')]
    case OpenAiTokenImage256x256;
    #[ConfigRetrieval(path: 'promptforge.openai.image_token_512x512')]
    case OpenAiTokenImage512x512;
    #[ConfigRetrieval(path: 'promptforge.openai.image_token_1024x1024')]
    case OpenAiTokenImage1024x1024;
}
