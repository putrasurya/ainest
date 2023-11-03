<?php

namespace App\Livewire\Admin;

use App\Models\MembershipUserInvoice;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Config;

class Income extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.income', [
            'purchases' => MembershipUserInvoice::paid()->newest()->paginate(50),
            'total_amounts_of_current_year' => \App\Models\MembershipUserInvoice::GetTotalAmountsOfCurrentYear(),
            'currency_code' => Config::get('promptforge.number_and_currency.currency_code'),
            'currency_symbol' => Config::get('promptforge.number_and_currency.currency_symbol')
        ]);
    }
}
