<?php

namespace App\Actions;

use App\Actions\Payments\PaymentInterface;
use App\Enums\PaymentStatusEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\TokenPricing;
use App\Models\TokenInvoice;
use App\Models\User;

class PaymentRepository implements PaymentInterface
{
    public PaymentInterface $instance;

    public function __construct()
    {
        $this->instance = new (WebConfig::String(WebConfigEnum::PaymentChannelInstance))();
    }

    public function CreateCheckoutLink(User $user, TokenPricing $token, TokenInvoice $invoice): string
    {
        return $this->instance->CreateCheckoutLink($user, $token, $invoice);
    }

    public function GetPaymentStatus(TokenInvoice $invoice): PaymentStatusEnum
    {
        return $this->instance->GetPaymentStatus($invoice);
    }

    public function CancelingCheckout(TokenInvoice $invoice): void
    {
        $this->instance->CancelingCheckout($invoice);
    }
}
