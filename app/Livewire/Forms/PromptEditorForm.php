<?php

namespace App\Livewire\Forms;

use App\Models\Prompt;
use App\Rules\ArraySameSize;
use Livewire\Attributes\Rule;
use Livewire\Form;

class PromptEditorForm extends Form
{
    #[Rule('required|max:50')]
    public $title = '';
    #[Rule('required|max:255')]
    public $description = '';
    #[Rule('required|max:5000')]
    public $editor = '';

    #[Rule(['prompt.input_name.*' => 'required|alpha_dash|max:15'])]
    public $input_name = [];
    #[Rule(['prompt.input_label.*' => 'required|max:80'])]
    public $input_label = [];

    public function add_input()
    {
        $this->input_name[] = '';
        $this->input_label[] = '';
    }

    public function remove_input($index)
    {
        unset($this->input_name[$index]);
        unset($this->input_label[$index]);
        $this->input_name = array_values($this->input_name);
        $this->input_label = array_values($this->input_label);
    }

    public function store()
    {
        Prompt::create($this->all());
        $this->reset();
    }
}
