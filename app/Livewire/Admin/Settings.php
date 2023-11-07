<?php

namespace App\Livewire\Admin;

use App\Attributes\ConfigRetrieval;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\Webconfigs;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Settings extends Component
{
    public string $main_color;
    public string $accent_color;

    public function mount(): void
    {
        $this->main_color = WebConfig::String(WebConfigEnum::AppMainColor);
        $this->accent_color = WebConfig::String(WebConfigEnum::AppAccentColor);
    }

    public function save_theme(): void
    {
        WebConfig::UpdateConfig(WebConfigEnum::AppMainColor, $this->main_color);
        WebConfig::UpdateConfig(WebConfigEnum::AppAccentColor, $this->accent_color);
        $this->js('window.location.reload(false)');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.settings');
    }
}
