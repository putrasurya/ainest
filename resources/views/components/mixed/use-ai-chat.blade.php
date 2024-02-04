@props(["prompt", "conversation"])

<div>
    <div class="flex items-center gap-1 mb-4 text-main-400 dark:text-main-500">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="15" fill="currentColor"><path d="M6 3h8a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H6zm2 2h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1zm1 2v2h2V9H9zM6 0a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V1a1 1 0 0 1 1-1zM1 5h2a1 1 0 1 1 0 2H1a1 1 0 1 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM1 9h2a1 1 0 1 1 0 2H1a1 1 0 0 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM1 13h2a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM6 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1zm8-16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0V1a1 1 0 0 1 1-1zm0 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1zM10 0a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0V1a1 1 0 0 1 1-1zm0 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1z"></path></svg>
        <small>{{ __('Powered by OpenAI, ') }} <span class="uppercase">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::OpenAiModelChat) }}</span></small>
    </div>

    <x-mixed.chatbox class="mb-4" :conversation="$conversation" />

    <form wire:submit="sending_chat">
        <div class="mb-0">
            <x-textarea id="chatbox" wire:model="chatbox" placeholder="{{ __('Write your message here...') }}" class="w-full mt-1" />
            <x-input-error for="chatbox" class="mt-1" />
        </div>

        <x-input-error for="openai" class="mt-3" />

        <div class="flex flex-col md:flex-row justify-between items-center pt-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <x-button-primary type="submit" class="max-w-[200px] w-full flex gap-3">
                    <span class="whitespace-nowrap">{{ __('Send Message') }}</span>
                </x-button-primary>
                <div wire:loading class="grow">
                    <x-loading-send />
                </div>
            </div>
            @if (count($conversation) > 0)
                <a wire:click='new_chat_session' class="mt-5 md:mt-0 hover:underline text-main-400 dark:text-main-600 cursor-pointer">{{ __('Start new conversation') }}</a>
            @endif
        </div>
    </form>

</div>
