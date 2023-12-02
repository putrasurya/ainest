<?php

namespace App\Actions\Payments;

use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use App\Models\TokenPricing;
use App\Models\User;

interface PaymentInterface
{
    public function CreateCheckoutLink(User $user, TokenPricing $token, TokenInvoice $invoice): string;

    public function GetPaymentStatus(TokenInvoice $invoice): PaymentStatusEnum;

    public function CancelingCheckout(TokenInvoice $invoice): void;
}
