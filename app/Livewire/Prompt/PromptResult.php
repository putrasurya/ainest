<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class PromptResult extends Component
{
    // component param
    public Prompt $prompt;
    public \App\Models\PromptResult $result;
    public string $result_id;

    // internal usage
    public string $result_content;

    public function mount(): void
    {
        // get history
        $this->result = \App\Models\PromptResult::find($this->result_id);
        $this->result_content = $this->result->result_br;
    }

    public function render()
    {
        return view('livewire.prompt.prompt-result');
    }
}
