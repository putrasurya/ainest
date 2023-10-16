<div class="gap-5 mt-3">
    <h2 class="text-slate-500 text-lg mb-4">Followers</h2>

    <div class="bg-slate-50 dark:bg-slate-900 rounded-xl">
        @if ($followers->isNotEmpty())
            @foreach ($followers as $follower)
                <x-mixed.user-card wire:key="{{ $follower->id }}" :user="$follower" />
            @endforeach
        @else
            <div class="flex flex-col text-slate-400 dark:text-slate-600 items-center justify-center">
                <x-placeholder-follower class="text-slate-300 dark:text-slate-700 w-full md:w-96" />
                <h3 class="text-base md:text-xl mt-2 sm:mt-5 mb-8">This user does not have any followers</h3>
            </div>
        @endif
    </div>

    <div class="mt-5">
        {{ $followers->links() }}
    </div>

</div>
