<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Profile extends Component
{
    // component param
    public User $user;

    // route param
    public string $username;
    public bool $is_page_index = false;
    public bool $is_page_follower = false;
    public bool $is_page_following = false;

    public function mount()
    {
        $this->determine_current_page();
        // set user
        $user = User::where('username', $this->username)->firstOrFail();
        $this->user = $user;
    }

    protected function determine_current_page()
    {
        $this->is_page_index = 'user.profile' === Route::currentRouteName();
        $this->is_page_follower = 'user.profile.follower' === Route::currentRouteName();
        $this->is_page_following = 'user.profile.following' === Route::currentRouteName();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.user.profile');
    }
}
