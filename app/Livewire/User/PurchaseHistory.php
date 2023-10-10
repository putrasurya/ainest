<?php

namespace App\Livewire\User;

use App\Models\MembershipUserInvoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseHistory extends Component
{
    use WithPagination;

    public User $user;

    public function render()
    {
        $invoices = MembershipUserInvoice::with('plan')
            ->where('user_id', $this->user->id)
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('livewire.user.purchase-history', [
            'invoices' => $invoices
        ]);
    }
}
