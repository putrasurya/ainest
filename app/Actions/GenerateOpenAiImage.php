<?php

namespace App\Actions;

use App\Enums\ImageSizeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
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
    protected ImageSizeEnum $size;

    /**
     * @throws \Exception
     */
    public function __invoke(Models\Prompt $prompt, array $user_input, User $user, ImageSizeEnum $size): static
    {
        $this->user = $user;
        $this->size = $size;
        $this->checkIfUserHasTokenForNextAction($user, ImageSizeEnum::GetTokenCost($size));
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
            'size' => $this->size->value,
            'response_format' => 'url',
        ]);

        $this->data = $this->response->data[0];
    }

    protected function summarizeResult(): void
    {
        $url = $this->savingGeneratedImageAndReturnUrl();

        $this->model = WebConfig::String(WebConfigEnum::OpenAiModelImage);
        $this->result = $url;
        $this->generatedImageSize = $this->size->value;
        $this->totalTokens = ImageSizeEnum::GetTokenCost($this->size);
        $this->completionTokens = ImageSizeEnum::GetTokenCost($this->size);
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
