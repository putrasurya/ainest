@php
    $ul_class = '';
    $li_class = '';

    if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image) {
        $ul_class = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2';
        $li_class = 'col-span-1';
    }
@endphp

<div>
    @if ($histories->isNotEmpty())
        <ul class="{{ $ul_class }}">
            @foreach ($histories as $history)
                <li wire:key="history-{{ $history->id }}" class="{{ $li_class }}">
                    <a wire:navigate href="{{ route('prompt.page.result', ['id' => $prompt->id, 'result_id' => $history->id]) }}" class="flex items-center justify-between hover:bg-white dark:hover:bg-main-900 py-2 px-2 rounded-lg">
                        @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
                            <img class="object-cover rounded-md" src="{{ $history->result }}" alt="{{ $prompt->title }}" loading="lazy">
                        @else
                            <span class="flex items-center gap-1">
                                <svg class="hidden sm:block" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M11 9h4a1 1 0 0 1 0 2h-5a1 1 0 0 1-1-1V4a1 1 0 1 1 2 0v5zm-1 11C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"></path></svg>
                                <span class="whitespace-nowrap">{{ $history->created_at_long }}</span>
                            </span>
                            @if ($history->marked)
                                <span class="flex-grow h-0.5 border border-main-300 dark:border-main-700 border-dashed mx-3 relative"></span>
                                <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="18" fill="currentColor"><path d="M2 1h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H2v7a1 1 0 0 1-2 0V1a1 1 0 1 1 2 0z"></path></svg>
                            @endif
                            <span class="flex-grow h-0.5 border border-main-300 dark:border-main-700 border-dashed mx-3 relative"></span>
                            <span class="whitespace-nowrap">{{ $history->total_tokens }} {{ __('tokens used') }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="pt-5">
            {{ $histories->links() }}
        </div>
    @else
        <div class="flex flex-col text-center text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-history class="text-main-300 dark:text-main-700 w-full sm:w-96" />
            <h3 class="hidden sm:block md:text-lg lg:text-xl mt-5">{{ __('You have no record') }}</h3>
            <h3 class="sm:hidden md:text-lg lg:text-xl mt-5">{{ __('You have no record') }}</h3>
            <p class="text-sm sm:text-base mt-2">{{ __('Please try to use it first') }}</p>
        </div>
    @endif
</div>
