<?php

namespace App\Livewire\Checkout;

use App\Actions\PaymentRepository;
use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SuccessPage extends Component
{
    public string $invoice_id;
    private PaymentStatusEnum $payment_status;
    private TokenInvoice $invoice;

    public function mount(): void
    {
        $this->pulling_models();
        $this->check_payment_status();
        $this->set_invoice_as_paid();
    }

    protected function pulling_models(): void
    {
        $this->invoice = TokenInvoice::findOrFail($this->invoice_id);
    }

    protected function check_payment_status(): void
    {
        $this->payment_status = (new PaymentRepository())->GetPaymentStatus($this->invoice);
    }

    protected function set_invoice_as_paid(): void
    {
        if (PaymentStatusEnum::Paid !== $this->payment_status) return;

        $this->invoice->update([
            'payment_status' => PaymentStatusEnum::Paid,
            'payment_date' => Carbon::now()
        ]);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.checkout.success-page');
    }
}
