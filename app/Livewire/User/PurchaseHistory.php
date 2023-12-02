<?php

namespace App\Livewire\User;

use App\Models\TokenInvoice;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseHistory extends Component
{
    use WithPagination;

    public User $user;

    public function render()
    {
        $invoices = TokenInvoice::where('user_id', $this->user->id)
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('livewire.user.purchase-history', [
            'invoices' => $invoices
        ]);
    }
}
