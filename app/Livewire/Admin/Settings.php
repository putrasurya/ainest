<?php

namespace App\Livewire\Admin;

use App\Attributes\ConfigRetrieval;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\Webconfigs;
use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public string $main_color;
    public string $accent_color;

    public string $url_desktop_logo_light;
    public string $url_desktop_logo_dark;
    public string $url_mobile_logo_light;
    public string $url_mobile_logo_dark;
    public string $url_authentication_background;

    #[Rule('image')]
    public $file_desktop_logo_light;
    #[Rule('image')]
    public $file_desktop_logo_dark;
    #[Rule('image')]
    public $file_mobile_logo_light;
    #[Rule('image')]
    public $file_mobile_logo_dark;
    #[Rule('image')]
    public $file_authentication_background;

    public string $currency_code;
    public string $currency_symbol;
    public string $thousands_separator;
    public string $decimal_separator;

    public string $payment_channel_pk = "__empty_placeholder__";
    public string $payment_channel_sk = "__empty_placeholder__";

    public string $quota_words_active;
    public string $quota_words_visibility;
    public string $quota_tokens_active;
    public string $quota_tokens_visibility;

    public array $saved_states = [
        'number_and_currency' => false,
        'payment_setting' => false,
        'membership_setting' => false,
        'troubleshoot_link_storage' => false,
    ];

    public function mount(): void
    {
        $this->main_color = WebConfig::String(WebConfigEnum::AppMainColor);
        $this->accent_color = WebConfig::String(WebConfigEnum::AppAccentColor);

        $this->url_desktop_logo_light = url(WebConfig::String(WebConfigEnum::AppDesktopLogoLight));
        $this->url_desktop_logo_dark = url(WebConfig::String(WebConfigEnum::AppDesktopLogoDark));
        $this->url_mobile_logo_light = url(WebConfig::String(WebConfigEnum::AppMobileLogoLight));
        $this->url_mobile_logo_dark = url(WebConfig::String(WebConfigEnum::AppMobileLogoDark));
        $this->url_authentication_background = url(WebConfig::String(WebConfigEnum::AppAuthBackgroundImage));

        $this->currency_code = WebConfig::String(WebConfigEnum::CurrencyCode);
        $this->currency_symbol = WebConfig::String(WebConfigEnum::CurrencySymbol);
        $this->thousands_separator = WebConfig::String(WebConfigEnum::NumberThousandSeparator);
        $this->decimal_separator = WebConfig::String(WebConfigEnum::NumberDecimalSeparator);

        $this->quota_words_active = WebConfig::String(WebConfigEnum::MembershipQuotaWordLimitEnabled);
        $this->quota_words_visibility = WebConfig::String(WebConfigEnum::MembershipQuotaWordLimitVisible);
        $this->quota_tokens_active = WebConfig::String(WebConfigEnum::MembershipQuotaTokenLimitEnabled);
        $this->quota_tokens_visibility = WebConfig::String(WebConfigEnum::MembershipQuotaTokenLimitVisible);
    }

    public function save_theme(): void
    {
        WebConfig::UpdateConfig(WebConfigEnum::AppMainColor, $this->main_color);
        WebConfig::UpdateConfig(WebConfigEnum::AppAccentColor, $this->accent_color);
        $this->js('window.location.reload(false)');
    }

    public function save_logo_and_background(): void
    {
        if ($this->file_desktop_logo_light) {
            $filepath = $this->file_desktop_logo_light->storePublicly('public/images/upload');
            WebConfig::UpdateConfig(WebConfigEnum::AppDesktopLogoLight, str_replace('public', 'storage', $filepath));
        }
        if ($this->file_desktop_logo_dark) {
            $filepath = $this->file_desktop_logo_dark->storePublicly('public/images/upload');
            WebConfig::UpdateConfig(WebConfigEnum::AppDesktopLogoDark, str_replace('public', 'storage', $filepath));
        }
        if ($this->file_mobile_logo_light) {
            $filepath = $this->file_mobile_logo_light->storePublicly('public/images/upload');
            WebConfig::UpdateConfig(WebConfigEnum::AppMobileLogoLight, str_replace('public', 'storage', $filepath));
        }
        if ($this->file_mobile_logo_dark) {
            $filepath = $this->file_mobile_logo_dark->storePublicly('public/images/upload');
            WebConfig::UpdateConfig(WebConfigEnum::AppMobileLogoDark, str_replace('public', 'storage', $filepath));
        }
        if ($this->file_authentication_background) {
            $filepath = $this->file_authentication_background->storePublicly('public/images/upload');
            WebConfig::UpdateConfig(WebConfigEnum::AppAuthBackgroundImage, str_replace('public', 'storage', $filepath));
        }
        $this->js('window.location.reload(false)');
    }

    public function save_number_and_format(): void
    {
        WebConfig::UpdateConfig(WebConfigEnum::CurrencyCode, $this->currency_code);
        WebConfig::UpdateConfig(WebConfigEnum::CurrencySymbol, $this->currency_symbol);
        WebConfig::UpdateConfig(WebConfigEnum::NumberThousandSeparator, $this->thousands_separator);
        WebConfig::UpdateConfig(WebConfigEnum::NumberDecimalSeparator, $this->decimal_separator);
        $this->saved_states['number_and_currency'] = true;
    }

    public function save_payment_setting(): void
    {
        if ("__empty_placeholder__" !== $this->payment_channel_pk) WebConfig::UpdateConfig(WebConfigEnum::PaymentChannelPK, $this->payment_channel_pk);
        if ("__empty_placeholder__" !== $this->payment_channel_sk) WebConfig::UpdateConfig(WebConfigEnum::PaymentChannelSK, $this->payment_channel_sk);
        $this->saved_states['payment_setting'] = true;
    }

    public function save_membership_setting(): void
    {
        WebConfig::UpdateConfig(WebConfigEnum::MembershipQuotaWordLimitEnabled, $this->quota_words_active);
        WebConfig::UpdateConfig(WebConfigEnum::MembershipQuotaWordLimitVisible, $this->quota_words_visibility);
        WebConfig::UpdateConfig(WebConfigEnum::MembershipQuotaTokenLimitEnabled, $this->quota_tokens_active);
        WebConfig::UpdateConfig(WebConfigEnum::MembershipQuotaTokenLimitVisible, $this->quota_tokens_visibility);
        $this->saved_states['membership_setting'] = true;
    }

    public function troubleshoot_link_storage(): void
    {
        Artisan::call('storage:link');
        $this->saved_states['troubleshoot_link_storage'] = true;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.settings');
    }
}
