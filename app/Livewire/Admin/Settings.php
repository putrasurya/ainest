<?php

namespace App\Livewire\Admin;

use App\Attributes\ConfigRetrieval;
use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\Webconfigs;
use App\Models\Weblang;
use Illuminate\Database\Eloquent\Collection;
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

    public bool $landing_page_is_login_page;
    public string $landing_page_custom_path;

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

    public string $openai_api_token = "__empty_placeholder__";
    public string $openai_organization;
    public string $openai_timeout;

    public string $gpt_text_model;
    public string $gpt_chat_model;
    public string $gpt_image_model;
    public string $token_image_256x256;
    public string $token_image_512x512;
    public string $token_image_1024x1024;

    public string $new_user_initial_token;
    public bool $only_admin_can_create_ai;
    public string $api_access;
    public bool $allow_ai_deletion;

    public bool $login_with_facebook;
    public bool $login_with_google;
    public bool $login_with_linkedin;
    public bool $login_with_twitter;

    public array $langs = [];
    public string $app_lang = 'en';
    public bool $app_lang_user_has_preference = false;
    public string $new_lang_code = '';
    public bool $is_generating_translation = false;

    public array $saved_states = [
        'number_and_currency' => false,
        'payment_setting' => false,
        'landing_page' => false,
        'membership_setting' => false,
        'openai_setting' => false,
        'ai_model_and_token_setting' => false,
        'other_settings' => false,
        '3rd_party_login' => false,
        'save_language_setting' => false
    ];

    public Collection $weblangs;

    public function mount(): void
    {
        $this->main_color = WebConfig::String(WebConfigEnum::AppMainColor);
        $this->accent_color = WebConfig::String(WebConfigEnum::AppAccentColor);

        $this->url_desktop_logo_light = url(WebConfig::String(WebConfigEnum::AppDesktopLogoLight));
        $this->url_desktop_logo_dark = url(WebConfig::String(WebConfigEnum::AppDesktopLogoDark));
        $this->url_mobile_logo_light = url(WebConfig::String(WebConfigEnum::AppMobileLogoLight));
        $this->url_mobile_logo_dark = url(WebConfig::String(WebConfigEnum::AppMobileLogoDark));
        $this->url_authentication_background = url(WebConfig::String(WebConfigEnum::AppAuthBackgroundImage));

        $this->landing_page_is_login_page = WebConfig::Boolean(WebConfigEnum::AppLandingPageIsLoginPage);
        $this->landing_page_custom_path = WebConfig::String(WebConfigEnum::AppLandingPageCustomFilePath);

        $this->currency_code = WebConfig::String(WebConfigEnum::CurrencyCode);
        $this->currency_symbol = WebConfig::String(WebConfigEnum::CurrencySymbol);
        $this->thousands_separator = WebConfig::String(WebConfigEnum::NumberThousandSeparator);
        $this->decimal_separator = WebConfig::String(WebConfigEnum::NumberDecimalSeparator);

        $this->openai_organization = WebConfig::String(WebConfigEnum::OpenAiOrganization);
        $this->openai_timeout = WebConfig::String(WebConfigEnum::OpenAiTimeout);

        $this->gpt_text_model = WebConfig::String(WebConfigEnum::OpenAiModelText);
        $this->gpt_chat_model = WebConfig::String(WebConfigEnum::OpenAiModelChat);
        $this->gpt_image_model = WebConfig::String(WebConfigEnum::OpenAiModelImage);
        $this->token_image_256x256 = WebConfig::String(WebConfigEnum::OpenAiTokenImage256x256);
        $this->token_image_512x512 = WebConfig::String(WebConfigEnum::OpenAiTokenImage512x512);
        $this->token_image_1024x1024 = WebConfig::String(WebConfigEnum::OpenAiTokenImage1024x1024);

        $this->new_user_initial_token = WebConfig::String(WebConfigEnum::NewUserInitialToken);
        $this->only_admin_can_create_ai = WebConfig::Boolean(WebConfigEnum::OnlyAdminCanCreateAi);
        $this->api_access = WebConfig::String(WebConfigEnum::ApiAccess);
        $this->allow_ai_deletion = WebConfig::String(WebConfigEnum::AllowAiDeletion);

        $this->login_with_google = WebConfig::Boolean(WebConfigEnum::OAuthGoogle);
        $this->login_with_facebook = WebConfig::Boolean(WebConfigEnum::OAuthFacebook);
        $this->login_with_linkedin = WebConfig::Boolean(WebConfigEnum::OAuthLinkedIn);
        $this->login_with_twitter = WebConfig::Boolean(WebConfigEnum::OAuthTwitter);

        $this->app_lang = WebConfig::String(WebConfigEnum::LangMain);
        $this->app_lang_user_has_preference = WebConfig::String(WebConfigEnum::LangUserHasPreference);

        $this->langs = Helper::get_available_languages();
        $this->weblangs = Weblang::all()->sortBy('name');

        if ($this->weblangs->isEmpty()) {
            $this->sync_languages();
            $this->weblangs = Weblang::all()->sortBy('name');
        }
    }

    public function save_theme(): void
    {
        if (Helper::IsSettingsLocked()) return;
        WebConfig::UpdateConfig(WebConfigEnum::AppMainColor, $this->main_color);
        WebConfig::UpdateConfig(WebConfigEnum::AppAccentColor, $this->accent_color);
        $this->js('window.location.reload(false)');
    }

    public function save_logo_and_background(): void
    {
        if (Helper::IsSettingsLocked()) return;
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

    public function save_landing_page(): void
    {
        if (Helper::IsSettingsLocked()) return;
        WebConfig::UpdateConfig(WebConfigEnum::AppLandingPageIsLoginPage, $this->landing_page_is_login_page);
        WebConfig::UpdateConfig(WebConfigEnum::AppLandingPageCustomFilePath, $this->landing_page_custom_path);
        $this->saved_states['landing_page'] = true;
    }

    public function save_3rd_party_login(): void
    {
        if (Helper::IsSettingsLocked()) return;
        WebConfig::UpdateConfig(WebConfigEnum::OAuthTwitter, $this->login_with_twitter);
        WebConfig::UpdateConfig(WebConfigEnum::OAuthGoogle, $this->login_with_google);
        WebConfig::UpdateConfig(WebConfigEnum::OAuthLinkedIn, $this->login_with_linkedin);
        WebConfig::UpdateConfig(WebConfigEnum::OAuthFacebook, $this->login_with_facebook);
        $this->saved_states['3rd_party_login'] = true;
    }

    public function save_number_and_format(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'currency_code' => 'required',
            'currency_symbol' => 'required',
            'thousands_separator' => 'required',
            'decimal_separator' => 'required',
        ]);
        if (!$validate) return;

        WebConfig::UpdateConfig(WebConfigEnum::CurrencyCode, $this->currency_code);
        WebConfig::UpdateConfig(WebConfigEnum::CurrencySymbol, $this->currency_symbol);
        WebConfig::UpdateConfig(WebConfigEnum::NumberThousandSeparator, $this->thousands_separator);
        WebConfig::UpdateConfig(WebConfigEnum::NumberDecimalSeparator, $this->decimal_separator);
        $this->saved_states['number_and_currency'] = true;
    }

    public function save_payment_setting(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'payment_channel_sk' => 'required',
            'payment_channel_pk' => 'required',
        ], [
            'payment_channel_sk.required' => 'Secret Key is required',
            'payment_channel_pk.required' => 'Public Key is required',
        ]);
        if (!$validate) return;

        if ("__empty_placeholder__" !== $this->payment_channel_pk) WebConfig::UpdateConfig(WebConfigEnum::PaymentChannelPK, $this->payment_channel_pk);
        if ("__empty_placeholder__" !== $this->payment_channel_sk) WebConfig::UpdateConfig(WebConfigEnum::PaymentChannelSK, $this->payment_channel_sk);
        $this->saved_states['payment_setting'] = true;
    }

    public function save_openai_setting(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'openai_api_token' => 'required',
            'openai_timeout' => 'required|numeric'
        ]);
        if (!$validate) return;

        if ("__empty_placeholder__" !== $this->openai_api_token) WebConfig::UpdateConfig(WebConfigEnum::OpenAiApiToken, $this->openai_api_token);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiOrganization, $this->openai_organization);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiTimeout, $this->openai_timeout);
        $this->saved_states['openai_setting'] = true;
    }

    public function save_ai_model_and_token(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'gpt_text_model' => 'required',
            'gpt_chat_model' => 'required',
            'token_image_256x256' => 'required|numeric',
            'token_image_512x512' => 'required|numeric',
            'token_image_1024x1024' => 'required|numeric',
        ]);
        if (!$validate) return;

        WebConfig::UpdateConfig(WebConfigEnum::OpenAiModelText, $this->gpt_text_model);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiModelChat, $this->gpt_chat_model);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiModelImage, $this->gpt_image_model);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiTokenImage256x256, $this->token_image_256x256);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiTokenImage512x512, $this->token_image_512x512);
        WebConfig::UpdateConfig(WebConfigEnum::OpenAiTokenImage1024x1024, $this->token_image_1024x1024);
        $this->saved_states['ai_model_and_token_setting'] = true;
    }

    public function save_other_settings(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'new_user_initial_token' => 'required|numeric',
            'api_access' => 'required|numeric',
        ]);
        if (!$validate) return;

        WebConfig::UpdateConfig(WebConfigEnum::NewUserInitialToken, $this->new_user_initial_token);
        WebConfig::UpdateConfig(WebConfigEnum::OnlyAdminCanCreateAi, $this->only_admin_can_create_ai);
        WebConfig::UpdateConfig(WebConfigEnum::ApiAccess, $this->api_access);
        WebConfig::UpdateConfig(WebConfigEnum::AllowAiDeletion, $this->allow_ai_deletion);

        $this->saved_states['other_settings'] = true;
    }

    public function save_language_setting(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'app_lang' => 'required',
        ]);
        if (!$validate) return;

        WebConfig::UpdateConfig(WebConfigEnum::LangMain, $this->app_lang);
        WebConfig::UpdateConfig(WebConfigEnum::LangUserHasPreference, $this->app_lang_user_has_preference);

        $this->saved_states['save_language_setting'] = true;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.settings');
    }


    public function sync_languages(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $existing_languages = Helper::get_existing_languages();

        // delete all rows from Weblang
        foreach ($existing_languages as $name => $code) {
            if (!Weblang::where('code', $code)->exists()) {
                Weblang::create([
                    'code' => strtolower($code),
                    'name' => $name,
                    'rtl' => false
                ]);
            }
        }

        foreach (Weblang::all() as $lang) {
            if (!in_array($lang->code, $existing_languages)) {
                $lang->delete();
            }
        }

        $this->weblangs = Weblang::all()->sortBy('name');
    }

    public function lang_rtl_change(bool $value, string $code) 
    {
        if (Helper::IsSettingsLocked()) return;
        Weblang::where('code', $code)->update(['rtl' => $value]);
    }

    public function add_lang(): void
    {
        if (Helper::IsSettingsLocked()) return;
        if (empty($this->new_lang_code)) return;

        $code = strtolower($this->new_lang_code);

        // check if code language is valid as ISO 639-1
        if (!Helper::IsValidLanguageCode_ISO639_1($code)) {
            $this->addError('new_lang_code', __('Invalid language code'));
            return;
        }

        try {
            $this->is_generating_translation = true;
            $this->js('$wire.add_lang_step1("'.$code.'")');
        } catch (\Exception $e) {
            $this->addError('new_lang_code', $e->getMessage());
            $this->is_generating_translation = false;
        }
    }

    function add_lang_step1(string $code): void
    {
        if (Helper::IsSettingsLocked()) return;
        $this->stream(
            to: 'translating_progress_stream',
            content: __('Translating to '). \Locale::getDisplayName($code) .__(' language...'),
            replace: true
        );

        // run command app:generate-translations
        try {
            Artisan::call('app:generate-translation', [
                '--auto_confirm' => 'yes',
                '--gpt_model' => WebConfig::String(WebConfigEnum::OpenAiModelText),
                '--lang_code' => $code,
                '--openai_key' => WebConfig::String(WebConfigEnum::OpenAiApiToken),
            ]);
        } catch (\Exception $e) {
            $this->addError('new_lang_code', $e->getMessage());
            $this->is_generating_translation = false;
            return;
        }

        $this->stream(
            to: 'translating_progress_stream',
            content: __('Syncronizing languages to database...'),
            replace: true
        );

        // sync languages
        $this->sync_languages();

        $this->stream(
            to: 'translating_progress_stream',
            content: __('Refreshing the list...'),
            replace: true
        );

        $this->js('$wire.add_lang_step2()');
    }

    public function add_lang_step2(): void
    {
        if (Helper::IsSettingsLocked()) return;
        $this->is_generating_translation = false;
        $this->new_lang_code = '';
        $this->stream(
            to: 'translating_progress_stream',
            content: __('Idle'),
            replace: true
        );
    }

    public function artisan_migrate(): void
    {
        if (Helper::IsSettingsLocked()) return;
        Artisan::call('migrate');
    }

    public function artisan_cache_clear(): void
    {
        if (Helper::IsSettingsLocked()) return;
        Artisan::call('cache:clear');
    }

    public function artisan_config_clear(): void
    {
        if (Helper::IsSettingsLocked()) return;
        Artisan::call('config:cache');
    }

    public function artisan_route_clear(): void
    {
        if (Helper::IsSettingsLocked()) return;
        Artisan::call('route:clear');
    }
}
