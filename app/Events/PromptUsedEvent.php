<?php

namespace App\Events;

use App\Models\PromptResult;
use Illuminate\Foundation\Events\Dispatchable;

class PromptUsedEvent
{
    use Dispatchable;

    public function __construct(public PromptResult $result)
    {
        //
    }
}
