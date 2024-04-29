<?php

namespace App\Livewire\Forms;

use App\Enums\AiTypeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\Prompt;
use App\Models\PromptMetrics;
use App\Models\PromptTags;
use App\Models\Tags;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Rule;
use App\Rules\NoReservedNames;
use Livewire\Form;

class PromptEditorForm extends Form
{
    public ?Prompt $model;

    public string $title = '';
    public string $description = '';
    public string $prompt = '';
    public string $ai_agent_name = 'AI';
    public array $input_name = [''];
    public array $input_label = [''];
    public array $input_type = [''];
    public array $input_options = [''];
    public array $chat_training_set_roles = ['system', 'user'];
    public array $chat_training_set_contents = ['You are a helpful assistant.', 'I will ask anything about healthy food.'];
    public string $prompt_tags = '';
    public AiTypeEnum $ai_type = AiTypeEnum::Text;
    public bool $is_private = false;
    public bool $can_use_image = false;

    public function add_input(): void
    {
        $this->input_name[] = '';
        $this->input_label[] = '';
        $this->input_type[] = '';
        $this->input_options[] = '';
    }

    public function remove_input($index): void
    {
        unset($this->input_name[$index]);
        unset($this->input_label[$index]);
        unset($this->input_type[$index]);
        unset($this->input_options[$index]);
        $this->input_name = array_values($this->input_name);
        $this->input_label = array_values($this->input_label);
        $this->input_type = array_values($this->input_type);
        $this->input_options = array_values($this->input_options);
    }

    public function add_training(): void
    {
        $this->chat_training_set_roles[] = 'system';
        $this->chat_training_set_contents[] = '';
    }

    public function remove_training($index): void
    {
        unset($this->chat_training_set_roles[$index]);
        unset($this->chat_training_set_contents[$index]);
        $this->chat_training_set_roles = array_values($this->chat_training_set_roles);
        $this->chat_training_set_contents = array_values($this->chat_training_set_contents);
    }

    private function prefilled_input_hooks(): void
    {
        $this->prompt = 'empty';
        $this->input_name = ['empty'];
        $this->input_label = ['empty'];
        $this->input_type = ['text'];
        $this->input_options = ['empty'];
    }

    private function prefilled_pre_conversations(): void
    {
        $this->chat_training_set_roles = ['system'];
        $this->chat_training_set_contents = ['You are a helpful assistant.'];
    }

    public function store(array $prompt_values): Prompt
    {
        $prompt = new Prompt;

        if ($this->ai_type === AiTypeEnum::Chat) {
            $this->prefilled_input_hooks();
        } else {
            $this->prefilled_pre_conversations();
        }

        $prompt_values['form']['ai_type'] = $this->ai_type;

        $exception = DB::transaction(function () use (&$prompt, $prompt_values) {
            $prompt = auth()
                ->user()
                ->prompts()
                ->create($prompt_values['form']);

            PromptMetrics::create(['prompt_id' => $prompt->id]);

            foreach ($this->refine_tags() as $tagName) {
                $tag = Tags::createOrFirst(['tag' => $tagName]);
                PromptTags::insert(['tag_id' => $tag->id, 'prompt_id' => $prompt->id]);
            }
        });

        if (!is_null($exception)) {
            throw $exception;
        }

        return $prompt;
    }

    public function update(array $validated): void
    {
        $model = $this->model;

        $exception = DB::transaction(function () use ($model, $validated) {
            $model->update($validated['form']);
            $tag_ids = [];

            foreach ($this->refine_tags() as $tagName) {
                $tag = Tags::createOrFirst(['tag' => $tagName]);
                $tag_ids[] = $tag->id;
            }

            $model->tags()->sync($tag_ids);
        });

        if (!is_null($exception)) {
            throw $exception;
        }
    }

    public function setPrompt(Prompt $prompt): void
    {
        $this->model = $prompt;
        $this->title = $prompt->title;
        $this->description = $prompt->description;
        $this->ai_type = $prompt->ai_type;
        $this->ai_agent_name = $prompt->ai_agent_name;
        $this->prompt = $prompt->prompt;
        $this->input_name = $prompt->input_name;
        $this->input_label = $prompt->input_label;
        $this->input_type = $prompt->input_type;
        $this->input_options = $prompt->input_options;
        $this->prompt_tags = $prompt->tags_string_comma;
        $this->is_private = $prompt->is_private;
        $this->can_use_image = $prompt->can_use_image;
        if (null !== $prompt->chat_training_set_roles && null !== $prompt->chat_training_set_contents) {
            $this->chat_training_set_roles = $prompt->chat_training_set_roles;
            $this->chat_training_set_contents = $prompt->chat_training_set_contents;
        } else {
            $this->prefilled_pre_conversations();
        }
    }

    protected function refine_tags(): array
    {
        $tags = array_map(fn ($tag) => str_replace(' ', '', $tag), explode(",", $this->prompt_tags));
        $tags = array_filter($tags, fn ($tag) => !is_null($tag) && $tag !== '');

        return array_unique($tags);
    }

    public function reset_fields()
    {
        $this->reset(
            'prompt',
            'input_name',
            'input_label',
            'input_type',
            'input_options',
            'chat_training_set_roles',
            'chat_training_set_contents',
            'ai_agent_name',
        );
    }

    public function get_prompt_token_size()
    {
        if ($this->ai_type === AiTypeEnum::Chat) {
            $text = implode("\n", $this->chat_training_set_contents);
            return Helper::ApproximateTokenCount($text, WebConfig::String(WebConfigEnum::OpenAiModelChat));
        }

        return Helper::ApproximateTokenCount($this->prompt, WebConfig::String(WebConfigEnum::OpenAiModelText));
    }

    public function validation_rules()
    {
        $rules = [
            'form.title' => 'required|max:100',
            'form.description' => 'required|max:3000',
            'form.ai_agent_name' => 'required|max:50',
            'form.is_private' => 'sometimes',
            'form.can_use_image' => 'sometimes',
            'form.ai_type' => 'required',
        ];

        if ($this->ai_type === AiTypeEnum::Chat) {
            $rules = array_merge($rules, [
                'form.chat_training_set_roles.*' => 'required|alpha_dash|max:25',
                'form.chat_training_set_contents' => 'array_size_match:form.chat_training_set_roles',
                'form.chat_training_set_contents.*' => 'required|max:500',
                'form.chat_training_set_contents' => ['nullable', 'array'],
            ]);
        }

        if ($this->ai_type !== AiTypeEnum::Chat) {
            $rules = array_merge($rules, [
                'form.prompt' => 'required|max:5000',
                'form.input_name' => 'array_unique',
                'form.input_name.*' => ['required', 'alpha_dash', 'max:25', new NoReservedNames],
                'form.input_label' => 'array_size_match:form.input_name',
                'form.input_label.*' => 'required|max:80',
                'form.input_type' => 'array_size_match:form.input_name',
                'form.input_type.*' => 'required|max:80',
                'form.input_options' => 'array_size_match:form.input_name',
                'form.input_options.*' => 'max:80',
            ]);
        }

        $messages = [
            'form.input_type.*' => 'Required',
            'form.input_options.*' => 'Required',
            'form.chat_training_set_contents.*' => 'Required'
        ];

        $attributes = [
            'form.input_name.*' => 'hook name',
            'form.input_label.*' => 'input label',
            'form.chat_training_set_roles.*' => 'Role'
        ];

        return [$rules, $messages, $attributes];
    }
}
