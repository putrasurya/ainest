<div class="gap-5">
    <h2 class="text-slate-500 text-lg mb-4">Followers</h2>

    <div class="bg-slate-50 rounded-xl">
        @foreach ($user->followers as $follower)
            <section class="flex gap-4 p-3 items-center border-b-2 border-b-slate-200 last:border-b-0">
                <div class="flex gap-4 items-center w-full flex-grow">
                    <figure class="inline-block w-12 h-12 rounded-full overflow-hidden shadow-sm">
                        <img src="{{ $follower->profile_photo_url }}" alt="{{ $follower->name }}" class="w-full" />
                    </figure>
                    <div class="flex-grow">
                        <span class="text-sm text-slate-400">{{ '@'.$follower->username }}</span>
                        <p class="whitespace-nowrap flex gap-4 items-end">{{ $follower->name }}</p>
                    </div>
                </div>
                <livewire:user.follow-button :user="$follower" />
            </section>
        @endforeach
    </div>

</div>
