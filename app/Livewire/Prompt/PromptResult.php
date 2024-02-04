<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Illuminate\Support\Collection;

class PromptResult extends Component
{
    // component param
    public Prompt $prompt;
    public \App\Models\PromptResult $result;
    public string $result_id;

    // internal usage
    public string $result_content;
    public bool $is_saved = false;
    public Collection $conversation;

    // save to workbook prop
    public bool $workbook_form_dialog = false;
    public string $workbook_title = '';

    // save to gallery prop
    public bool $gallery_form_dialog = false;
    public string $image_name = '';

    public function mount(): void
    {
        // get history
        $this->result = \App\Models\PromptResult::find($this->result_id);
        $this->result_content = $this->result->result_br;

        if ($this->prompt->ai_type === \App\Enums\AiTypeEnum::Chat) {
            $this->conversation = $this->result->conversations;
        }
    }

    public function show_workbook_form_dialog(): void
    {
        $this->workbook_form_dialog = true;
    }

    public function show_gallery_form_dialog(): void
    {
        $this->gallery_form_dialog = true;
    }

    public function save_to_workbook(): void
    {
        $validate = Validator::make(['title' => $this->workbook_title], ['title' => 'required|max:100']);

        if ($validate->fails()) {
            $this->setErrorBag($validate->errors());
            return;
        }

        $workbook = new Models\Workbook;
        $workbook->title = $this->workbook_title;
        $workbook->content = $this->result_content;
        $workbook->user_id = auth()->id();
        $workbook->prompt_id = $this->prompt->id;

        $workbook->save();

        $this->reset('workbook_title', 'workbook_form_dialog');
        $this->is_saved = true;
    }

    public function save_to_gallery(): void
    {
        $validate = Validator::make(['name' => $this->image_name], ['name' => 'required|max:200']);

        if ($validate->fails()) {
            $this->setErrorBag($validate->errors());
            return;
        }

        $image = new Models\Gallery();
        $image->name = $this->image_name;
        $image->url = $this->result->result;
        $image->size = $this->result->image_dimension;
        $image->user_id = auth()->id();
        $image->prompt_id = $this->prompt->id;

        $image->save();

        $this->reset('image_name', 'gallery_form_dialog');
        $this->is_saved = true;
    }

    public function render()
    {
        return view('livewire.prompt.prompt-result');
    }
}
