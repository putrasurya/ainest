<?php

namespace App\Livewire\Layouts;

use App\Models\MembershipPlan;
use App\Models\MembershipUserPlan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MembershipBar extends Component
{
    public User $user;
    public MembershipPlan $plan;
    public MembershipUserPlan $membership;

    public function mount(): void
    {
        $this->user = Auth::user();

        if ($this->user->is_membership()) {
            $this->membership = $this->user->membership;
            $this->plan = $this->membership->plan;
        }
    }

    public function render()
    {
        return view('livewire.layouts.membership-bar');
    }
}
