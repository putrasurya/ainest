<?php

namespace App\Livewire\Prompt;

use App\Livewire\Forms\PromptDiscussionForm;
use App\Models\User;
use App\Models\Prompt;
use Livewire\Component;
use Livewire\WithPagination;

class PromptDiscussion extends Component
{
    use WithPagination;

    public PromptDiscussionForm $form;
    public Prompt $prompt;
    public User $author;

    public string $comment;

    public function post_comment(): void
    {
        $this->form->prompt = $this->prompt;
        $this->form->store();
    }

    public function render()
    {
        return view('livewire.prompt.prompt-discussion', [
            'discussions' => \App\Models\PromptDiscussion::where('prompt_id', $this->prompt->id)
                ->whereNull('parent_id')
                ->latest()
                ->paginate(50)
        ]);
    }
}
