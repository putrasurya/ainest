<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class PromptUse extends Component
{
    // component param
    public Prompt $prompt;

    public function mock_result()
    {
        return redirect('/prompt/'.$this->prompt->id.'/history/1');
    }

    public function render()
    {
        return view('livewire.prompt.prompt-use');
    }
}
