<?php

namespace App\Livewire\User;

use App\Models\PromptFavorite;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Collections extends Component
{
    public Collection $prompts;
    public Collection $prompt_favorites;

    public function mount(): void
    {
        $this->prompts = auth()
            ->user()
            ->prompts()
            ->withCount((new PromptFavorite)->getTable())
            ->latest()
            ->get();

        $this->prompt_favorites = auth()
            ->user()
            ->prompt_favorites()
            ->withCount((new PromptFavorite)->getTable())
            ->latest()
            ->get();
    }

    #[Layout('layouts.app')]
    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.user.collections');
    }
}
