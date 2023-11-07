<?php

namespace App\Livewire\Admin;

use App\Attributes\ConfigRetrieval;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\Webconfigs;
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

    public function mount(): void
    {
        $this->main_color = WebConfig::String(WebConfigEnum::AppMainColor);
        $this->accent_color = WebConfig::String(WebConfigEnum::AppAccentColor);

        $this->url_desktop_logo_light = url(WebConfig::String(WebConfigEnum::AppDesktopLogoLight));
        $this->url_desktop_logo_dark = url(WebConfig::String(WebConfigEnum::AppDesktopLogoDark));
        $this->url_mobile_logo_light = url(WebConfig::String(WebConfigEnum::AppMobileLogoLight));
        $this->url_mobile_logo_dark = url(WebConfig::String(WebConfigEnum::AppMobileLogoDark));
        $this->url_authentication_background = url(WebConfig::String(WebConfigEnum::AppAuthBackgroundImage));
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

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.settings');
    }
}
