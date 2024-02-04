<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models;
use Livewire\WithPagination;

class PromptHistory extends Component
{
    use WithPagination;

    public Prompt $prompt;

    public function render()
    {
        $histories = Models\PromptResult::wherePromptId($this->prompt->id)
            ->whereUserId(Auth::id())
            ->where('conversation_is_open', false) // Add this condition
            ->latest()
            ->paginate(42);

        return view('livewire.prompt.prompt-history', [
            'histories' => $histories
        ]);
    }
}
