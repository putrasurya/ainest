<div class="py-7">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <x-mixed.page-title>Pricing Plan</x-mixed.page-title>
            <x-button-secondary button-type="anchor" href="{{ route('admin.pricing.add') }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4.5 -4.5 24 24" width="22" fill="currentColor"><path d="M8.9 6.9v-5a1 1 0 1 0-2 0v5h-5a1 1 0 1 0 0 2h5v5a1 1 0 1 0 2 0v-5h5a1 1 0 1 0 0-2h-5z"></path></svg>
                <span>Add New Plan</span>
            </x-button-secondary>
        </div>
    </x-slot>

    @if ($plans->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">No Data</h3>
        </div>
    @else
        <x-scrollable>
            <x-table cols="12" class="w-[750px]">
                <x-slot:header>
                    <span class="px-2 col-span-2">Name</span>
                    <span class="px-2 col-span-2">Description</span>
                    <span class="px-2 col-span-1">Duration</span>
                    <span class="px-2 col-span-2 text-right">Price</span>
                    <span class="px-2 col-span-2 text-right">Words Quota</span>
                    <span class="px-2 col-span-2 text-right">Tokens Quota</span>
                    <span class="px-2 col-span-1 text-right">Highlight</span>
                </x-slot:header>

                @foreach($plans as $plan)
                    <x-table-row wire:key="pricing-plan-{{ $plan->id }}" cols="12" href="{{ route('admin.pricing.edit', ['plan_id' => $plan->id]) }}">
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500">
                            <p class="text-accent-500">{{ $plan->name }}</p>
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500">
                            <small>{{ $plan->description }}</small>
                        </div>
                        <div class="px-2 col-span-1 whitespace-nowrap group-hover:text-accent-500">
                            {{ $plan->duration_count }} {{ $plan->duration_metric }}
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500 text-right">
                            <p class="inline-flex items-center gap-1">
                                <span>{{ $plan->price_origin_formatted }}</span>
                                @if ($plan->has_discount_price())
                                    <small class="line-through text-main-500">{{ $plan->price_discount_formatted }}</small>
                                @endif
                                <small class="text-main-500">({{ $plan->currency }})</small>
                            </p>
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500 text-right">
                            {{ $plan->words_quota_formatted }} words
                        </div>
                        <div class="px-2 col-span-2 truncate group-hover:text-accent-500 text-right">
                            {{ $plan->tokens_quota_formatted }} tokens
                        </div>
                        <div class="px-2 col-span-1 truncate group-hover:text-accent-500 text-right text-main-500 text-sm">
                            {{ $plan->highlight ? 'TRUE' : 'FALSE' }}
                        </div>
                    </x-table-row>
                @endforeach
            </x-table>
        </x-scrollable>
    @endif
</div>
