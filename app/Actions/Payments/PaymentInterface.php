<?php

namespace App\Actions\Payments;

use App\Enums\PaymentStatusEnum;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use App\Models\User;

interface PaymentInterface
{
    public function CreateCheckoutLink(User $user, MembershipPlan $plan, MembershipUserInvoice $invoice): string;

    public function GetPaymentStatus(MembershipUserInvoice $invoice): PaymentStatusEnum;

    public function CancelingCheckout(MembershipUserInvoice $invoice): void;
}
