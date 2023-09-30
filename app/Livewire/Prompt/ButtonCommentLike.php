<?php

namespace App\Livewire\Prompt;

use Livewire\Component;

class ButtonCommentLike extends Component
{
    public \App\Models\PromptDiscussion $comment;
    public ?int $likes = 0;

    public bool $is_liking = false;

    public function mount(): void
    {
        $this->check_if_liking();
    }

    public function check_if_liking(): void
    {
        $this->is_liking = $this->comment->likes()
            ->where(['user_id'=>auth()->id(), 'prompt_id'=>$this->comment->prompt_id])
            ->exists();
    }

    public function toggle_like(): void
    {
        $this->check_if_liking();

        if ($this->is_liking) {
            $this->remove_like();
            return;
        }

        $this->add_like();
    }

    public function add_like(): void
    {
        $this->comment->likes()->syncWithoutDetaching([
            auth()->id() => [
                'prompt_id' => $this->comment->prompt_id
            ]
        ]);
        $this->likes++;
        $this->is_liking = true;
    }

    public function remove_like(): void
    {
        $this->comment->likes()->detach([auth()->id()]);
        $this->likes--;
        $this->is_liking = false;
    }

    public function render()
    {
        return view('livewire.prompt.button-comment-like');
    }
}
