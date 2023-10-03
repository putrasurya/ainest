@props(['user'])

<div class="flex items-end justify-between">
    <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
        {{ __($user->name) }}
    </h2>

    <nav class="flex gap-8">
        <a wire:navigate href="{{ route('user.profile', ['username' => $user->username]) }}" class="{{ Route::is('user.profile') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Home</a>
        <a wire:navigate href="{{ route('user.profile.follower', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.follower') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Followers</a>
        <a wire:navigate href="{{ route('user.profile.following', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.following') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Following</a>

        @if (auth()->user()->is($user))
            <a wire:navigate href="{{ route('profile.show') }}" class="{{ Route::is('profile.show') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Settings</a>
        @endif
    </nav>
</div>
