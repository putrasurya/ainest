<?php

namespace App\Livewire\Membership;

use App\Actions\ActivateMembership;
use App\Actions\CanPurchasePlan;
use App\Actions\PaymentRepository;
use App\Enums\PaymentStatusEnum;
use App\Helpers\Helper;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\On;
use Livewire\Component;

class Paywall extends Component
{
    public Collection $plans;

    private bool $show_paywall = true;
    private MembershipPlan $plan;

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
        $this->plan = $this->plans->find($plan_id);

        if (!app(CanPurchasePlan::class)(Auth::user(), $this->plan)) {
            return;
        }

        if ($this->plan->is_free_plan()) {
            $this->activate_membership_free_plan();
            return;
        }

        $this->processing_checkout();
    }

    protected function activate_membership_free_plan(): void
    {
        $invoice = MembershipUserInvoice::create([
            'user_id' => Auth::id(),
            'membership_plan_id' => $this->plan->id,
            'status' => 'paid',
            'total_amount' => 0,
            'currency' => $this->plan->currency,
            'currency_symbol' => $this->plan->currency_symbol,
            'payment_status' => PaymentStatusEnum::Paid,
            'payment_date' => Carbon::now(),
            'payment_gateway' => 'system',
            'payment_gateway_identifier' => 'system'
        ]);

        app(ActivateMembership::class)(Auth::user(), $this->plan, $invoice);
        $this->redirect(route('lists.explore'));
        $this->dispatch('refresh_paywall');
    }

    protected function processing_checkout(): void
    {
        $invoice = MembershipUserInvoice::create([
            'user_id' => Auth::id(),
            'membership_plan_id' => $this->plan->id,
            'payment_status' => PaymentStatusEnum::Unpaid,
            'total_amount' => $this->plan->total_price_topay(),
            'currency' => $this->plan->currency,
            'currency_symbol' => $this->plan->currency_symbol,
        ]);

        Redirect::away((new PaymentRepository)->CreateCheckoutLink(Auth::user(), $this->plan, $invoice));
    }

    public function render()
    {
        return view('livewire.membership.paywall');
    }
}
