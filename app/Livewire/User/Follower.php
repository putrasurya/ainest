<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Follower extends Component
{
    use WithPagination;

    public User $user;

    public function render()
    {
        return view('livewire.user.follower', [
            'followers' => $this->user->followers()->paginate(100)
        ]);
    }
}
