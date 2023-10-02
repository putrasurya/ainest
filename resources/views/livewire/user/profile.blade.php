<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('User Profile') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-6 px-7 gap-7 py-10">
        <section class="col-span-2">
            <a href="/u/{{ $user->username }}" class="flex gap-4 items-end" wire:navigate>
                <figure class="inline-block w-16 h-16 rounded-full overflow-hidden shadow-sm">
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full" />
                </figure>
                <div class="flex-grow">
                    <span class="text-slate-600">{{ '@'.$user->username }}</span>
                    <p class="font-semibold whitespace-nowrap">{{ $user->name }}</p>
                </div>
            </a>
            <x-button-secondary size="sm" class="bg-slate-300 hover:bg-slate-400 mt-4 w-full">Follow</x-button-secondary>
            <p class="mt-4 text-slate-700">software engineer by day, software engineer by night. Building teams and creating products since 2005. Mostly working with Flutter, Go, and TypeScript.</p>
            <span class="text-slate-600 flex gap-2 mt-3">
                <a href="/u/{{ $user->username }}/follower" class="flex gap-1" wire:navigate>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -1.5 24 24" width="15" fill="currentColor"><path d="M3.534 11.07a1 1 0 1 1 .733 1.86A3.579 3.579 0 0 0 2 16.26V18a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1.647a3.658 3.658 0 0 0-2.356-3.419 1 1 0 1 1 .712-1.868A5.658 5.658 0 0 1 14 16.353V18a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3v-1.74a5.579 5.579 0 0 1 3.534-5.19zM7 1a4 4 0 0 1 4 4v2a4 4 0 1 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v2a2 2 0 1 0 4 0V5a2 2 0 0 0-2-2zm9 17a1 1 0 0 1 0-2h1a1 1 0 0 0 1-1v-1.838a3.387 3.387 0 0 0-2.316-3.213 1 1 0 1 1 .632-1.898A5.387 5.387 0 0 1 20 15.162V17a3 3 0 0 1-3 3h-1zM13 2a1 1 0 0 1 0-2 4 4 0 0 1 4 4v2a4 4 0 0 1-4 4 1 1 0 0 1 0-2 2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"></path></svg>
                    <span><strong>{{ $user->followers()->count() }}</strong> Follower</span>
                </a>
                <span>•</span>
                <a href="/u/{{ $user->username }}/following" wire:navigate><strong>{{ $user->followings()->count() }}</strong> following</a>
            </span>
        </section>

        <section class="pb-10 col-span-4">
            @if ($is_page_index)
                <div class="grid grid-cols-3 gap-5 items-stretch">
                    <h2 class="text-lg col-span-3">Putra's Prompts</h2>

                    @foreach(auth()->user()->prompts as $prompt)
                        <livewire:prompt.card :prompt="$prompt" class="col-span-1" />
                    @endforeach
                </div>
            @endif

            @if ($is_page_follower)
                <livewire:user.follower :user="$user" />
            @endif

            @if ($is_page_following)
                <livewire:user.following :user="$user" />
            @endif
        </section>
    </div>
</div>
