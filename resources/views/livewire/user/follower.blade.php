<div class="gap-5">
    <h2 class="text-slate-500 text-lg mb-4">Followers</h2>

    <div class="bg-slate-50 rounded-xl">
        @foreach ($followers as $follower)
            <x-mixed.user-card :user="$follower" />
        @endforeach
    </div>

    <div class="mt-5">
        {{ $followers->links() }}
    </div>

</div>
