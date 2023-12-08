<?php

namespace App\Listeners;

use App\Enums\TokenSignEnum;
use App\Events\PromptUsedEvent;
use App\Models\UserTokenLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TokenUsageUpdateListener
{
    public function __construct()
    {
    }

    /**
     * @throws \Exception
     */
    public function handle(PromptUsedEvent $event): void
    {
        try {
            DB::beginTransaction();

            $token = Auth::user()->token;

            if ($token->token <= $event->result->total_tokens) {
                $token->token = 0;
            } else {
                $token->decrement('token', $event->result->total_tokens);
            }

            $token->save();

            UserTokenLog::create([
                'user_id' => Auth::id(),
                'token' => $event->result->total_tokens,
                'token_sign' => TokenSignEnum::Minus,
                'related_table' => 'prompt_result',
                'related_id' => $event->result->id
            ]);

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }
}
