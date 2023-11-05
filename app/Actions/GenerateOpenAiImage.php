<?php

namespace App\Actions;

use App\Models;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Images\CreateResponse;
use OpenAI\Responses\Images\CreateResponseData;

class GenerateOpenAiImage
{
    use GenerateOpenAi;

    protected CreateResponse $response;
    protected CreateResponseData $data;

    public function __invoke(Models\Prompt $prompt, array $user_input): static
    {
        $this->applyUserInputToPrompt($prompt->prompt, $user_input);
        $this->runDallE();
        $this->summarizeResult();

        return $this;
    }

    protected function runDallE(): void
    {
        $this->response = OpenAI::images()->create([
            'prompt' => $this->prompt,
            'n' => 1,
            'size' => '256x256',
            'response_format' => 'url',
        ]);

        $this->data = $this->response->data[0];
    }

    protected function summarizeResult(): void
    {
        // TODO: create configuration of how much token used for image generation
        $this->model = 'dall-e';
        $this->result = $this->data->url;
        $this->lastFinishReason = 'stop';
    }
}
