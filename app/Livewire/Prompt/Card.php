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

    // assign inside
    public bool $detail = false;
    public string $class;

    public function render()
    {
        return view('livewire.prompt.card');
    }
}
