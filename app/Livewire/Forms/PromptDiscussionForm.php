<?php

namespace App\Livewire\Forms;

use App\Models\Prompt;
use App\Models\PromptDiscussion;
use Livewire\Attributes\Rule;
use Livewire\Form;

class PromptDiscussionForm extends Form
{
    public ?Prompt $prompt;
    public ?PromptDiscussion $parent;

    #[Rule('required|max:1000')]
    public ?string $comment;

    private function get_user_id()
    {
        return auth()->user()->id;
    }

    private function get_prompt_id()
    {
        if (isset($this->prompt)) return $this->prompt->id;

        return $this->parent->prompt->id;
    }

    private function get_parent_id()
    {
        if (isset($this->parent)) return $this->parent->id;

        return null;
    }

    public function store(): void
    {
        $this->validate();

        $comment = new PromptDiscussion([
            'comment' => $this->comment,
            'user_id' => $this->get_user_id(),
            'prompt_id' => $this->get_prompt_id(),
            'parent_id' => $this->get_parent_id()
        ]);

        $comment->save();
        $this->reset();
    }
}
