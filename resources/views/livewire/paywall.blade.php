<div class="static">
    @if ($this->show_paywall && $this->pricing_exists)
        <div class="fixed w-screen h-screen inset-0 z-50 flex min-h-screen justify-center items-center px-10">
            <section class="relative w-full sm:max-w-xl text-center z-50 text-main-700 dark:text-main-300 bg-main-200 dark:bg-main-900 rounded-2xl shadow-2xl py-7 px-10 pb-8">
                <button wire:click="closing_paywall" class="absolute top-3 right-3 hover:text-main-600 dark:hover:text-main-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="35" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                </button>

                <h1 class="text-lg flex items-center gap-2 text-main-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="28" fill="currentColor"><path d="M9 13v-2a3 3 0 1 1 0-6V4a1 1 0 1 1 2 0v1h.022A2.978 2.978 0 0 1 14 7.978a1 1 0 0 1-2 0A.978.978 0 0 0 11.022 7H11v2a3 3 0 0 1 0 6v1a1 1 0 0 1-2 0v-1h-.051A2.949 2.949 0 0 1 6 12.051a1 1 0 1 1 2 0 .95.95 0 0 0 .949.949H9zm2 0a1 1 0 0 0 0-2v2zM9 7a1 1 0 1 0 0 2V7zm1 13C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"></path></svg>
                    {{ __('Buy Token') }}
                </h1>

                <x-scrollable>
                    <x-table cols="6" extra-class-header="mt-5">
                        <x-slot:header>
                            <span class="px-2 col-span-3 text-left">{{ __('Token') }}</span>
                            <span class="px-2 col-span-2 text-right">{{ __('Price') }}</span>
                            <span class="px-2 col-span-1 text-right"></span>
                        </x-slot:header>

                        @foreach ($tokens as $token)
                            <x-table-row cols="6" wire:key="paywall-token-price-{{ $token->id }}">
                                <div class="px-2 col-span-3 text-left {{ $token->highlight ? 'font-medium text-accent-500':'' }}">{{ $token->token_formatted }}</div>
                                <div class="px-2 col-span-2 text-right {{ $token->highlight ? 'font-medium text-accent-500':'' }}">
                                    @if (!is_null($token->discount_price))
                                        <span class="line-through text-main-400 dark:text-main-600">{{ $token->price_origin_formatted }}</span>
                                        {{ $token->price_discount_formatted }}
                                    @else
                                        {{ $token->price_origin_formatted }}
                                    @endif
                                </div>
                                <div class="px-2 col-span-1 text-right">
                                    @if ($token->highlight)
                                        <x-button-primary wire:click="purchase({{ $token->id }})" size="xs" class="px-2">{{ __('Buy') }}</x-button-primary>
                                    @else
                                        <x-button-secondary wire:click="purchase({{ $token->id }})" size="xs" class="px-2">{{ __('Buy') }}</x-button-secondary>
                                    @endif
                                </div>
                            </x-table-row>
                        @endforeach
                    </x-table>
                </x-scrollable>

                <p class="mt-5 text-left text-sm text-main-400 dark:text-main-600 px-4 py-2 rounded-lg border border-main-300 dark:border-main-700">
                    {{ __('Just like we read word by word, AI reads token by token. It\'s the \'fuel\' because the AI\'s operations like answering queries or generating text are charged based on the number of tokens used.') }}
                    <a class="underline" target="_blank" href="https://help.openai.com/en/articles/4936856-what-are-tokens-and-how-to-count-them">{{ __('For More Information') }}</a>
                </p>
            </section>

            <div class="fixed inset-0 z-10 bg-main-500 opacity-50"></div>
        </div>
    @endif
</div>
