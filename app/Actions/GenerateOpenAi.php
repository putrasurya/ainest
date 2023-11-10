<?php

namespace App\Actions;

use App\Enums\ImageSizeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\User;
use OpenAI;

trait GenerateOpenAi
{
    public string $model;
    public string $result = '';
    public array $messages = [];
    public int $totalTokens = 0;
    public int $promptTokens = 0;
    public int $completionTokens = 0;
    public string $lastFinishReason;
    public ?string $generatedImageSize = null;

    protected string $prompt = '';

    /**
     * @throws \Exception
     */
    protected function OpenAiClient()
    {
        $apiKey = WebConfig::String(WebConfigEnum::OpenAiApiToken);
        $organization = WebConfig::String(WebConfigEnum::OpenAiOrganization);
        $timeout = WebConfig::Int(WebConfigEnum::OpenAiTimeout);

        if (! is_string($apiKey) || ($organization !== null && ! is_string($organization))) {
            throw new \Exception('Api token for OpenAI is missing. Contact administrator for fix.');
        }

        return OpenAI::factory()
            ->withApiKey($apiKey)
            ->withOrganization($organization)
            ->withHttpClient(new \GuzzleHttp\Client(['timeout' => $timeout]))
            ->make();
    }

    protected function applyUserInputToPrompt(string $prompt, array $user_input): void
    {
        $this->prompt = $prompt;

        foreach ($user_input as $name => $value) {
            $this->prompt = preg_replace('/{{\s*'.$name.'\s*}}/s', $value, $this->prompt);
        }

        $this->messages = [
            ['role' => 'system', 'content' => 'You are a helpful assistant.'],
            ['role' => 'user', 'content' => $this->prompt]
        ];
    }

    /**
     * @throws \Exception
     */
    protected function checkIfUserHasTokenForNextAction(User $user, int $token): void
    {
        if (false === app(MembershipUsageAvailableForGivenToken::class)($user, $token)) {
            throw new \Exception('Your current token allocation is insufficient to proceed with the process.');
        }
    }
}
