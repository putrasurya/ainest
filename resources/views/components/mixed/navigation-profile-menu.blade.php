@props(['user'])

<div x-data="{ open: false }" x-cloak class="flex items-center flex-wrap md:items-end justify-between gap-2 md:gap-5">
    <x-mixed.page-title>
        {{ __('User Profile') }}
    </x-mixed.page-title>

    <section class="">
        <button @click="open = !open" class="md:hidden">
            <svg x-show="!open" class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="32" fill="currentColor"><path d="M1 0h5a1 1 0 1 1 0 2H1a1 1 0 1 1 0-2zm7 8h5a1 1 0 0 1 0 2H8a1 1 0 1 1 0-2zM1 4h12a1 1 0 0 1 0 2H1a1 1 0 1 1 0-2z"></path></svg>
            <svg x-show="open" class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="32" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
        </button>
        <nav class="flex md:gap-5 lg:gap-8 hidden md:flex">
            <a wire:navigate href="{{ route('user.profile', ['username' => $user->username]) }}" class="{{ Route::is('user.profile') ? 'border-b-4 border-accent-500' : 'text-main-500' }}">{{ __('Home') }}</a>
            <a wire:navigate href="{{ route('user.profile.follower', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.follower') ? 'border-b-4 border-accent-500' : 'text-main-500' }}">{{ __('Followers') }}</a>
            <a wire:navigate href="{{ route('user.profile.following', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.following') ? 'border-b-4 border-accent-500' : 'text-main-500' }}">{{ __('Following') }}</a>

            @if (auth()->user()->is($user))
                <a wire:navigate href="{{ route('user.profile.purchase', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.purchase') ? 'border-b-4 border-accent-500' : 'text-main-500' }}">{{ __('Purchase') }}</a>
                <a wire:navigate href="{{ route('profile.show') }}" class="{{ Route::is('profile.show') ? 'border-b-4 border-accent-500' : 'text-main-500' }}">{{ __('Settings') }}</a>
            @endif
        </nav>
    </section>

    {{-- Responsive menu --}}
    <section x-show="open" class="basis-full">
        <nav class="md:hidden flex flex-col bg-main-50 dark:bg-main-950 rounded-xl overflow-hidden">
            <a wire:navigate href="{{ route('user.profile', ['username' => $user->username]) }}" class="{{ Route::is('user.profile') ? 'bg-accent-500 text-white border-b-accent-500' : 'text-main-500' }} py-2 px-4 border-b border-b-main-200 dark:border-b-main-800 last:border-b-0">{{ __('Home') }}</a>
            <a wire:navigate href="{{ route('user.profile.follower', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.follower') ? 'bg-accent-500 text-white border-b-accent-500' : 'text-main-500' }} py-2 px-4 border-b border-b-main-200 dark:border-b-main-800 last:border-b-0">{{ __('Followers') }}</a>
            <a wire:navigate href="{{ route('user.profile.following', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.following') ? 'bg-accent-500 text-white border-b-accent-500' : 'text-main-500' }} py-2 px-4 border-b border-b-main-200 dark:border-b-main-800 last:border-b-0">{{ __('Following') }}</a>

            @if (auth()->user()->is($user))
                <a wire:navigate href="{{ route('user.profile.purchase', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.purchase') ? 'bg-accent-500 text-white border-b-accent-500' : 'text-main-500' }} py-2 px-4 border-b border-b-main-200 dark:border-b-main-800 last:border-b-0">{{ __('Purchase') }}</a>
                <a wire:navigate href="{{ route('profile.show') }}" class="{{ Route::is('profile.show') ? 'bg-accent-500 text-white border-b-accent-500' : 'text-main-500' }} py-2 px-4 border-b border-b-main-200 dark:border-b-main-800 last:border-b-0">{{ __('Settings') }}</a>
            @endif
        </nav>
    </section>
</div>
