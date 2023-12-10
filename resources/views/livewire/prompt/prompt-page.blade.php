<div>
    <x-slot name="header">
        <div class="flex items-end justify-between">
            <div class="hidden sm:block">
                <x-mixed.page-title>
                    {{ __('Using AI') }}
                </x-mixed.page-title>
            </div>

            <nav class="flex justify-between sm:justify-start w-full sm:w-auto sm:gap-8">
                <a wire:navigate href="{{ route('prompt.page', ['id' => $prompt->id]) }}" class="{{ $is_page_index ? 'border-b-4 border-accent-500' : 'text-main-500' }} truncate">{{ __('Use AI') }}</a>
                <a wire:navigate href="{{ route('prompt.page.history', ['id' => $prompt->id]) }}" class="{{ $is_page_history || $is_page_result ? 'border-b-4 border-accent-500' : 'text-main-500' }} truncate">{{ __('History') }}</a>
                <a wire:navigate href="{{ route('prompt.page.discussion', ['id' => $prompt->id]) }}" class="{{ $is_page_discussion ? 'border-b-4 border-accent-500' : 'text-main-500' }} truncate">{{ __('Discussion') }}</a>
            </nav>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-7 py-10 gap-7">
        <div class="col-span-1 md:col-span-3">
            <livewire:prompt.card :prompt="$prompt" :detail="true" />
        </div>

        <div class="col-span-1 md:col-span-4">
            @if ($is_page_index)
                <livewire:prompt.prompt-use :prompt="$prompt" />
            @endif

            @if ($is_page_result)
                <livewire:prompt.prompt-result :prompt="$prompt" :result_id="$result_id" />
            @endif

            @if ($is_page_history)
                <livewire:prompt.prompt-history :prompt="$prompt" />
            @endif

            @if ($is_page_discussion)
                <livewire:prompt.prompt-discussion :prompt="$prompt" :author="$prompt->author" />
            @endif
        </div>
    </div>
</div>
