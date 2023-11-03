<?php

namespace App\Actions\Payments;

use App\Enums\PaymentStatusEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
use Stripe\StripeClient;

class Stripe implements PaymentInterface
{
    public StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(WebConfig::String(WebConfigEnum::PaymentChannelSK));
    }

    public function CreateCheckoutLink(User $user, MembershipPlan $plan, MembershipUserInvoice $invoice): string
    {
        if ($plan->has_discount_price()) {
            $price = $plan->discount_price;
            $price_decimal = $plan->discount_price_decimal;
        } else {
            $price = $plan->price;
            $price_decimal = $plan->price_decimal;
        }

        $price_checkout = $price * 100 + $price_decimal;

        $stripe_payload = [
            'success_url' => route('checkout.success', ['invoice_id' => $invoice->id]),
            'cancel_url' => route('checkout.cancel', ['invoice_id' => $invoice->id]),
            'mode' => 'payment',
            'customer_email' => $user->email,
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => $plan->currency,
                        'unit_amount' => $price_checkout,
                        'product_data' => [
                            'name' => $plan->name,
                            'description' => $plan->description
                        ]
                    ],
                    'quantity' => 1
                ]
            ]
        ];

        // TODO: handle exception and make it general
        $response = $this->stripe->checkout->sessions->create($stripe_payload);

        // update invoice with first gateway response
        $invoice->update([
            'payment_gateway' => WebConfig::String(WebConfigEnum::PaymentChannelName),
            'payment_gateway_identifier' => $response->id
        ]);

        return $response->url;
    }

    public function GetPaymentStatus(MembershipUserInvoice $invoice): PaymentStatusEnum
    {
        $response = $this->stripe->checkout->sessions->retrieve($invoice->payment_gateway_identifier);

        return match ($response->payment_status) {
            "paid" => PaymentStatusEnum::Paid,
            "unpaid" => PaymentStatusEnum::Unpaid
        };
    }

    public function CancelingCheckout(MembershipUserInvoice $invoice): void
    {
        try {
            $this->stripe->checkout->sessions->expire($invoice->payment_gateway_identifier);
        } catch (InvalidRequestException $invalidRequestException) {
            // this is mostly due to the checkout session is already expired
            // we just catch it to prevent unnecessary error
        }
    }
}
