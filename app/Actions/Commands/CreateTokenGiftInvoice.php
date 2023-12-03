<?php

namespace App\Actions\Commands;

use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use App\Models\TokenPricing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CreateTokenGiftInvoice
{
    public function __invoke(User $user, TokenPricing $token): TokenInvoice
    {
        return TokenInvoice::create([
            'user_id' => $user->id,
            'token_pricing_id' => $token->id,
            'token' => $token->token,
            'payment_status' => PaymentStatusEnum::Paid,
            'payment_date' => Carbon::now(),
            'total_amount' => 90,
            'currency' => $token->currency,
            'currency_symbol' => $token->currency_symbol,
            'payment_gateway' => 'gift',
            'payment_gateway_identifier' => 'admin_id:'.Auth::id()
        ]);
    }
}
