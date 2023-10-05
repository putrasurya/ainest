<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptDiscussionForm;
use App\Models\User;
use Livewire\Component;

class PromptComment extends Component
{
    // props usage
    public \App\Models\PromptDiscussion $comment;
    public User $author;
    public ?bool $is_reply = false;

    // internal usage
    public PromptDiscussionForm $form;
    public bool $open_comment_box = false;
    public bool $show_replies = false;

    public function toggle_comment_box(): void
    {
        $this->open_comment_box = !$this->open_comment_box;
    }

    public function toggle_replies(): void
    {
        $this->show_replies = !$this->show_replies;

        if (!$this->show_replies and $this->open_comment_box) {
            $this->toggle_comment_box();
        }
    }

    public function post_comment(): void
    {
        $this->form->parent = $this->comment;
        $this->form->store();
        $this->form->reset();

        $this->open_comment_box = false;
        $this->show_replies = true;
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.prompt.prompt-comment');
    }
}
