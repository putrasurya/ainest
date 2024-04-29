<?php

namespace App\Livewire\Prompt;

use App\Attributes\ExtPromptForm;
use App\Enums\AiTypeEnum;
use App\Enums\ExtPromptFormLocation;
use App\Enums\WebConfigEnum;
use App\Helpers\ExtensionReflection;
use App\Helpers\WebConfig;
use App\Livewire\Forms\PromptEditorForm;
use Livewire\Attributes\Computed;
use Livewire\Component;

class FormPrompt extends Component
{
    public PromptEditorForm $form;
    public string $title;
    public AiTypeEnum $ai_type = AiTypeEnum::Text;
    public int $appx_prompt_token_size = 0;

    public array $extension_classes = [];
    public array $extension_models = [];
    public array $extension_forms = [
        ExtPromptFormLocation::AfterGeneralSection->value => [],
        ExtPromptFormLocation::BeforeGeneralSection->value => [],
        ExtPromptFormLocation::AfterTagsSection->value => [],
        ExtPromptFormLocation::BeforeTagsSection->value => [],
    ];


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

    public function validate_form()
    {
        [$validation, $messages, $attributes] = $this->form->validation_rules();

        foreach ($this->extension_classes as [$extension_class, ]) {
            $class = new $extension_class;
            [$ext_validation, $ext_messages, $ext_attributes] = $class->rules();
            $validation = array_merge($validation, $ext_validation);
            $messages = array_merge($messages, $ext_messages);
            $attributes = array_merge($attributes, $ext_attributes);
        }

        $validated = $this->validate(
            rules: $validation,
            messages: $messages,
            attributes: $attributes
        );

        return $validated;
    }

    public function populate_extension_forms()
    {
        $active_extensions = ExtensionReflection::GetActiveExtensionsClasses();

        foreach ($active_extensions as $extension) {
            foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPromptForm::class) as $extform) {
                $attribute = $extform['attribute'];
                $extformclass = new $extform['class'];

                $this->extension_classes[] = [$extform['class'], $attribute->id];

                foreach ($extformclass->fields() as $model => $default_value) {
                    if (!isset($this->extension_models[$attribute->id])) {
                        $this->extension_models[$attribute->id] = [];
                    }
                    $this->extension_models[$attribute->id][$model] = $default_value;
                }

                $_extension_form_blade_path = str_replace('Extensions.', '', str_replace('\\', '.', $extform['class']));

                $this->extension_forms[$attribute->location->value][] = [
                    $attribute->title,
                    $attribute->description,
                    "blade_extension::{$_extension_form_blade_path}"
                ];
            }
        }
    }

    public function extension_load_forms_values(int $prompt_id)
    {
        foreach ($this->extension_classes as [$class, $model_id]) {
            $extclass = new $class;
            $this->extension_models[$model_id] = array_merge($this->extension_models[$model_id], $extclass->load($prompt_id));
        }
    }

    public function extension_forms_save(int $prompt_id, array $extension_models)
    {
        foreach ($this->extension_classes as [$class, $model_id]) {
            $extclass = new $class;
            $extclass->save($prompt_id, $extension_models[$model_id]);
        }
    }
}