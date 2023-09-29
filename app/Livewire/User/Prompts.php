<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Prompts extends Component
{
    public User $user;
    public Collection $prompts;

    public function mount()
    {
        $this->prompts = $this->user->prompt()->latest()->get();
    }

    public function render()
    {
        return view('livewire.user.prompts');
    }
}
