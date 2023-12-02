<?php

namespace App\Livewire\Layouts;

use App\Models\TokenPricing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MembershipBar extends Component
{
    public User $user;

    public function mount(): void
    {
        $this->user = Auth::user();
    }

    #[Computed]
    private function pricing_exists(): bool
    {
        return TokenPricing::exists();
    }

    public function render()
    {
        return view('livewire.layouts.membership-bar');
    }
}
