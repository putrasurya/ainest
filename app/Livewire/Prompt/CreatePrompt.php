<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptEditorForm;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CreatePrompt extends Component
{
    public PromptEditorForm $prompt;

    public function add_input()
    {
        $this->prompt->add_input();
    }

    public function remove_input($index)
    {
        $this->prompt->remove_input($index);
    }

    public function save()
    {
        $this->prompt->validate();
        $this->prompt->store();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.prompt.create-prompt');
    }
}
