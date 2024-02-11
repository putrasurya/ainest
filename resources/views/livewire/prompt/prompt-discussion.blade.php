<div>
    <section class="flex flex-col gap-1 mb-7">
        <x-editor-small wire:model="form.comment" placeholder="{{ __('What is in your mind?') }}" class="bg-white dark:bg-main-950 rounded-lg">
            <x-slot name="buttons">
                <x-button-primary wire:click="post_comment" size="sm" class="sm:px-6">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M16.907 4.44l-7.655 7.655c.227.325.42.676.575 1.048l1.91 4.599 5.17-13.303zm-9.002 6.308l7.656-7.656-13.303 5.17 4.599 1.911a5.51 5.51 0 0 1 1.048.575zm11.618-7.862l-6.027 15.506c-.38.98-1.477 1.483-2.449 1.124a1.831 1.831 0 0 1-1.057-1.017L8.08 13.9a3.662 3.662 0 0 0-1.98-1.98l-4.6-1.91C.546 9.613.11 8.51.528 7.544a1.95 1.95 0 0 1 1.08-1.04L17.114.475a1.852 1.852 0 0 1 2.41 2.41z"></path></svg>
                </x-button-primary>
            </x-slot>
        </x-editor-small>
        <div class="text-right">
            <x-input-error for="form.comment" />
        </div>
    </section>

    @if ($discussions->isNotEmpty())
        <section class="flex flex-col gap-5">
            <div class="flex flex-col bg-white dark:bg-main-900 rounded-xl">
                @foreach($discussions as $discussion)
                    <livewire:prompt.prompt-comment wire:key="discussion-{{ $discussion->id }}" :comment="$discussion" :author="$author" />
                @endforeach
            </div>
            <div>
                {{ $discussions->links() }}
            </div>
        </section>
    @else
        <div class="flex flex-col text-center text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-discussion class="text-main-300 dark:text-main-700 w-full sm:w-96" />
            <h3 class="hidden sm:block md:text-lg lg:text-xl mt-5">{{ __('There is no ongoing discussion here to view') }}</h3>
            <h3 class="sm:hidden md:text-lg lg:text-xl mt-5">{{ __('There is no ongoing discussion') }}</h3>
            <p class="text-sm sm:text-base mt-2">{{ __('or you can initiate the discussion yourself') }}</p>
        </div>
    @endif

</div>
