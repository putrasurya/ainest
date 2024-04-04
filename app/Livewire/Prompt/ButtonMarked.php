<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models\PromptFavorite;
use App\Models\PromptMetrics;
use App\Models\PromptResult;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ButtonMarked extends Component
{
    public string $result_id;
    public bool $is_marked = false;

    public function toggle_marked()
    {
        $this->is_marked = !$this->is_marked;

        PromptResult::where('id', $this->result_id)->update([
            'marked' => $this->is_marked,
        ]);
    }

    public function render()
    {
        return view('livewire.prompt.button-marked');
    }
}
