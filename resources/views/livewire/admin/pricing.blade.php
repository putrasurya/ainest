<div class="py-3 pb-7 max-w-2xl">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <x-mixed.page-title>{{ __('Token Pricing') }}</x-mixed.page-title>
            <x-button-secondary button-type="anchor" href="{{ route('admin.pricing.add') }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4.5 -4.5 24 24" width="22" fill="currentColor"><path d="M8.9 6.9v-5a1 1 0 1 0-2 0v5h-5a1 1 0 1 0 0 2h5v5a1 1 0 1 0 2 0v-5h5a1 1 0 1 0 0-2h-5z"></path></svg>
                <span>{{ __('Add New Price') }}</span>
            </x-button-secondary>
        </div>
    </x-slot>

    @if ($tokens->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
        </div>
    @else
        <x-scrollable class="pt-6">
            <x-table cols="7" class="w-[550px]">
                <x-slot:header>
                    <span class="px-2 col-span-2">{{ __('Name') }}</span>
                    <span class="px-2 col-span-2 text-right">{{ __('Price') }}</span>
                    <span class="px-2 col-span-2 text-right">{{ __('Tokens') }}</span>
                    <span class="px-2 col-span-1 text-right">{{ __('Highlight') }}</span>
                </x-slot:header>

                @foreach($tokens as $token)
                    <x-table-row wire:key="pricing-plan-{{ $token->id }}" cols="7" href="{{ route('admin.pricing.edit', ['token_id' => $token->id]) }}">
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500">
                            <p class="text-accent-500">{{ $token->name }}</p>
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500 text-right">
                            <p class="inline-flex items-center gap-1">
                                <span>{{ $token->price_origin_formatted }}</span>
                                @if ($token->has_discount_price())
                                    <small class="line-through text-main-500">{{ $token->price_discount_formatted }}</small>
                                @endif
                                <small class="text-main-500">({{ $token->currency }})</small>
                            </p>
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500 text-right">
                            {{ $token->token_formatted }} {{ __('tokens') }}
                        </div>
                        <div class="px-2 col-span-1 truncate group-hover:text-accent-500 text-right text-main-500 text-sm">
                            {{ $token->highlight ? __('TRUE') : __('FALSE') }}
                        </div>
                    </x-table-row>
                @endforeach
            </x-table>
        </x-scrollable>
    @endif
</div>
