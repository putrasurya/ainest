<?php

namespace App\Actions\Ai;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\Prompt;
use finfo;
use OpenAI;
use Illuminate\Support\Facades\Storage;

trait GenerateOpenAi
{
    public string $model;
    public string $result = '';
    public array $messages = [];
    public array $messages_truncated = [];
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

    protected function applyUserInputToPrompt(string $prompt, array $user_input, string|null $image_path=null): void
    {
        $this->prompt = $prompt;

        foreach ($user_input as $name => $value) {
            $this->prompt = preg_replace('/{{\s*'.$name.'\s*}}/s', $value, $this->prompt);
        }

        $this->messages = [
            ['role' => 'system', 'content' => 'You are a helpful assistant.'],
            ['role' => 'user', 'content' => $this->prompt],
        ];

        if ($image_path) {
            if (app()->environment('local')) { // this is for local development
                $storagepath = storage_path(str_replace('storage', 'public', 'app/'.$image_path));
                $base64 = base64_encode(file_get_contents($storagepath));
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $storagepath);
                finfo_close($finfo);
                $this->messages[] = ['role' => 'user', 'content' => [[
                    'type' => 'image_url',
                    'image_url' => 'data:'.$mime.';base64,'.$base64
                ]]];
            } else {
                $this->messages[] = ['role' => 'user', 'content' => [[
                    'type' => 'image_url',
                    'image_url' => url($image_path),
                ]]];
            }
        }
    }

    protected function applyMessageToConversation(Prompt $prompt, array $conversation, string $message): void
    {
        $this->setupChatTraining($prompt);

        if (count($conversation) > 0) {
            $this->messages_truncated = array_merge($this->messages, $this->takeAtLeastMessagesFromConversation($conversation));
            $this->messages = array_merge($this->messages, $conversation);
        }

        $this->messages_truncated[] = ['role' => 'user', 'content' => $message];
        $this->messages[] = ['role' => 'user', 'content' => $message];
    }

    private function setupChatTraining(Prompt $prompt)
    {
        for ($x=0; $x<count($prompt->chat_training_set_roles); $x++) {
            $this->messages[] = [
                'role' => $prompt->chat_training_set_roles[$x],
                'content' => $prompt->chat_training_set_contents[$x],
            ];
            $this->messages_truncated[] = [
                'role' => $prompt->chat_training_set_roles[$x],
                'content' => $prompt->chat_training_set_contents[$x],
            ];
        }
    }

    private function takeAtLeastMessagesFromConversation(array $conversation)
    {
        $messages = [];

        for ($x=count($conversation)-2; $x<count($conversation); $x++) {
            if (isset($conversation[$x])) {
                $messages[] = [
                    'role' => $conversation[$x]['role'],
                    'content' => $conversation[$x]['content']
                ];        
                continue;
            }
            break;
        }

        return $messages;
    }
}
