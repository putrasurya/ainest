<div class="gap-5">
    <h2 class="text-slate-500 text-lg mb-4">Followings</h2>

    <div class="bg-slate-50 rounded-xl">
        @foreach ($followings as $following)
            <x-mixed.user-card :user="$following" />
        @endforeach
    </div>

    <div class="mt-5">
        {{ $followings->links() }}
    </div>

</div>
