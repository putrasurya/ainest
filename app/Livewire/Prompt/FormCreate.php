<?php

namespace App\Livewire\Prompt;

use App\Enums\AiTypeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Livewire\Forms\PromptEditorForm;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\Attributes\Computed;

class FormCreate extends Component
{
    public PromptEditorForm $form;
    public string $title = 'Create AI';
    public AiTypeEnum $ai_type = AiTypeEnum::Text;
    public int $appx_prompt_token_size = 0;

    public function set_ai_type(string $ai_type)
    {
        $this->ai_type = AiTypeEnum::from($ai_type);
        $this->form->reset_fields();
    }

    public function add_input(): void
    {
        $this->form->add_input();
    }

    public function remove_input($index): void
    {
        $this->form->remove_input($index);
    }

    public function add_training(): void
    {
        $this->form->add_training();
    }

    public function remove_training($index): void
    {
        $this->form->remove_training($index);
    }

    public function validate_prompt_token_size(): void
    {
        $this->appx_prompt_token_size = $this->form->get_prompt_token_size();
    }

    #[Computed()]
    public function is_using_gpt_vision(): bool
    {
        return str_contains(strtolower(WebConfig::String(WebConfigEnum::OpenAiModelText)), 'vision')
            && $this->ai_type === AiTypeEnum::Text;
    }

    public function save(): void
    {
        if (!Auth::user()->is_admin() && WebConfig::Boolean(WebConfigEnum::OnlyAdminCanCreateAi)) {
            $this->addError('restriction', __('Your action has been cancelled as only an Admin is permitted to create an AI.'));
            return;
        }

        $this->form->ai_type = $this->ai_type;
        $prompt = $this->form->store();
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
