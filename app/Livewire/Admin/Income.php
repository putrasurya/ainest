<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\TokenInvoice;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Income extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.income', [
            'purchases' => TokenInvoice::paid()->newest()->paginate(50),
            'total_amounts_of_current_year' => \App\Models\TokenInvoice::GetTotalAmountsOfCurrentYear(),
            'currency_code' => WebConfig::String(WebConfigEnum::CurrencyCode),
            'currency_symbol' => WebConfig::String(WebConfigEnum::CurrencySymbol)
        ]);
    }
}
