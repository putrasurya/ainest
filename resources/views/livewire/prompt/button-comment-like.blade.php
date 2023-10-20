<button wire:click="toggle_like" class="text-sm text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 {{ $is_liking ? 'font-medium text-blue-500' : '' }}">
    @if ($likes > 0)
        <span>{{ $likes }}</span>
    @endif
    <span>Like</span>
</button>
