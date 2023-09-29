<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Follower extends Component
{
    public User $user;

    public function render()
    {
        return view('livewire.user.follower');
    }
}
