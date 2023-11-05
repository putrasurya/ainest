<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptEditorForm;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

class FormCreate extends Component
{
    public PromptEditorForm $form;
    public string $title = 'Create AI';

    public function add_input(): void
    {
        $this->form->add_input();
    }

    public function remove_input($index): void
    {
        $this->form->remove_input($index);
    }

    public function save(): void
    {
        $prompt = $this->form->store();
        session()->flash('flash.bannerStyle', 'success');
        session()->flash('flash.banner', 'AI has been created and published successfully');
        $this->redirect(route('prompt.update', ['id' => $prompt->id]), navigate: true);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.prompt.form');
    }
}
