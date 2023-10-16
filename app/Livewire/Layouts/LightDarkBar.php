<?php

namespace App\Livewire\Layouts;

use App\Models\UserState;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LightDarkBar extends Component
{
    public bool $dark_mode;

    public function mount(): void
    {
        $this->dark_mode = Auth::user()->state->dark_mode;
    }

    public function toggle_dark_mode(): void
    {
        $state = Auth::user()->state;
        UserState::updateOrCreate(['user_id' => Auth::id()], ['dark_mode' => !$state->dark_mode]);
    }

    public function render()
    {
        return view('livewire.layouts.light-dark-bar');
    }
}
