<?php

namespace App\Listeners;

use App\Events\PromptUsedEvent;
use App\Models\PromptMetrics;
use Illuminate\Support\Carbon;

class PromptMetricsUsageUpdateListener
{
    public function __construct()
    {
    }

    public function handle(PromptUsedEvent $event): void
    {
        if ($event->used_counter > 0) {
            PromptMetrics::where('prompt_id', $event->prompt_id)
                ->increment('total_used', $event->used_counter, ['latest_used_timestamp' => Carbon::now()]);
        }
    }
}
