<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PromptPage extends Component
{
    // component param
    public Prompt $prompt;

    // route param
    public string $id;

    // assign inside
    public bool $is_page_index = false;
    public bool $is_page_history = false;
    public bool $is_page_result = false;
    public bool $is_page_discussion = false;

    public function mount()
    {
        $this->determine_current_page();
        // find and set prompt and author
        $this->prompt = Prompt::findOrFail($this->id);
    }

    public function determine_current_page()
    {
        $this->is_page_index = 'prompt.page' === Route::currentRouteName();
        $this->is_page_history = 'prompt.page.history' === Route::currentRouteName();
        $this->is_page_result = 'prompt.page.result' === Route::currentRouteName();
        $this->is_page_discussion = 'prompt.page.discussion' === Route::currentRouteName();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.prompt.prompt-page');
    }
}
