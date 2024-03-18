<div class="py-8">
    @php
        $options = base64_encode(json_encode([
            "xAxis" => [
                "type" => "category",
                "data" => ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            ],
            "yAxis" => ["type" => "value"],
            "series" => [
                [
                    "data" => array_values($total_amounts_of_current_year),
                    "type" => "bar",
                    "barMaxWidth" => 20,
                    "itemStyle" => [
                        "emphasis" => [
                            "barBorderRadius" => [12, 12]
                        ],
                        "normal" => [
                            "barBorderRadius" => [12, 12, 0, 0]
                        ]
                    ]
                ],
            ]
        ]));
    @endphp

    <section class="grid grid-cols-1 gap-7">
        <div x-init="window.GenericEcharts($refs.chart1, '{{ $options }}')" class="col-span-1 py-3 px-4 bg-white dark:bg-main-900 rounded-xl">
            <h3 class="text-main-500">{{ __('Income in') }} {{ now()->year }} ({{ $currency_symbol }} {{ $currency_code }})</h3>
            <div x-ref="chart1" class="w-full h-64"></div>
        </div>

        <div class="col-span-1 flex flex-col gap-0">
            <x-mixed.page-title>{{ __('Newest Purchases') }}</x-mixed.page-title>

            @if ($purchases->isEmpty())
                <div class="flex flex-col text-main-400 dark:text-main-600 mt-12 items-center justify-center">
                    <x-placeholder-data class="text-main-300 dark:text-main-700 w-full sm:w-96" />
                    <h3 class="md:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
                </div>
            @else
                <x-scrollable class="pt-6">
                    <x-table cols="5">
                        <x-slot:header>
                            <span class="px-2 col-span-1">{{ __('User') }}</span>
                            <span class="px-2 col-span-1">{{ __('Token') }}</span>
                            <span class="px-2 col-span-1">{{ __('Amount') }}</span>
                            <span class="px-2 col-span-1">{{ __('Channel') }}</span>
                            <span class="px-2 col-span-1">{{ __('Payment Date') }}</span>
                        </x-slot:header>

                        <x-slot:pagination>
                            {{ $purchases->links() }}
                        </x-slot:pagination>

                        @foreach($purchases as $purchase)
                            <x-table-row wire:key="purchase-{{ $purchase->created_at }}" cols="5">
                                <div class="px-2 col-span-1 flex gap-3 items-center whitespace-nowrap overflow-hidden text-main-500  group-hover:text-accent-500">
                                    <figure class="rounded-full overflow-hidden w-6 h-6"><img class="w-fit" src="{{ $purchase->user->profile_photo_url }}" alt="{{ $purchase->user->name }}"></figure>
                                    {{ $purchase->user->name }}
                                </div>
                                <div class="px-2 col-span-1 truncate">{{ \App\Helpers\Helper::NumberFormat($purchase->token) }} {{ __('tokens') }}</div>
                                <div class="px-2 col-span-1 truncate">{{ $purchase->currency_symbol.\App\Helpers\Helper::NumberFormat($purchase->total_amount, 2) }}</div>
                                <div class="px-2 col-span-1 truncate">{{ $purchase->payment_gateway }}</div>
                                <div class="px-2 col-span-1 truncate">{{ $purchase->payment_date_formatted }}</div>
                            </x-table-row>
                        @endforeach
                    </x-table>
                </x-scrollable>
            @endif
        </div>
    </section>
</div>
