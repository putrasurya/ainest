<div class="relative w-full">
    <label class="flex rounded-full w-full">
        <svg class="text-main-400 dark:text-main-600" xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="24" fill="currentColor"><path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12zm6.32-1.094l3.58 3.58a1 1 0 1 1-1.415 1.413l-3.58-3.58a8 8 0 1 1 1.414-1.414z"></path></svg>
        <input wire:model.live.debounce.250ms="search" wire:blur="cleanup" type="search" placeholder="{{ __('Search tags or AIs...') }}" class="bg-transparent outline-none grow border-0 placeholder-main-400 dark:placeholder-main-600 focus:ring-0" />
    </label>

    @if ($search !== "" && (isset($search_tags) && isset($search_prompts)))
        <section class="absolute top-full z-50 pt-3">
            <div class="bg-main-50 dark:bg-main-950 rounded-lg w-[300px] -ml-3 sm:-ml-0 sm:w-[400px] shadow shadow-lg p-3">
                <div role="navigation">
                    <strong class="block text-sm text-main-400 dark:text-main-600 tracking-wider uppercase pb-2">{{ __('Tags') }}</strong>

                    <nav class="flex flex-col gap-2 text-main-500">
                        @foreach ($search_tags as $tag)
                            <a wire:key="search-tag-{{ $tag->tag }}" wire:navigate href="{{ route('lists.explore.tags', ['tag' => $tag->tag]) }}" class="flex gap-1 items-center hover:text-accent-500 hover:font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M6 6v2h2V6H6zm0-2h2V1a1 1 0 1 1 2 0v3h3a1 1 0 0 1 0 2h-3v2h3a1 1 0 0 1 0 2h-3v3a1 1 0 0 1-2 0v-3H6v3a1 1 0 0 1-2 0v-3H1a1 1 0 1 1 0-2h3V6H1a1 1 0 1 1 0-2h3V1a1 1 0 1 1 2 0v3z"></path></svg>
                                {{ $tag->tag }}
                            </a>
                        @endforeach

                        @if (0 === $search_tags->count())
                            <em>{{ __('No result') }}</em>
                        @endif
                    </nav>
                </div>

                <div class="block my-3 h-0.5 bg-main-100 dark:bg-main-900 -ml-3 -mr-3"></div>

                <div role="navigation">
                    <strong class="block text-sm text-main-400 dark:text-main-600 tracking-wider uppercase pb-2">{{ __('AI') }}</strong>

                    <nav class="flex flex-col gap-2 text-main-500">
                        @foreach ($search_prompts as $prompt)
                            <a wire:key="search-prompt-{{ $prompt->id }}" wire:navigate href="{{ route('prompt.page', ['id' => $prompt->id]) }}" class="flex gap-1 items-center hover:text-accent-500 hover:font-medium">
                                {{ $prompt->title }}
                            </a>
                        @endforeach

                        @if (0 === $search_prompts->count())
                            <em>{{ __('No result') }}</em>
                        @endif
                    </nav>
                </div>
            </div>
        </section>
    @endif
</div>
