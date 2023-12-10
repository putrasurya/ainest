<div class="gap-5 mt-3">
    <h2 class="text-main-500 text-lg mb-4">{{ __('Followings') }}</h2>

    <div class="bg-main-50 dark:bg-main-900 rounded-xl">
        @if ($followings->isNotEmpty())
            @foreach ($followings as $following)
                <x-mixed.user-card wire:key="following-{{ $following->id }}" :user="$following" />
            @endforeach
        @else
            <div class="flex flex-col text-main-400 dark:text-main-600 items-center justify-center">
                <x-placeholder-follower class="text-main-300 dark:text-main-700 w-full md:w-96" />
                <h3 class="text-base md:text-xl mt-2 sm:mt-5 mb-8">{{ __('This user does not have any followings') }}</h3>
            </div>
        @endif
    </div>

    <div class="mt-5">
        {{ $followings->links() }}
    </div>

</div>
