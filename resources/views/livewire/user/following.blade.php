<div class="gap-5">
    <h2 class="text-slate-500 text-lg mb-4">Followings</h2>

    <div class="bg-slate-50 rounded-xl">
        @foreach ($user->followings as $following)
            <section class="flex gap-4 p-3 items-center border-b-2 border-b-slate-200 last:border-b-0">
                <div class="flex gap-4 items-center w-full flex-grow">
                    <figure class="inline-block w-12 h-12 rounded-full overflow-hidden shadow-sm">
                        <img src="{{ $following->profile_photo_url }}" alt="{{ $following->name }}" class="w-full" />
                    </figure>
                    <div class="flex-grow">
                        <span class="text-sm text-slate-400">{{ '@'.$following->username }}</span>
                        <p class="whitespace-nowrap flex gap-4 items-end">{{ $following->name }}</p>
                    </div>
                </div>
                <livewire:user.follow-button :user="$following" />
            </section>
        @endforeach
    </div>

</div>
