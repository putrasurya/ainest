<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class FollowButton extends Component
{
    public User $user;
    public ?string $class = '';

    public function follow()
    {
        $this->user->followers()->syncWithoutDetaching([auth()->id()]);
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
