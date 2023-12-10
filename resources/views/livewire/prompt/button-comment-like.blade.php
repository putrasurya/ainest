<button wire:click="toggle_like" class="text-sm text-main-500 hover:text-main-800 dark:hover:text-main-200 {{ $is_liking ? 'font-medium text-blue-500' : '' }}">
    @if ($likes > 0)
        <span>{{ $likes }}</span>
    @endif
    <span>{{ __('Like') }}</span>
</button>
