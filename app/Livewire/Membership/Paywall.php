<?php

namespace App\Livewire\Membership;

use App\Actions\ActivateMembership;
use App\Actions\CanPurchasePlan;
use App\Helpers\Helper;
use App\Models\MembershipPlan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Paywall extends Component
{
    public Collection $plans;

    private bool $show_paywall = true;

    public function mount(): void
    {
        $this->plans = MembershipPlan::orderBy('price')->get();

        if (Auth::user()->is_membership()) {
            $this->show_paywall = false;
        }
    }

    #[On('show-paywall')]
    public function showing_paywall(): void
    {
        $this->show_paywall = true;
    }

    public function closing_paywall(): void
    {
        $this->show_paywall = false;
    }

    public function purchase(string $plan_id): void
    {
        $plan = $this->plans->find($plan_id);

        if (!app(CanPurchasePlan::class)(Auth::user(), $plan)) {
            return;
        }

        if (Helper::NumberIsZero($plan->price)) {
            app(ActivateMembership::class)(Auth::user(), $plan, true);
        }

        // TODO: purchase with payment gateway

        $this->redirect(route('lists.explore'));
        $this->dispatch('refresh_paywall');
    }

    public function render()
    {
        return view('livewire.membership.paywall');
    }
}
