<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptDiscussionForm;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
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
    public Collection $replies;

    public function mount(): void
    {
        $this->fetch_replies();
    }

    #[On('refresh_comment_box.{comment.id}')]
    public function fetch_replies()
    {
        $this->replies = $this->comment->replies;
    }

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
        $comment = $this->form->store();
        $this->form->reset();

        $this->open_comment_box = false;
        $this->show_replies = true;

        if ($comment->parent_id !== $this->comment->id) {
            $this->dispatch('refresh_comment_box.'.$comment->parent_id);
        }
    }

    public function render()
    {
        return view('livewire.prompt.prompt-comment');
    }
}
