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

    #[ConfigRetrieval(path: 'promptforge.theme.main_color')]
    case ThemeMainColor;
    #[ConfigRetrieval(path: 'promptforge.theme.accent_color')]
    case ThemeAccentColor;
}
