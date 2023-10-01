<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models\PromptFavorite;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PromptPage extends Component
{
    // component param
    public Prompt $prompt;

    // route param
    public string $id;
    public string $result_id;

    // assign inside
    public bool $is_page_index = false;
    public bool $is_page_history = false;
    public bool $is_page_result = false;
    public bool $is_page_discussion = false;

    public function mount(): void
    {
        $this->determine_current_page();
        // find and set prompt and author
        $this->prompt = Prompt::findOrFail($this->id);
        $this->prompt->loadCount((new PromptFavorite)->getTable());
    }

    public function determine_current_page(): void
    {
        $this->is_page_index = 'prompt.page' === Route::currentRouteName();
        $this->is_page_history = 'prompt.page.history' === Route::currentRouteName();
        $this->is_page_result = 'prompt.page.result' === Route::currentRouteName();
        $this->is_page_discussion = 'prompt.page.discussion' === Route::currentRouteName();
    }

    #[Layout('layouts.app')]
    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.prompt.prompt-page');
    }
}
