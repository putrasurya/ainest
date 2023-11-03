<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models\PromptFavorite;
use App\Models\PromptMetrics;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ButtonFavorite extends Component
{
    public Prompt $prompt;
    public int $count;
    public string $class;
    public string $size;

    #[Computed]
    public function is_favorited(): bool
    {
        return PromptFavorite::FavoritedByUser($this->prompt->id, Auth::id());
    }

    public function toggle_favorite(): void
    {
        if ($this->is_favorited()) {
            $this->remove_favorite();
            return;
        }

        $this->add_favorite();
    }

    protected function add_favorite(): void
    {
        auth()
            ->user()
            ->favorites()
            ->syncWithoutDetaching([$this->prompt->id]);

        $this->count++;
        $this->increment_prompt_metrics();
    }

    protected function remove_favorite(): void
    {
        auth()
            ->user()
            ->favorites()
            ->detach($this->prompt->id);

        $this->count--;
        $this->decrement_prompt_metrics();
    }

    protected function increment_prompt_metrics(): void
    {
        PromptMetrics::where('prompt_id', $this->prompt->id)
            ->increment('total_favorite', 1);
    }

    protected function decrement_prompt_metrics(): void
    {
        PromptMetrics::where('prompt_id', $this->prompt->id)
            ->decrement('total_favorite', 1);
    }

    public function render()
    {
        return view('livewire.prompt.button-favorite');
    }
}
