<button type='button' wire:target="toggle_marked" wire:loading.attr.delay="disabled" wire:click="toggle_marked()" class="text-md px-3 flex items-center gap-1 py-2 text-main-500 hover:text-yellow-600 dark:hover:text-yellow-400 disabled:opacity-50">
    @if ($is_marked)
        <svg class="text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="20" fill="currentColor"><path d="M2 1h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H2v7a1 1 0 0 1-2 0V1a1 1 0 1 1 2 0z"></path></svg>
    @else
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="20" fill="currentColor"><path d="M2 1h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H2v7a1 1 0 0 1-2 0V1a1 1 0 1 1 2 0zm0 9h12V3H2v7z"></path></svg>
    @endif
</button>