<?php

namespace App\Actions\Ai;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models;
use OpenAI\Responses\Chat\CreateResponse;

class GenerateOpenAiChat
{
    use GenerateOpenAi;

    protected CreateResponse $response;
    protected bool $is_finish = false;

    public function __invoke(Models\Prompt $prompt, array $conversation, string $message): static
    {
        $this->applyMessageToConversation($prompt, $conversation, $message);
        $this->runCompletionUntilFinish();

        return $this;
    }

    protected function runCompletionUntilFinish(): void
    {
        $this->getCompletion();
        $this->validateCompletion();

        if (true !== $this->is_finish) {
            $this->runCompletionUntilFinish();
        }
    }

    protected function getCompletion(): void
    {
        $this->response = $this->OpenAiClient()->chat()->create([
            'model' => WebConfig::String(WebConfigEnum::OpenAiModelText),
            'messages' => $this->messages_truncated
        ]);
    }

    protected function validateCompletion(): void
    {
        $this->summarizeModel();
        $this->summarizeUsage();
        $this->summarizeResultAndPrompt();
    }

    protected function summarizeModel(): void
    {
        $this->model = $this->response->model;
    }

    protected function summarizeUsage(): void
    {
        $this->totalTokens += $this->response->usage->totalTokens;
        $this->completionTokens += $this->response->usage->completionTokens;
        $this->promptTokens += $this->response->usage->promptTokens;
    }

    protected function summarizeResultAndPrompt(): void
    {
        foreach ($this->response->choices as $choice) {
            $this->messages[] = ['role' => $choice->message->role, 'content' => $choice->message->content];
            $this->result .= $choice->message->content;
            $this->lastFinishReason = $choice->finishReason;

            if ("stop" === $choice->finishReason) {
                $this->is_finish = true;
            }
        }
    }
}
