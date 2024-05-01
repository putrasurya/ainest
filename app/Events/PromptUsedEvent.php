<?php

namespace App\Events;

use App\Enums\AiTypeEnum;
use App\Models\Prompt;
use App\Models\PromptResult;
use App\Models\PromptConversation;
use Illuminate\Foundation\Events\Dispatchable;

class PromptUsedEvent
{
    use Dispatchable;

    public int $used_counter = 0;
    public int $token_consumed = 0;
    public int $prompt_id = 0;

    public function __construct($result)
    {
        $prompt = Prompt::findOrFail($result->prompt_id);

        if ($result instanceof PromptResult && $prompt->ai_type !== AiTypeEnum::Chat) {
            $this->prompt_id = $result->prompt_id;
            $this->used_counter = 1;
            $this->token_consumed = $result->total_tokens;
        }
        if ($result instanceof PromptConversation) {
            $this->prompt_id = $result->prompt_id;
            $this->token_consumed = $result->token_consumed;
        }
    }
}
