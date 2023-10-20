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
    public bool $is_page_purchases = false;

    public function mount(): void
    {
        $this->determine_current_page();
        // set user
        $user = User::where('username', $this->username)->firstOrFail();
        $this->user = $user;
    }

    protected function determine_current_page(): void
    {
        $this->is_page_index = Route::is('user.profile');
        $this->is_page_follower = Route::is('user.profile.follower');
        $this->is_page_following = Route::is('user.profile.following');
        $this->is_page_purchases = Route::is('user.profile.purchase');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.user.profile');
    }
}
