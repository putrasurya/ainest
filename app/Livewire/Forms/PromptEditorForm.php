<?php

namespace App\Livewire\Forms;

use App\Models\Prompt;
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

    #[Rule(['form.input_name' => 'array_unique'])]
    #[Rule(['form.input_name.*' => 'required|alpha_dash|max:25'])]
    public array $input_name = [''];

    #[Rule(['form.input_label' => 'array_size_match:form.input_name'])]
    #[Rule(['form.input_label.*' => 'required|max:80'])]
    public array $input_label = [''];

    public function add_input(): void
    {
        $this->input_name[] = '';
        $this->input_label[] = '';
    }

    public function remove_input($index): void
    {
        unset($this->input_name[$index]);
        unset($this->input_label[$index]);
        $this->input_name = array_values($this->input_name);
        $this->input_label = array_values($this->input_label);
    }

    public function store(): Prompt
    {
        return auth()
            ->user()
            ->prompts()
            ->create($this->validate());
    }

    public function update(): void
    {
        $this->model->update($this->validate());
    }

    public function setPrompt(Prompt $prompt): void
    {
        $this->model = $prompt;
        $this->title = $prompt->title;
        $this->description = $prompt->description;
        $this->prompt = $prompt->prompt;
        $this->input_name = $prompt->input_name;
        $this->input_label = $prompt->input_label;
    }
}
