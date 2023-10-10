@props(['user'])

<div class="flex items-end justify-between">
    <x-mixed.page-title>
        {{ __($user->username) }}
    </x-mixed.page-title>

    <nav class="flex gap-8">
        <a wire:navigate href="{{ route('user.profile', ['username' => $user->username]) }}" class="{{ Route::is('user.profile') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Home</a>
        <a wire:navigate href="{{ route('user.profile.follower', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.follower') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Followers</a>
        <a wire:navigate href="{{ route('user.profile.following', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.following') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Following</a>

        @if (auth()->user()->is($user))
            <a wire:navigate href="{{ route('user.profile.purchase', ['username' => $user->username]) }}" class="{{ Route::is('user.profile.purchase') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Purchase</a>
            <a wire:navigate href="{{ route('profile.show') }}" class="{{ Route::is('profile.show') ? 'border-b-4 border-cyan-500' : 'text-slate-500' }}">Settings</a>
        @endif
    </nav>
</div>
