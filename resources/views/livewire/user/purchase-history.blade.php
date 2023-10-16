<div class="max-w-0 md:max-w-full">
    @if ($invoices->isEmpty())
        <div class="flex flex-col text-slate-400 dark:text-slate-600 mt-12 items-center justify-center">
            <x-placeholder-data class="text-slate-300 dark:text-slate-700 w-full sm:w-96" />
            <h3 class="md:text-xl mt-5 mb-8">No Purchase History</h3>
        </div>
    @else
        <div class="w-[700px] md:w-full pr-5 sm:pr-6 md:pr-0 pl-5 sm:pl-6 md:pl-0">
            <div>
                <header class="grid grid-cols-5 px-2 py-2 text-sm bg-slate-200 dark:bg-slate-800 rounded-t-lg text-slate-500">
                    <span class="px-2 col-span-1">Status</span>
                    <span class="px-2 col-span-1">Plan</span>
                    <span class="px-2 col-span-1">Amount</span>
                    <span class="px-2 col-span-1">Channel</span>
                    <span class="px-2 col-span-1">Payment Date</span>
                </header>

                <section class="w-full">
                    @foreach($invoices as $invoice)
                        <div class="grid grow grid-cols-5 px-2 py-3 items-end bg-white dark:bg-slate-900 even:bg-slate-50 dark:even:bg-slate-950 border-b border-slate-200 dark:border-slate-800 last:border-0 last:rounded-b-lg first:rounded-t-lg hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-cyan-600 dark:hover:text-cyan-400">
                            <div class="px-2 col-span-1 truncate flex gap-3 items-center">
                                <span>{{ $invoice->payment_status }}</span>
                                @if ($invoice->payment_status === \App\Enums\PaymentStatusEnum::Unpaid)
                                    <a href="{{ route('checkout.cancel', ['invoice_id' => $invoice->id]) }}" class="text-sm text-cyan-500 hover:font-bold">(cancel payment)</a>
                                @endif
                            </div>
                            <div class="px-2 col-span-1 truncate">{{ $invoice->plan->name }}</div>
                            <div class="px-2 col-span-1 truncate">{{ $invoice->currency_symbol.\App\Helpers\Helper::NumberFormat($invoice->total_amount, 2) }}</div>
                            <div class="px-2 col-span-1 truncate">{{ $invoice->payment_gateway }}</div>
                            <div class="px-2 col-span-1 truncate">{{ $invoice->payment_date }}</div>
                        </div>
                    @endforeach
                </section>
            </div>

            <footer class="sm:pl-3 mt-5">
                {{ $invoices->links() }}
            </footer>
        </div>
    @endif
</div>
