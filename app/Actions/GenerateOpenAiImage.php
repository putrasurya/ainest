<?php

namespace App\Actions;

use App\Models;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Images\CreateResponse;
use OpenAI\Responses\Images\CreateResponseData;

class GenerateOpenAiImage
{
    use GenerateOpenAi;

    protected CreateResponse $response;
    protected CreateResponseData $data;
    protected User $user;

    public function __invoke(Models\Prompt $prompt, array $user_input, User $user): static
    {
        $this->user = $user;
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
            'size' => '512x512',
            'response_format' => 'url',
        ]);

        $this->data = $this->response->data[0];
    }

    protected function summarizeResult(): void
    {
        // TODO: create configuration of how much token used for image generation
        $url = $this->savingGeneratedImageAndReturnUrl();

        $this->model = 'dall-e';
        $this->result = $url;
        $this->lastFinishReason = 'stop';
    }

    protected function savingGeneratedImageAndReturnUrl(): string
    {
        // TODO: in next version, make it available to store to AWS S3
        return $this->saveToDisk();
    }

    protected function saveToDisk(): string
    {
        $imageContents = file_get_contents($this->data->url);
        $path = '/generated-images/'.$this->user->id.'/';
        $filename = Str::random(25).'-'.date('Y-m-d').'.png';

        Storage::put('public'.$path.$filename, $imageContents);

        return asset('storage'.$path.$filename);
    }
}
