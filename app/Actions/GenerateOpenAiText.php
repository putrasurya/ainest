<?php

namespace App\Actions;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;
use OpenAI\Responses\Chat\CreateResponseChoice;

class GenerateOpenAiText
{
    use GenerateOpenAi;

    protected CreateResponse $response;
    protected bool $is_finish = false;

    public function __invoke(Models\Prompt $prompt, array $user_input): static
    {
        $this->applyUserInputToPrompt($prompt->prompt, $user_input);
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
        $this->response = OpenAI::chat()->create([
            'model' => WebConfig::String(WebConfigEnum::OpenAiModelText),
            'messages' => $this->messages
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
