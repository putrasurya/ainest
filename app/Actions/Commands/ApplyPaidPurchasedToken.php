<?php

namespace App\Actions\Commands;

use App\Enums\PaymentStatusEnum;
use App\Enums\TokenSignEnum;
use App\Models\TokenInvoice;
use App\Models\UserToken;
use App\Models\UserTokenLog;
use Illuminate\Support\Facades\DB;

class ApplyPaidPurchasedToken
{
    public function __invoke(TokenInvoice $invoice): void
    {
        $payment_is_paid = $invoice->payment_status === PaymentStatusEnum::Paid;
        $not_in_token_log = false === UserTokenLog::where([
            'user_id' => $invoice->user_id,
            'related_id' => $invoice->id,
            'related_table' => 'invoice'])->exists();

        if ($payment_is_paid && $not_in_token_log) {
            try {
                DB::beginTransaction();

                UserTokenLog::create([
                    'user_id' => $invoice->user_id,
                    'token' => $invoice->token,
                    'token_sign' => TokenSignEnum::Plus,
                    'related_table' => 'invoice',
                    'related_id' => $invoice->id
                ]);

                UserToken::firstOrNew(['user_id' => $invoice->user_id, 'token' => 0]);

                UserToken::where('user_id', $invoice->user_id)
                    ->increment('token', $invoice->token);

                DB::commit();
            } catch (\Exception $exception) {
                DB::rollBack();
            }
        }
    }
}
