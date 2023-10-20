<?php

namespace App\Listeners;

use App\Events\PromptUsedEvent;
use App\Models\MembershipUserPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MembershipUsageUpdateListener
{
    public function __construct()
    {
    }

    public function handle(PromptUsedEvent $event): void
    {
        Auth::user()
            ->membership()
            ->incrementEach([
                'words_used' => $event->result->total_words,
                'tokens_used' => $event->result->total_tokens
            ], [
                'updated_at' => Carbon::now()
            ]);
    }
}
