@props(["prompt", "conversation"])

<div>
    <x-mixed.powered-by type="chat" />
    <x-mixed.chatbox class="mb-4" :conversation="$conversation" :agent_name="$prompt->ai_agent_name" />

    <form wire:submit="sending_chat">
        <div class="mb-0">
            <x-textarea id="chatbox" wire:model="chatbox" placeholder="{{ __('Write your message here...') }}" class="w-full mt-1" />
            <x-input-error for="chatbox" class="mt-1" />
        </div>

        <x-input-error for="openai" class="mt-3" />

        <div class="flex flex-col md:flex-row justify-between items-center pt-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <x-button-primary wire:loading.attr="disabled" type="submit" class="max-w-[200px] w-full flex gap-3">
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
