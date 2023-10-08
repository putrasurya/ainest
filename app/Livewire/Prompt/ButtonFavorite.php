<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use App\Models\PromptFavorite;
use App\Models\PromptMetrics;
use Livewire\Component;

class ButtonFavorite extends Component
{
    public Prompt $prompt;
    public int $count;
    public string $class;
    public string $size;

    public function toggle_favorite(): void
    {
        $is_favorite = auth()->user()->favorites->contains($this->prompt);

        if ($is_favorite) {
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
