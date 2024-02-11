<?php

namespace App\Livewire\Prompt;

use App\Actions\Ai\GenerateOpenAiChat;
use App\Actions\Ai\GenerateOpenAiImage;
use App\Actions\Ai\GenerateOpenAiText;
use App\Enums\AiRoleEnum;
use App\Enums\AiTypeEnum;
use App\Enums\ImageSizeEnum;
use App\Models;
use App\Models\PromptConversation;
use App\Models\PromptResult;
use App\Helpers\WebConfig;
use App\Enums\WebConfigEnum;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;

class PromptUse extends Component
{
    use WithFileUploads;

    // component param
    public Models\Prompt $prompt;

    public array $user_input = [];
    public array $user_input_log = [];
    public string $image_size = ImageSizeEnum::s256x256->value;
    public array $conversation = [];
    public string $chatbox = '';
    public string $message = '';

    #[Rule('image')]
    public $image_upload;
    public $image_path;

    // create compute variable called image_temporary_url
    #[Computed()]
    public function image_upload_url()
    {
        return $this->image_upload->temporaryUrl();
    }

    #[Computed()]
    public function can_use_image()
    {
        return $this->prompt->can_use_image 
            && str_contains(strtolower(WebConfig::String(WebConfigEnum::OpenAiModelText)), 'vision')
            && $this->prompt->ai_type === AiTypeEnum::Text;
    }

    public function mount(): void
    {
        $this->user_input = $this->prompt->empty_user_input;
        $this->user_input_log = $this->prompt->empty_user_input_log;

        if ($this->prompt->ai_type == AiTypeEnum::Chat) {
            $this->get_conversations();
        }
    }

    public function new_chat_session(): void
    {
        $open_conversation = PromptResult::where(['prompt_id' => $this->prompt->id, 'user_id' => Auth::id()])
            ->HasOpenConversation(Auth::id(), $this->prompt->id)
            ->latest()
            ->first();
        $open_conversation->conversation_is_open = false;
        $open_conversation->save();
        $this->conversation = [];
        $this->js('location.reload()');
    }

    public function sending_chat(): void
    {
        if (!Gate::allows('use-prompt', [$this->prompt, $this->image_size])) {
            $this->dispatch('show-paywall');
            return;
        }

        $validator = validator()->make(['chatbox' => $this->chatbox],
            ['chatbox' => 'required'],
            ['chatbox' => 'Message cannot empty']
        );

        if ($validator->fails()) {
            $this->setErrorBag($validator->messages());
            return;
        }

        $this->message = $this->chatbox;
        $this->reset('chatbox');

        $this->append_new_chat();
        $this->js('$wire.generate_result()');
        $this->chatbox_scroll_to_bottom();
    }

