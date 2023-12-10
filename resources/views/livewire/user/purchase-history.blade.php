<div class="max-w-0 md:max-w-full">
    @if ($invoices->isEmpty())
        <div class="flex flex-col text-main-400 dark:text-main-600 mt-12 items-center justify-center">
            <x-placeholder-data class="text-main-300 dark:text-main-700 w-full sm:w-96" />
            <h3 class="md:text-xl mt-5 mb-8">{{ __('No Purchase History') }}</h3>
        </div>
    @else
        <x-table cols="5">
            <x-slot:header>
                <span class="px-2 col-span-1">{{ __('Status') }}</span>
                <span class="px-2 col-span-1">{{ __('Token') }}</span>
                <span class="px-2 col-span-1">{{ __('Amount') }}</span>
                <span class="px-2 col-span-1">{{ __('Channel') }}</span>
                <span class="px-2 col-span-1">{{ __('Payment Date') }}</span>
            </x-slot:header>

            <x-slot:pagination>
                {{ $invoices->links() }}
            </x-slot:pagination>

            @foreach($invoices as $invoice)
                <x-table-row wire:key="invoice-{{ $invoice->id }}" cols="5">
                    <div class="px-2 col-span-1 truncate flex gap-3 items-center">
                        <span>{{ $invoice->payment_status }}</span>
                        @if ($invoice->payment_status === \App\Enums\PaymentStatusEnum::Unpaid)
                            <a href="{{ route('checkout.cancel', ['invoice_id' => $invoice->id]) }}" class="text-sm text-accent-500 hover:font-bold">{{ __('(cancel payment)') }}</a>
                        @endif
                    </div>
                    <div class="px-2 col-span-1 truncate">{{ \App\Helpers\Helper::NumberFormat($invoice->token) }} {{ __('tokens') }}</div>
                    <div class="px-2 col-span-1 truncate">{{ $invoice->currency_symbol.\App\Helpers\Helper::NumberFormat($invoice->total_amount, 2) }}</div>
                    <div class="px-2 col-span-1 truncate">{{ $invoice->payment_gateway }}</div>
                    <div class="px-2 col-span-1 truncate">{{ $invoice->payment_date_formatted }}</div>
                </x-table-row>
            @endforeach
        </x-table>
    @endif
</div>
