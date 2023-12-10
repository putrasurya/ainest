<div>
    @if (!Auth::user()->is($user))
        @if (Auth::user()->is_following($user))
            <x-button-primary size="{{ $size }}" wire:click="unfollow" class="{{ $class }}">{{ __('Following') }}</x-button-primary>
        @else
            <x-button-secondary size="{{ $size }}" wire:click="follow" class="{{ $class }}">{{ __('Follow') }}</x-button-secondary>
        @endif
    @endif
</div>
