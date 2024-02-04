<?php

namespace App\Livewire\Layouts;

use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\UserState;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LanguagePreference extends Component
{
    public bool $user_has_preference;
    public string $current_lang;
    public array $langs;

    public function mount(): void
    {
        $this->user_has_preference = WebConfig::Boolean(WebConfigEnum::LangUserHasPreference);
        $this->current_lang = WebConfig::String(WebConfigEnum::LangMain);

        $this->get_user_preference();
        $this->get_languages();
    }

    public function change_lang()
    {
        $state = Auth::user()->state;
        $state->language = $this->current_lang;
        $state->save();

        $this->js('window.location.reload()');
    }

    public function render()
    {
        return view('livewire.layouts.language-preference');
    }

    private function get_user_preference(): void
    {
        $this->current_lang = Auth::user()->state->language;
    }

    private function get_languages(): void
    {
        $this->langs = Helper::get_available_languages();
    }
}
