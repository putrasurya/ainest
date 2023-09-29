<?php

namespace App\Livewire\User;

use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Collections extends Component
{
    public Collection $prompts;

    public function mount()
    {
        $this->prompts = auth()->user()->prompt()->latest()->get();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.user.collections');
    }
}
