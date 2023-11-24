<?php

namespace App\Livewire\Forms;

use App\Enums\AiTypeEnum;
use App\Models\Prompt;
use App\Models\PromptMetrics;
use App\Models\PromptTags;
use App\Models\Tags;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Rule;
use Livewire\Form;

class PromptEditorForm extends Form
{
    public ?Prompt $model;

    #[Rule('required|max:100')]
    public string $title = '';

    #[Rule('required|max:3000')]
    public string $description = '';

    #[Rule('required|max:5000')]
    public string $prompt = '';

    #[Rule([
        'form.input_name' => 'array_unique',
        'form.input_name.*' => 'required|alpha_dash|max:25'
    ], attribute: [
        'form.input_name.*' => 'hook name'
    ])]
    public array $input_name = [''];

    #[Rule([
        'form.input_label' => 'array_size_match:form.input_name',
        'form.input_label.*' => 'required|max:80'
    ], attribute: [
        'form.input_label.*' => 'input label'
    ])]
    public array $input_label = [''];

    #[Rule([
        'form.input_type' => 'array_size_match:form.input_name',
        'form.input_type.*' => 'required|max:80'
    ], message: [
        'form.input_type.*' => 'Required'
    ])]
    public array $input_type = [''];

    #[Rule([
        'form.input_options' => 'array_size_match:form.input_name',
        'form.input_options.*' => 'max:80'
    ], message: [
        'form.input_options.*' => 'Required'
    ])]
    public array $input_options = [''];

    public string $prompt_tags = '';

    public AiTypeEnum $ai_type = AiTypeEnum::Text;

    #[Rule('sometimes')]
    public bool $is_private = false;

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

    public function store(): Prompt
    {
        $prompt = null;
        $prompt_values = $this->validate();
        $prompt_values['ai_type'] = $this->ai_type;

        $exception = DB::transaction(function () use (&$prompt, $prompt_values) {
            $prompt = auth()
                ->user()
                ->prompts()
                ->create($prompt_values);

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

    public function update(): void
    {
        $validated = $this->validate();
        $model = $this->model;

        $exception = DB::transaction(function () use ($model, $validated) {
            $model->update($validated);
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
        $this->prompt = $prompt->prompt;
        $this->input_name = $prompt->input_name;
        $this->input_label = $prompt->input_label;
        $this->input_type = $prompt->input_type;
        $this->input_options = $prompt->input_options;
        $this->prompt_tags = $prompt->tags_string_comma;
        $this->is_private = $prompt->is_private;
    }

    protected function refine_tags(): array
    {
        $tags = array_map(fn ($tag) => str_replace(' ', '', $tag), explode(",", $this->prompt_tags));
        $tags = array_filter($tags, fn ($tag) => !is_null($tag) && $tag !== '');

        return array_unique($tags);
    }
}
