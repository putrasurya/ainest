<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
            <span>
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-300 dark:bg-main-700 cursor-default leading-5 rounded-md select-none">
                        {!! __('pagination.previous') !!}
                    </span>
                @else
                    @if(method_exists($paginator,'getCursorName'))
                        {{-- // @todo: Remove `wire:key` once mutation observer has been fixed to detect parameter change for the `setPage()` method call --}}
                        <button type="button" dusk="previousPage" wire:key="cursor-{{ $paginator->getCursorName() }}-{{ $paginator->previousCursor()->encode() }}" wire:click="setPage('{{$paginator->previousCursor()->encode()}}','{{ $paginator->getCursorName() }}')" wire:loading.attr="disabled" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-300 dark:border-main-700 leading-5 rounded-md hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-300 dark:focus:border-accent-700 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                                {!! __('pagination.previous') !!}
                        </button>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-300 dark:border-main-700 leading-5 rounded-md hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-300 dark:focus:border-accent-700 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                                {!! __('pagination.previous') !!}
                        </button>
                    @endif
                @endif
            </span>

            <span>
                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    @if(method_exists($paginator,'getCursorName'))
                        {{-- // @todo: Remove `wire:key` once mutation observer has been fixed to detect parameter change for the `setPage()` method call --}}
                        <button type="button" dusk="nextPage" wire:key="cursor-{{ $paginator->getCursorName() }}-{{ $paginator->nextCursor()->encode() }}" wire:click="setPage('{{$paginator->nextCursor()->encode()}}','{{ $paginator->getCursorName() }}')" wire:loading.attr="disabled" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-300 dark:border-main-700 leading-5 rounded-md hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-300 dark:focus:border-accent-700 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                                {!! __('pagination.next') !!}
                        </button>
                    @else
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-300 dark:border-main-700 leading-5 rounded-md hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-300 dark:focus:border-accent-700 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                                {!! __('pagination.next') !!}
                        </button>
                    @endif
                @else
                    <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-300 dark:border-main-700 cursor-default leading-5 rounded-md select-none">
                        {!! __('pagination.next') !!}
                    </span>
                @endif
            </span>
        </nav>
    @endif
</div>
