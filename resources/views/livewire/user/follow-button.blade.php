<div>
    @if (auth()->user()->is_following($user))
        <x-button-primary wire:click="unfollow" size="sm" class="px-5">Unfollow</x-button-primary>
    @else
        <x-button-secondary wire:click="follow" size="sm" class="px-5">Follow</x-button-secondary>
    @endif
</div>
