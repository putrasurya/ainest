<div class="flex overflow-hidden flex-col flex-wrap rounded-2xl relative bg-white dark:bg-main-900 {{ $detail ? 'p-3' : 'hover:ring-accent-500 hover:ring-2' }} {{ $class }}">
    <div class="flex gap-2">
        @if (\App\Enums\AiTypeEnum::Text === $prompt->ai_type)
            <svg class="text-accent-500 mt-2 top-0 ltr:left-2.5 rtl:right-2.5 relative" xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="20" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
        @elseif (\App\Enums\AiTypeEnum::Image === $prompt->ai_type)
            <svg class="text-accent-500 mt-2 top-0 ltr:left-2.5 rtl:right-2.5 relative" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="20" fill="currentColor"><path d="M18 8.503V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3.504l4.39-7.322a3 3 0 0 1 4.69-.582L18 8.503zm0 2.823l-3.828-3.814a1 1 0 0 0-1.563.195L8.836 14H17a1 1 0 0 0 1-1v-1.674zM3 0h14a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm3 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
        @elseif (\App\Enums\AiTypeEnum::Chat === $prompt->ai_type)
            <svg class="text-accent-500 mt-2 top-0 ltr:left-2.5 rtl:right-2.5 relative" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
        @endif

        <x-pill class="mt-2 top-0 ltr:left-2 rtl:right-2">
            {{ $prompt->ai_type }}
        </x-pill>

        @if (true === $prompt->is_private)
            <x-pill class="mt-2 top-0 ltr:left-2 rtl:right-2">
                {{ __('private') }}
            </x-pill>
        @endif

        @if (true === $prompt->is_featured)
            <x-pill class="mt-2 top-0 ltr:left-2 rtl:right-2">
                {{ __('featured') }}
            </x-pill>
        @endif
    </div>

    <section class="self-start flex flex-col w-full">
        <div class="flex justify-between items-center px-3 pt-3 self-start w-full">
            @if ($detail)
                <div href="{{ route('user.profile', ['username' => $prompt->author->username]) }}" class="flex gap-3.5 items-center flex-grow">
                    <a wire:navigate href="{{ route('user.profile', ['username' => $prompt->author->username]) }}" class="flex gap-2 items-centerß group">
                        <figure class="rounded-full overflow-hidden inline-block h-14 w-14"><img alt="{{ __('profile photo') }}" class="w-full h-full object-cover" src="{{ $prompt->author->profile_photo_url }}" /></figure>
                    </a>
                    <div class="flex flex-col gap-2 flex-grow">
                        <a wire:navigate href="{{ route('user.profile', ['username' => $prompt->author->username]) }}" class="flex gap-2 items-center group">
                            <span class="block group-hover:text-accent-400 dark:group-hover:text-accent-600 font-medium">{{ $prompt->author->username }}</span>
                        </a>
                        <livewire:user.follow-button :user="$prompt->author" size="xs" class="px-3" />
                    </div>
                </div>
            @endif

            @if (!$detail)
                <div class="flex justify-between w-full items-start">
                    <a wire:navigate href="{{ route('user.profile', ['username' => $prompt->author->username]) }}" class="flex gap-2 items-center group flex-grow">
                        <figure class="rounded-full overflow-hidden inline-block h-7 w-7"><img alt="{{ __('profile photo') }}" class="w-full h-full object-cover" src="{{ $prompt->author->profile_photo_url }}" /></figure>
                        <span class="text-sm text-main-400 dark:text-main-600 group-hover:text-accent-400 dark:group-hover:text-accent-600 group-hover:font-medium">{{ $prompt->author->username }}</span>
                    </a>

                    @if (Auth::user()->is($prompt->author))
                        <a wire:navigate href="{{ route('prompt.update', ['id' => $prompt->id]) }}" class="text-main-500 hover:text-accent-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="20" fill="currentColor"><path d="M5.72 14.456l1.761-.508 10.603-10.73a.456.456 0 0 0-.003-.64l-.635-.642a.443.443 0 0 0-.632-.003L6.239 12.635l-.52 1.82zM18.703.664l.635.643c.876.887.884 2.318.016 3.196L8.428 15.561l-3.764 1.084a.901.901 0 0 1-1.11-.623.915.915 0 0 1-.002-.506l1.095-3.84L15.544.647a2.215 2.215 0 0 1 3.159.016zM7.184 1.817c.496 0 .898.407.898.909a.903.903 0 0 1-.898.909H3.592c-.992 0-1.796.814-1.796 1.817v10.906c0 1.004.804 1.818 1.796 1.818h10.776c.992 0 1.797-.814 1.797-1.818v-3.635c0-.502.402-.909.898-.909s.898.407.898.91v3.634c0 2.008-1.609 3.636-3.593 3.636H3.592C1.608 19.994 0 18.366 0 16.358V5.452c0-2.007 1.608-3.635 3.592-3.635h3.592z"></path></svg>
                        </a>
                    @endif
                </div>
            @endif

            @if($detail)
                <div class="flex flex-col gap-5 items-end">
                    <livewire:prompt.button-favorite :prompt="$prompt" :count="$prompt->prompt_favorite_count" size="28" />

                    @if (Auth::user()->is($prompt->author))
                        <a wire:navigate href="{{ route('prompt.update', ['id' => $prompt->id]) }}" class="text-main-500 hover:text-accent-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="25" fill="currentColor"><path d="M5.72 14.456l1.761-.508 10.603-10.73a.456.456 0 0 0-.003-.64l-.635-.642a.443.443 0 0 0-.632-.003L6.239 12.635l-.52 1.82zM18.703.664l.635.643c.876.887.884 2.318.016 3.196L8.428 15.561l-3.764 1.084a.901.901 0 0 1-1.11-.623.915.915 0 0 1-.002-.506l1.095-3.84L15.544.647a2.215 2.215 0 0 1 3.159.016zM7.184 1.817c.496 0 .898.407.898.909a.903.903 0 0 1-.898.909H3.592c-.992 0-1.796.814-1.796 1.817v10.906c0 1.004.804 1.818 1.796 1.818h10.776c.992 0 1.797-.814 1.797-1.818v-3.635c0-.502.402-.909.898-.909s.898.407.898.91v3.634c0 2.008-1.609 3.636-3.593 3.636H3.592C1.608 19.994 0 18.366 0 16.358V5.452c0-2.007 1.608-3.635 3.592-3.635h3.592z"></path></svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @if (!$detail)
        <a wire:navigate href="{{ route('prompt.page', ['id' => $prompt->id]) }}" class="px-3 py-2 w-full group grow flex flex-col justify-between sm:h-[8rem]">
            <h4 class="mt-1 leading-5 text-main-600 dark:text-main-400 font-medium group-hover:text-accent-600 dark:group-hover:text-accent-500">
                <p class="line-clamp-3">{{ $prompt->title }}</p>
            </h4>

            <div class="pt-1.5 text-main-400 dark:text-main-600 text-sm">
                <p class="line-clamp-2">
                    {{ $prompt->tags_string_hash }}
                </p>
            </div>
        </a>
    @endif

    @if($detail)
        <div x-data="{ more: false }" x-cloak class="px-3 py-2 w-full">
            <h4 class="leading-7 text-main-600 dark:text-main-400 font-medium text-lg mb-3 mt-3 block">{{ $prompt->title }}</h4>
            <div :class="more ? '' : 'line-clamp-3'" class="text-main-600 dark:text-main-400" id="prompt-description">
                {!! $prompt->description !!}
            </div>

            <div class="mb-3 cursor-pointer">
                <span x-show="!more" @click="more = true" class="inline-block whitespace-nowrap text-accent-500 flex gap-1 items-center">
                    <span>{{ __('show more') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="15" fill="currentColor"><path d="M10 11.828L6.464 8.293A1 1 0 0 0 5.05 9.707l4.243 4.243a.997.997 0 0 0 1.414 0l4.243-4.243a1 1 0 1 0-1.414-1.414L10 11.828zM10 20C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path></svg>
                </span>
                <span x-show="more" @click="more = false" class="inline-block whitespace-nowrap text-accent-500 flex gap-1 items-center">
                    <span>{{ __('show less') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="15" fill="currentColor"><path d="M10 9.172l3.536 3.535a1 1 0 0 0 1.414-1.414L10.707 7.05a1 1 0 0 0-1.414 0L5.05 11.293a1 1 0 0 0 1.414 1.414L10 9.172zM10 20C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path></svg>
                </span>
            </div>

            <time class="text-sm text-main-400 dark:text-main-600">
                <span>{{ $prompt->created_at_short }}</span>
                <span class="mx-1">•</span>
                <span>{{ $prompt->total_used_times }} {{ __('times used') }}</span>
            </time>
        </div>
    @endif

    <section class="self-end w-full">
        @if ($detail)
            <div class="px-3 pb-3 flex flex-col mt-2">
                @foreach ($prompt->tags as $tag)
                    <a wire:key="card-tag-{{ $tag->tag }}" wire:navigate href="{{ route('lists.explore.tags', ['tag' => $tag->tag]) }}" class="text-main-400 dark:text-main-600 hover:text-accent-500">#{{ $tag->tag }}</a>
                @endforeach
            </div>
        @endif

        @if (!$detail)
            <footer class="px-3 pb-3 flex justify-between items-end">
                <livewire:prompt.button-favorite :prompt="$prompt" :count="$prompt->prompt_favorite_count" size="24" />

                <time class="text-sm text-main-400 dark:text-main-600">
                    <span>{{ $prompt->total_used_times }} {{ __('used') }}</span>
                </time>
            </footer>
        @endif
    </section>

    <style>
        #prompt-description p:empty {
            display: block;
            height: 1rem;
        }
    </style>

    @if ($detail && Auth::user()->is_admin())
        <div class="my-3 py-1 px-3">
            @if (true === $prompt->is_featured)
                <x-button wire:click="unset_feature_ai">{{ __('Unset from Feature AI') }}</x-button>
            @else
                <x-button wire:click="set_feature_ai">{{ __('Set as Feature AI') }}</x-button>
            @endif
        </div>
    @endif
</div>