    public function generate_result(): void
    {
        if (AiTypeEnum::Chat != $this->prompt->ai_type) {
            if (!Gate::allows('use-prompt', [$this->prompt, $this->image_size])) {
                $this->dispatch('show-paywall');
                return;
            }

            $validator = validator()->make(
                $this->can_use_image() ? array_merge($this->user_input, ['image_upload' => $this->image_upload]) : $this->user_input,
                ['*' => 'required'],
                ['*' => 'This field is required']
            );

            if ($validator->fails()) {
                $this->setErrorBag($validator->messages());
                return;
            }
        } else {
            $this->remove_last_appended_chat();
        }

        $this->user_input_log = array_combine(
            array_keys($this->user_input_log),
            array_values($this->user_input)
        );

        if ($this->can_use_image()) {
            $image_path = $this->image_upload->storePublicly('public/images/user/'.Auth::id());
            $this->image_path = str_replace('public', 'storage', $image_path);
            $this->user_input_log['__image_upload__'] = $this->image_path;
        }

        try {
            if (AiTypeEnum::Text === $this->prompt->ai_type) {
                $response = app(GenerateOpenAiText::class)($this->prompt, $this->user_input, $this->image_path);
            }

            if (AiTypeEnum::Image === $this->prompt->ai_type) {
                $response = app(GenerateOpenAiImage::class)($this->prompt, $this->user_input, Auth::user(), ImageSizeEnum::from($this->image_size));
            }

            if (AiTypeEnum::Chat === $this->prompt->ai_type) {
                $response = app(GenerateOpenAiChat::class)($this->prompt, $this->conversation, $this->message);
            }
        }
        catch (Exception $exception) {
            $this->addError('openai', $exception->getMessage());
            return;
        }

        if (!isset($response)) throw new \Exception('Ai type is not found');

        if ($this->prompt->ai_type === AiTypeEnum::Chat && count($this->conversation) > 0) {
            $current = PromptResult::where(['prompt_id' => $this->prompt->id, 'user_id' => Auth::id()])
                ->HasOpenConversation(Auth::id(), $this->prompt->id)
                ->latest()
                ->first();
            $current->total_words = str()->wordCount($response->result);
            $current->increment('total_tokens', $response->totalTokens);
            $current->increment('tokens_prompt', $response->promptTokens);
            $current->increment('tokens_completion', $response->completionTokens);
            $current->completion_finish_reason = $response->lastFinishReason;
            $current->save();
            $this->StoreMessageToConversation(AiRoleEnum::User, $this->message, 0, $current->id);
            $this->StoreMessageFromResponse($response, $current);
        }
        else {
            $result = new Models\PromptResult;
            $result->gpt_model = $response->model;
            $result->result = htmlspecialchars($response->result);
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
            $result->conversation_is_open = $this->prompt->ai_type === AiTypeEnum::Chat;
            $result->save();

            if (AiTypeEnum::Chat === $this->prompt->ai_type) {
                $this->StoreMessageToConversation(AiRoleEnum::User, $this->message, 0, $result->id);
                $this->StoreMessageFromResponse($response, $result);
            }
        }

        if ($this->prompt->ai_type !== AiTypeEnum::Chat) {
            $this->redirect(route('prompt.page.result', ['id' => $this->prompt->id, 'result_id' => $result->id]), navigate: true);
        } else {
            
            $this->chatbox_scroll_to_bottom();
            $this->dispatch('update-current-user-token');
        }
    }

    public function render()
    {
        return view('livewire.prompt.prompt-use');
    }

    private function get_conversations()
    {
        $result = PromptResult::where(['prompt_id' => $this->prompt->id, 'user_id' => Auth::id()])
            ->HasOpenConversation(Auth::id(), $this->prompt->id)
            ->latest()
            ->first();
        
        if ($result != null) {
            $this->conversation = $result->conversations->map(function ($item) {
                return $item->transformResult();
            })->toArray();
        }
    }

    private function append_new_chat()
    {
        $this->conversation[] = ['role' => AiRoleEnum::User, 'content' => $this->message];
    }

    private function remove_last_appended_chat(): void
    {
        array_pop($this->conversation);
    }

    private function chatbox_scroll_to_bottom(): void
    {
        $this->js("setTimeout(() => document.querySelector('#the-chatbox').scrollTo(0, document.querySelector('#the-chatbox').scrollHeight), 0)");
    }

    private function StoreMessageFromResponse($response, $current): void
    {
        $this->StoreMessageToConversation(
            AiRoleEnum::Assistant,
            $response->messages[count($response->messages) - 1]['content'],
            $response->totalTokens,
            $current->id
        );
    }

    private function StoreMessageToConversation(AiRoleEnum $role, $content, $token_consumed, $prompt_result_id): void
    {
        $conversation = new PromptConversation;
        $conversation->role = $role;
        $conversation->content = $content;
        $conversation->token_consumed = $token_consumed;
        $conversation->prompt_result_id = $prompt_result_id;
        $conversation->prompt_id = $this->prompt->id;
        $conversation->user_id = Auth::id();
        $conversation->save();
        $this->conversation[] = $conversation->transformResult();
    }
}
