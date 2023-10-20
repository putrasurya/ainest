<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Following extends Component
{
    use WithPagination;

    public User $user;

    public function render()
    {
        return view('livewire.user.following', [
            'followings' => $this->user->followings()->paginate(100)
        ]);
    }
}
