<?php

namespace App\Livewire\Prompt;

use App\Actions\GenerateOpenAiImage;
use App\Actions\GenerateOpenAiText;
use App\Enums\AiTypeEnum;
use App\Enums\ImageSizeEnum;
use App\Models;
use App\Policies\MembershipUsageLimitPolicy;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Laravel\Facades\OpenAI;

class PromptUse extends Component
{
    // component param
    public Models\Prompt $prompt;

    public array $user_input = [];
    public array $user_input_log = [];
    public string $image_size = ImageSizeEnum::s256x256->value;

    public function mount(): void
    {
        $this->user_input = $this->prompt->empty_user_input;
        $this->user_input_log = $this->prompt->empty_user_input_log;
    }

    public function generate_result(): void
    {
        if (!Gate::allows('use-prompt')) {
            $this->dispatch('show-paywall');
            return;
        }

        $validator = validator()->make($this->user_input,
            ['*' => 'required'],
            ['*' => 'This field is required']
        );

        if ($validator->fails()) {
            $this->setErrorBag($validator->messages());
            return;
        }

        $this->user_input_log = array_combine(
            array_keys($this->user_input_log),
            array_values($this->user_input)
        );

        try {
            if (AiTypeEnum::Text === $this->prompt->ai_type) {
                $response = app(GenerateOpenAiText::class)($this->prompt, $this->user_input);
            }

            if (AiTypeEnum::Image === $this->prompt->ai_type) {
                $response = app(GenerateOpenAiImage::class)($this->prompt, $this->user_input, Auth::user(), ImageSizeEnum::from($this->image_size));
            }
        }
        catch (Exception $exception) {
            $this->addError('openai', $exception->getMessage());
            return;
        }

        if (!isset($response)) throw new \Exception('Ai type is not found');

        $result = new Models\PromptResult;
        $result->gpt_model = $response->model;
        $result->result = $response->result;
        $result->image_dimension = $response->generatedImageSize;
        $result->messages = $response->messages;
        $result->total_words = str()->wordCount($response->result);
        $result->total_tokens = $response->totalTokens;
        $result->tokens_prompt = $response->promptTokens;
        $result->tokens_completion = $response->completionTokens;
        $result->completion_finish_reason = $response->lastFinishReason;
        $result->user_input_log = $this->user_input_log;
        $result->user_id = auth()->id();
        $result->prompt_id = $this->prompt->id;

        $result->save();

        $this->redirect(route('prompt.page.result', ['id' => $this->prompt->id, 'result_id' => $result->id]), navigate: true);
    }

    public function render()
    {
        return view('livewire.prompt.prompt-use');
    }
}
