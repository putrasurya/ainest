<div class="gap-5 mt-3">
    <h2 class="text-main-500 text-lg mb-4">{{ __('Followers') }}</h2>

    <div class="bg-main-50 dark:bg-main-900 rounded-xl">
        @if ($followers->isNotEmpty())
            @foreach ($followers as $follower)
                <x-mixed.user-card wire:key="follower-{{ $follower->id }}" :user="$follower" />
            @endforeach
        @else
            <div class="flex flex-col text-main-400 dark:text-main-600 items-center justify-center">
                <x-placeholder-follower class="text-main-300 dark:text-main-700 w-full md:w-96" />
                <h3 class="text-base md:text-xl mt-2 sm:mt-5 mb-8">{{ __('This user does not have any followers') }}</h3>
            </div>
        @endif
    </div>

    <div class="mt-5">
        {{ $followers->links() }}
    </div>

</div>
