<?php

namespace App\Livewire\Prompt;

use App\Models\User;
use App\Models\Prompt;
use Livewire\Component;

class PromptDiscussion extends Component
{
    public Prompt $prompt;
    public User $author;

    public function render()
    {
        return view('livewire.prompt.prompt-discussion');
    }
}
