<?php

namespace App\Livewire\Checkout;

use App\Actions\ActivateMembership;
use App\Actions\PaymentRepository;
use App\Enums\PaymentStatusEnum;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CancelPage extends Component
{
    public string $invoice_id;
    private PaymentStatusEnum $payment_status;
    private MembershipUserInvoice $invoice;
    private MembershipPlan $plan;

    public function mount(): void
    {
        $this->pulling_models();
        $this->check_payment_status();
        $this->cancelling_checkout_session_and_remove_invoice();
        $this->redirect(route('lists.explore'));
    }

    protected function pulling_models(): void
    {
        $this->invoice = MembershipUserInvoice::findOrFail($this->invoice_id);
        $this->plan = MembershipPlan::findOrFail($this->invoice->membership_plan_id);
    }

    protected function check_payment_status(): void
    {
        $this->payment_status = (new PaymentRepository())->GetPaymentStatus($this->invoice);
    }

    protected function cancelling_checkout_session_and_remove_invoice(): void
    {
        if ($this->payment_status !== PaymentStatusEnum::Unpaid) return;
        (new PaymentRepository())->CancelingCheckout($this->invoice);
        $this->invoice->forceDelete();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.checkout.cancel-page');
    }
}
