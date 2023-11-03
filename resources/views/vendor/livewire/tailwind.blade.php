<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
            <div class="flex justify-between flex-1 sm:hidden">
                <span>
                    @if ($paginator->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 cursor-default leading-5 rounded-lg select-none">
                            {!! __('pagination.previous') !!}
                        </span>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.before" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 leading-5 rounded-lg hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-500 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                            {!! __('pagination.previous') !!}
                        </button>
                    @endif
                </span>

                <span>
                    @if ($paginator->hasMorePages())
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.before" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 leading-5 rounded-lg hover:text-main-500 focus:outline-none focus:shadow-outline-accent focus:border-accent-500 active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150">
                            {!! __('pagination.next') !!}
                        </button>
                    @else
                        <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 cursor-default leading-5 rounded-lg select-none">
                            {!! __('pagination.next') !!}
                        </span>
                    @endif
                </span>
            </div>

            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-main-500 leading-5">
                        <span>{!! __('Showing') !!}</span>
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        <span>{!! __('to') !!}</span>
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                        <span>{!! __('of') !!}</span>
                        <span class="font-medium">{{ $paginator->total() }}</span>
                        <span>{!! __('results') !!}</span>
                    </p>
                </div>

                <div>
                    <span class="relative z-0 inline-flex rounded-lg">
                        <span>
                            {{-- Previous Page Link --}}
                            @if ($paginator->onFirstPage())
                                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                                    <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 border-l-0 cursor-default rounded-l-lg leading-5" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="20" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
                                    </span>
                                </span>
                            @else
                                <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.after" rel="prev" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 border-l-0 rounded-l-lg leading-5 hover:text-main-400 dark:hover-text-600 focus:z-10 focus:outline-none focus:border-accent-500 focus:shadow-outline-accent active:bg-main-100 dark:active:bg-main-950 active:text-main-500 transition ease-in-out duration-150" aria-label="{{ __('pagination.previous') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="20" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
                                </button>
                            @endif
                        </span>

                        {{-- Pagination Elements --}}
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <span aria-disabled="true">
                                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 cursor-default leading-5 select-none">{{ $element }}</span>
                                </span>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                        @if ($page == $paginator->currentPage())
                                            <span aria-current="page">
                                                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-accent-500 border border-main-100 dark:border-main-950 border-t-0 border-b-0 cursor-default leading-5 select-none">{{ $page }}</span>
                                            </span>
                                        @else
                                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-main-700 dark:text-main-300 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 leading-5 hover:text-main-500 focus:z-10 focus:outline-none focus:shadow-outline-accent active:bg-main-100 dark:active:bg-main-950 active:text-main-700 dark:active:text-main-300 transition ease-in-out duration-150" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                                {{ $page }}
                                            </button>
                                        @endif
                                    </span>
                                @endforeach
                            @endif
                        @endforeach

                        <span>
                            {{-- Next Page Link --}}
                            @if ($paginator->hasMorePages())
                                <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.after" rel="next" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 border-r-0 rounded-r-lg leading-5 hover:text-main-400 dark:hover-text-600 focus:z-10 focus:outline-none focus:border-accent-500 focus:shadow-outline-accent active:bg-main-100 dark:active:bg-main-950 active:text-main-500 transition ease-in-out duration-150" aria-label="{{ __('pagination.next') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="20" fill="currentColor"><path d="M10.586 5.657l-3.95-3.95A1 1 0 0 1 8.05.293l5.657 5.657a.997.997 0 0 1 0 1.414L8.05 13.021a1 1 0 1 1-1.414-1.414l3.95-3.95H1a1 1 0 1 1 0-2h9.586z"></path></svg>
                                </button>
                            @else
                                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                                    <span class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-main-500 bg-white dark:bg-main-900 border border-main-100 dark:border-main-950 border-t-0 border-b-0 border-r-0 cursor-default rounded-r-lg leading-5" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="20" fill="currentColor"><path d="M10.586 5.657l-3.95-3.95A1 1 0 0 1 8.05.293l5.657 5.657a.997.997 0 0 1 0 1.414L8.05 13.021a1 1 0 1 1-1.414-1.414l3.95-3.95H1a1 1 0 1 1 0-2h9.586z"></path></svg>
                                    </span>
                                </span>
                            @endif
                        </span>
                    </span>
                </div>
            </div>
        </nav>
    @endif
</div>
