<?php

namespace App\Livewire\Layouts;

use App\Models\TokenPricing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class MembershipBar extends Component
{
    public User $user;
    public string $current_user_token;

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->get_current_user_token();
    }

    #[Computed]
    private function pricing_exists(): bool
    {
        return TokenPricing::exists();
    }

    #[On('update-current-user-token')]
    public function get_current_user_token(): void
    {
        $this->current_user_token = $this->user->token->token_formatted;
    }

    public function render()
    {
        return view('livewire.layouts.membership-bar');
    }
}
