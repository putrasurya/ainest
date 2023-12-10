<div>
    <x-slot name="header">
        <x-mixed.navigation-profile-menu :user="$user" />
    </x-slot>

    <div class="py-5 md:py-8 lg:py-10 flex flex-col">
        <section class="flex md:items-center gap-3 md:gap-20 flex-col md:flex-row">
            <div class="">
                <a wire:navigate href="{{ route('user.profile', ['username' => $user->username]) }}" class="flex gap-4 items-center" wire:navigate>
                    <figure class="inline-block w-16 h-16 rounded-full overflow-hidden shadow-sm">
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-16 h-16 object-cover" />
                    </figure>
                    <div class="flex-grow">
                        <p class="font-medium whitespace-nowrap">{{ $user->name }}</p>
                        <span class="text-main-600 dark:text-main-400">{{ '@'.$user->username }}</span>
                    </div>
                </a>
            </div>

            <div class="">
                @if (!Auth::user()->is($user))
                    <div class="rounded-md ring-2 ring-offset-2 ring-main-300 dark:ring-main-700 w-full">
                        <livewire:user.follow-button :user="$user" class="w-full" />
                    </div>
                @endif

                <span class="text-main-600 dark:text-main-400 flex gap-2 mt-3 justify-center">
                    <a wire:navigate href="{{ route('user.profile.follower', ['username' => $user->username]) }}" class="flex gap-1" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -1.5 24 24" width="15" fill="currentColor"><path d="M3.534 11.07a1 1 0 1 1 .733 1.86A3.579 3.579 0 0 0 2 16.26V18a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1.647a3.658 3.658 0 0 0-2.356-3.419 1 1 0 1 1 .712-1.868A5.658 5.658 0 0 1 14 16.353V18a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3v-1.74a5.579 5.579 0 0 1 3.534-5.19zM7 1a4 4 0 0 1 4 4v2a4 4 0 1 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v2a2 2 0 1 0 4 0V5a2 2 0 0 0-2-2zm9 17a1 1 0 0 1 0-2h1a1 1 0 0 0 1-1v-1.838a3.387 3.387 0 0 0-2.316-3.213 1 1 0 1 1 .632-1.898A5.387 5.387 0 0 1 20 15.162V17a3 3 0 0 1-3 3h-1zM13 2a1 1 0 0 1 0-2 4 4 0 0 1 4 4v2a4 4 0 0 1-4 4 1 1 0 0 1 0-2 2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"></path></svg>
                        <span><strong>{{ $user->followers()->count() }}</strong> {{ __('Follower') }}</span>
                    </a>
                    <span>•</span>
                    <a wire:navigate href="{{ route('user.profile.following', ['username' => $user->username]) }}" wire:navigate><strong>{{ $user->followings()->count() }}</strong> {{ __('following') }}</a>
                </span>
            </div>
        </section>

        <section class="pt-3 pb-10">
            @if ($is_page_index)
                <x-mixed.prompts-list :prompts="$user->prompts" class="mt-5" />
            @endif

            @if ($is_page_purchases)
                <div class="overflow-x-auto py-6 -mr-5 sm:-mr-6 md:-mr-0 -ml-5 sm:-ml-6 md:-ml-0">
                    <livewire:user.purchase-history :user="$user" />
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
