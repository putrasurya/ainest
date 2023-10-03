<div>
    <x-slot name="header">
        <div class="flex items-end justify-between">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ __('Using Prompt') }}
            </h2>

            <nav class="flex gap-8">
                <a wire:navigate href="{{ route('prompt.page', ['id' => $prompt->id]) }}" class="{{ $is_page_index ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Use Prompt</a>
                <a wire:navigate href="{{ route('prompt.page.history', ['id' => $prompt->id]) }}" class="{{ $is_page_history || $is_page_result ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">History</a>
                <a wire:navigate href="{{ route('prompt.page.discussion', ['id' => $prompt->id]) }}" class="{{ $is_page_discussion ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Discussion</a>
            </nav>
        </div>
    </x-slot>

    <div class="grid grid-cols-7 px-6 py-10 gap-7">
        <div class="col-span-3">
            <livewire:prompt.card :prompt="$prompt" :detail="true" />
        </div>

        <div class="col-span-4">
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
                <livewire:prompt.prompt-discussion :prompt="$prompt" :author="$prompt->user" />
            @endif
        </div>
    </div>
</div>
