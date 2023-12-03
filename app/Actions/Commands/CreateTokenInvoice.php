<?php

namespace App\Actions\Commands;

use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use App\Models\TokenPricing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CreateTokenInvoice
{
    public function __invoke(User $user, TokenPricing $token, PaymentStatusEnum $status = PaymentStatusEnum::Unpaid): TokenInvoice
    {
        return TokenInvoice::create([
            'user_id' => $user->id,
            'token_pricing_id' => $token->id,
            'token' => $token->token,
            'payment_status' => $status,
            'total_amount' => $token->total_price_topay(),
            'currency' => $token->currency,
            'currency_symbol' => $token->currency_symbol,
        ]);
    }
}
