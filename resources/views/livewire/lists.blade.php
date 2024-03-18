<div>
    <section class="max-w-7xl mx-auto pt-6 pb-0">
        @if (Route::is('lists.explore') && \App\Helpers\Helper::IsDemoMode())
        <x-demo-card />
        @endif

        <x-mixed.page-title>
            <div class="flex gap-5 flex-col-reverse sm:gap-7 justify-between flex-col sm:flex-row sm:items-center">
                @if (Route::is('lists.explore.tags'))
                    <header class="flex gap-5 items-center">
                        <div class="flex items-center text-accent-700 dark:text-accent-300">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="27" fill="currentColor"><path d="M6 6v2h2V6H6zm0-2h2V1a1 1 0 1 1 2 0v3h3a1 1 0 0 1 0 2h-3v2h3a1 1 0 0 1 0 2h-3v3a1 1 0 0 1-2 0v-3H6v3a1 1 0 0 1-2 0v-3H1a1 1 0 1 1 0-2h3V6H1a1 1 0 1 1 0-2h3V1a1 1 0 1 1 2 0v3z"></path></svg>
                            <span>{{ __($title) }}</span>
                        </div>
                        <livewire:user.save-tags-button :tags="$tags" />
                    </header>
                @else
                    {{ __($title) }}
                @endif

                <div>
                    <label class="flex gap-3 items-center">
                        <svg class="text-main-400 dark:text-main-600" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="20" fill="currentColor"><path d="M9 12V1a1 1 0 1 1 2 0v11h1a1 1 0 0 1 0 2h-1v1a1 1 0 0 1-2 0v-1H8a1 1 0 0 1 0-2h1zm7-10V1a1 1 0 0 1 2 0v1h1a1 1 0 0 1 0 2h-1v11a1 1 0 0 1-2 0V4h-1a1 1 0 0 1 0-2h1zM4 5h1a1 1 0 1 1 0 2H4v8a1 1 0 0 1-2 0V7H1a1 1 0 1 1 0-2h1V1a1 1 0 1 1 2 0v4z"></path></svg>
                        <x-select wire:model="filter" wire:change="define_title" class="rounded-xl">
                            <option value="newest">{{ __('Newest') }}</option>
                            <option value="latest_used">{{ __('Latest used') }}</option>
                            <option value="most_favorite">{{ __('Most Favorite') }}</option>
                        </x-select>
                    </label>
                </div>
            </div>
        </x-mixed.page-title>
    </section>

    <div class="py-5 lg:py-10">
        @if ($prompts->isNotEmpty())
            <x-mixed.prompts-list :prompts="$prompts" />
            <div class="mt-7">
                {{ $prompts->links() }}
            </div>
        @else
            <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
                <x-placeholder-data class="text-main-300 dark:text-main-700 w-full sm:w-96" />
                <h3 class="text-lg sm:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
            </div>
        @endif
    </div>
</div>
