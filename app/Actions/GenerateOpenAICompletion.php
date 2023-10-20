<?php

namespace App\Actions;

use App\Models;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Completions\CreateResponse;
use OpenAI\Responses\Completions\CreateResponseChoice;

class GenerateOpenAICompletion
{
    public string $model;
    public string $result = '';
    public int $totalTokens = 0;
    public int $promptTokens = 0;
    public int $completionTokens = 0;
    public string $lastFinishReason;

    protected CreateResponse $response;
    protected string $prompt = '';
    protected bool $is_finish = false;

    public function __invoke(Models\Prompt $prompt, array $user_input): static
    {
        $this->applyUserInputToPrompt($prompt->prompt, $user_input);
        $this->runCompletionUntilFinish();

        return $this;
    }

    protected function applyUserInputToPrompt(string $prompt, array $user_input): string
    {
        foreach ($user_input as $name => $value) {
            $this->prompt = str()->replace('{{'.$name.'}}', $value, $prompt);
        }

        return $this->prompt;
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
        $this->response = OpenAI::completions()->create([
            'model' => 'gpt-3.5-turbo-instruct',
            'prompt' => $this->prompt,
            'max_tokens' => 250,
            'temperature' => 1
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
            $this->prompt .= $choice->text;
            $this->result .= $choice->text;
            $this->lastFinishReason = $choice->finishReason;

            if ("stop" === $choice->finishReason) {
                $this->is_finish = true;
            }
        }
    }
}
