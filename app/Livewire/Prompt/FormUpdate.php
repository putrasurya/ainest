<?php

namespace App\Livewire\Prompt;

use App\Enums\AiTypeEnum;
use App\Livewire\Forms\PromptEditorForm;
use App\Models\Prompt;
use App\Models\Scopes\DoNotShowPrivateAiExceptForAdminOrCurrentUserOwnScope;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use App\Helpers\WebConfig;
use App\Enums\WebConfigEnum;
use Livewire\Attributes\Computed;

class FormUpdate extends Component
{
    public PromptEditorForm $form;
    public Prompt $prompt;
    public int $id;

    public string $title;
    public bool $is_saved = false;
    public bool $is_update = true;
    public AiTypeEnum $ai_type;
    public int $appx_prompt_token_size = 0;

    public function mount($id): void
    {
        $this->title = __('Update AI');
        $this->prompt = Prompt::find($id);
        $this->form->setPrompt($this->prompt);
        $this->ai_type = $this->prompt->ai_type;
        $this->validate_prompt_token_size();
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
        $this->authorize('update', $this->prompt);
        $this->form->update();
        $this->is_saved = true;
    }

    #[Layout('layouts.app')]
    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.prompt.form');
    }
}
