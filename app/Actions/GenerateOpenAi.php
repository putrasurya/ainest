<?php

namespace App\Actions;

use App\Enums\ImageSizeEnum;
use App\Models\User;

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
