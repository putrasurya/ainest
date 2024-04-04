<button type='button' wire:target="toggle_bookmark" wire:loading.attr.delay="disabled" wire:click="toggle_bookmark()" class="text-md px-3 flex items-center gap-1 py-2 text-main-500 hover:text-yellow-600 dark:hover:text-yellow-400 disabled:opacity-50">
    @if ($bookmarked)
        <svg class="text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="20" fill="currentColor"><path d="M3 0h8a3 3 0 0 1 3 3v15a2 2 0 0 1-3.348 1.477L7.674 16.76a1 1 0 0 0-1.348 0l-2.978 2.717A2 2 0 0 1 0 18V3a3 3 0 0 1 3-3z"></path></svg>
    @else
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="20" fill="currentColor"><path d="M3 2a1 1 0 0 0-1 1v15l2.978-2.717a3 3 0 0 1 4.044 0L12 18V3a1 1 0 0 0-1-1H3zm0-2h8a3 3 0 0 1 3 3v15a2 2 0 0 1-3.348 1.477L7.674 16.76a1 1 0 0 0-1.348 0l-2.978 2.717A2 2 0 0 1 0 18V3a3 3 0 0 1 3-3z"></path></svg>
    @endif
</button>