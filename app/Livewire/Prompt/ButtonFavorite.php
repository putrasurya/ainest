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
        $this->update_prompt_metrics();
    }

    protected function remove_favorite(): void
    {
        auth()
            ->user()
            ->favorites()
            ->detach($this->prompt->id);

        $this->count--;
        $this->update_prompt_metrics();
    }

    // TODO: refactor to use increment and decrement
    protected function update_prompt_metrics()
    {
        PromptMetrics::where('prompt_id', $this->prompt->id)
            ->update([
                'total_favorite' => PromptFavorite::where('prompt_id', $this->prompt->id)->count()
            ]);
    }

    public function render()
    {
        return view('livewire.prompt.button-favorite');
    }
}
