<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FollowButton extends Component
{
    public User $user;
    public ?string $class = 'px-5';
    public ?string $size = 'sm';

    public function follow()
    {
        $this->user->followers()->syncWithoutDetaching([Auth::id()]);
    }

    public function unfollow()
    {
        auth()
            ->user()
            ->followings()
            ->detach([$this->user->id]);
    }

    public function render()
    {
        return view('livewire.user.follow-button');
    }
}
