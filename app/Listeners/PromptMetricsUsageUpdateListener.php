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
        PromptMetrics::where('prompt_id', $event->result->prompt_id)
            ->increment('total_used', 1, ['latest_used_timestamp' => Carbon::now()]);
    }
}
