<button wire:click="toggle_like" class="text-sm text-slate-500 hover:text-slate-800 {{ $is_liking ? 'font-semibold text-blue-500' : '' }}">
    @if ($likes > 0)
        <span>{{ $likes }}</span>
    @endif
    <span>Like</span>
</button>
