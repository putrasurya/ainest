<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Attributes\Layout;

class FormUpdate extends FormPrompt
{

    public Prompt $prompt;
    public int $id;

    public bool $is_saved = false;
    public bool $is_update = true;
    public bool $is_deleted = false;

    public function mount($id): void
    {
        $this->populate_extension_forms();
        $this->extension_load_forms_values($id);
        $this->title = __('Update AI');
        $this->setPrompt($id);
    }

    public function setPrompt($id): void
    {
        $this->prompt = Prompt::findOrFail($id);
        $this->form->setPrompt($this->prompt);
        $this->ai_type = $this->prompt->ai_type;
        $this->validate_prompt_token_size();
    }

    public function save(): void
    {
        $this->authorize('update', $this->prompt);
        $validated = $this->validate_form();
        $this->extension_forms_save($this->id, $this->extension_models);
        $this->form->update($validated);
        $this->is_saved = true;
    }

    public function deactivate(): void
    {
        $this->authorize('delete', $this->prompt);
        $this->prompt->delete();
        $this->is_deleted = true;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.prompt.form');
    }
}
