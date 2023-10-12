<div class="gap-5 mt-3">
    <h2 class="text-slate-500 text-lg mb-4">Followings</h2>

    <div class="bg-slate-50 rounded-xl">
        @if ($followings->isNotEmpty())
            @foreach ($followings as $following)
                <x-mixed.user-card wire:key="{{ $following->id }}" :user="$following" />
            @endforeach
        @else
            <div class="flex flex-col text-slate-400 items-center justify-center">
                <x-placeholder-follower class="text-slate-300 w-full md:w-96" />
                <h3 class="text-base md:text-xl mt-2 sm:mt-5 mb-8">This user does not have any followings</h3>
            </div>
        @endif
    </div>

    <div class="mt-5">
        {{ $followings->links() }}
    </div>

</div>
