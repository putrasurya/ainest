<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models\PromptFavorite;
use App\Models\User;
use Livewire\Component;

class Card extends Component
{
    // component param
    public Prompt $prompt;
    public bool $detail = false;
    public string $class;

    // assign inside
    public User $user;

    public function mount(): void
    {
        $this->user = $this->prompt->user()->firstOrFail();
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.prompt.card');
    }
}
