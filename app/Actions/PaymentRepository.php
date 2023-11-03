<?php

namespace App\Actions;

use App\Actions\Payments\PaymentInterface;
use App\Actions\Payments\Stripe;
use App\Enums\PaymentStatusEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use App\Models\User;
use Illuminate\Support\Facades\Config;

class PaymentRepository implements PaymentInterface
{
    public PaymentInterface $instance;

    public function __construct()
    {
        $this->instance = new (WebConfig::String(WebConfigEnum::PaymentChannelInstance))();
    }

    public function CreateCheckoutLink(User $user, MembershipPlan $plan, MembershipUserInvoice $invoice): string
    {
        return $this->instance->CreateCheckoutLink($user, $plan, $invoice);
    }

    public function GetPaymentStatus(MembershipUserInvoice $invoice): PaymentStatusEnum
    {
        return $this->instance->GetPaymentStatus($invoice);
    }

    public function CancelingCheckout(MembershipUserInvoice $invoice): void
    {
        $this->instance->CancelingCheckout($invoice);
    }
}
