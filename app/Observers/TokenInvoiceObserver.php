<?php

namespace App\Observers;

use App\Actions\Commands\ApplyPaidPurchasedToken;
use App\Models\TokenInvoice;

class TokenInvoiceObserver
{
    public function created(TokenInvoice $tokenInvoice): void
    {
        app(ApplyPaidPurchasedToken::class)($tokenInvoice);
    }

    public function updated(TokenInvoice $tokenInvoice): void
    {
        app(ApplyPaidPurchasedToken::class)($tokenInvoice);
    }

    public function deleted(TokenInvoice $tokenInvoice): void
    {
    }

    public function restored(TokenInvoice $tokenInvoice): void
    {
    }

    public function forceDeleted(TokenInvoice $tokenInvoice): void
    {
    }
}
