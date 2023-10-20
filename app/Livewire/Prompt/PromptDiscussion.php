<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptDiscussionForm;
use App\Models\User;
use App\Models\Prompt;
use Livewire\Component;

class PromptDiscussion extends Component
{
    public PromptDiscussionForm $form;
    public Prompt $prompt;
    public User $author;

    public string $comment;

    public function post_comment(): void
    {
        $this->form->prompt = $this->prompt;
        $this->form->store();
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.prompt.prompt-discussion');
    }
}
