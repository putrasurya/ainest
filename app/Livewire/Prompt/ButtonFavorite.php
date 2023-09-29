<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class ButtonFavorite extends Component
{
    public Prompt $prompt;
    public int $count;
    public string $class;
    public string $size;

    public function toggle_favorite(): void
    {
        $is_favorite = auth()->user()->prompt_favorites->contains($this->prompt);

        if ($is_favorite) {
            $this->remove_favorite();
            return;
        }

        $this->add_favorite();
    }

    public function add_favorite(): void
    {
        auth()
            ->user()
            ->prompt_favorites()
            ->syncWithoutDetaching([$this->prompt->id]);

        $this->count++;
    }

    public function remove_favorite(): void
    {
        auth()
            ->user()
            ->prompt_favorites()
            ->detach($this->prompt->id);

        $this->count--;
    }

    public function render()
    {
        return view('livewire.prompt.button-favorite');
    }
}
