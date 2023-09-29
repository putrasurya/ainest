<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class PromptHistory extends Component
{
    public Prompt $prompt;

    public function render()
    {
        return view('livewire.prompt.prompt-history');
    }
}
