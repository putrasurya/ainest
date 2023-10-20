<?php

namespace App\Livewire\Layouts;

use App\Models\UserState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class SideNavigation extends Component
{
    public Collection $saved_tags;

    public function mount(): void
    {
        $this->fetch_saved_tags();
    }

    #[On('saved_tags_changes')]
    public function fetch_saved_tags()
    {
        $this->saved_tags = auth()->user()->tags;
    }

    public function toggle_navigation_state(): void
    {
        $state = Auth::user()->state;
        UserState::updateOrCreate(['user_id' => Auth::id()], ['navigation_maximize' => !$state->navigation_maximize]);
    }

    public function render()
    {
        return view('livewire.layouts.side-navigation');
    }
}
