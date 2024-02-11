<?php

namespace App\Livewire\Admin\Widgets;

use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use Livewire\Component;

class TotalIncome extends Component
{
    public string $class;
    public int $total;

    public function mount(): void
    {
        $this->total = TokenInvoice::where('payment_status', PaymentStatusEnum::Paid)->sum('total_amount');
    }

    public function placeholder(): string
    {
        return <<<'blade'
            <div class="{{ $class }}">
                <div class="w-full py-3 px-4 bg-white dark:bg-main-900 rounded-xl">
                    <h3 class="text-main-500">{{ __('Total Income') }}</h3>
                    <svg class="mt-2 text-main-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="18" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                </div>
            </div>
        blade;
    }

    public function render(): string
    {
        return <<<'blade'
            <div class="{{ $class }}">
                <div class="w-full py-3 px-4 bg-white dark:bg-main-900 rounded-xl">
                    <h3 class="text-main-500">{{ __('Total Income') }}</h3>
                    <strong class="text-2xl">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencySymbol) }}{{ \App\Helpers\Helper::NumberFormat($total) }}</strong>
                </div>
            </div>
        blade;
    }
}
