<?php

namespace App\Livewire\Prompt;

use App\Enums\AiTypeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class FormCreate extends FormPrompt
{
    public function mount()
    {
        $this->populate_extension_forms();
        $this->title = __('Create AI');
    }

    public function set_ai_type(string $ai_type)
    {
        $this->ai_type = AiTypeEnum::from($ai_type);
        $this->form->reset_fields();
    }

    public function save(): void
    {
        if (!Auth::user()->is_admin() && WebConfig::Boolean(WebConfigEnum::OnlyAdminCanCreateAi)) {
            $this->addError('restriction', __('Your action has been cancelled as only an Admin is permitted to create an AI.'));
            return;
        }

        $this->form->ai_type = $this->ai_type;

        $validated = $this->validate_form();

        $prompt = $this->form->store($validated);

        $this->extension_forms_save($prompt->id, $this->extension_models);

        session()->flash('flash.bannerStyle', 'success');
        session()->flash('flash.banner', __('AI has been created and published successfully'));
        $this->redirect(route('prompt.update', ['id' => $prompt->id]), navigate: true);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.prompt.form');
    }
}
