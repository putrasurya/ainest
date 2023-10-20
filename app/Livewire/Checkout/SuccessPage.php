<?php

namespace App\Livewire\Checkout;

use App\Actions\ActivateMembership;
use App\Actions\PaymentRepository;
use App\Enums\PaymentStatusEnum;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SuccessPage extends Component
{
    public string $invoice_id;
    private PaymentStatusEnum $payment_status;
    private MembershipUserInvoice $invoice;
    private MembershipPlan $plan;

    public function mount(): void
    {
        $this->pulling_models();
        $this->check_payment_status();
        $this->set_invoice_as_paid_and_activate_membership();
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

    protected function set_invoice_as_paid_and_activate_membership(): void
    {
        if (PaymentStatusEnum::Paid !== $this->payment_status) return;

        $this->invoice->update([
            'payment_status' => PaymentStatusEnum::Paid,
            'payment_date' => Carbon::now()
        ]);

        (new ActivateMembership)(Auth::user(), $this->plan, $this->invoice);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.checkout.success-page');
    }
}
