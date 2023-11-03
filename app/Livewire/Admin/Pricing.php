<?php

namespace App\Livewire\Admin;

use App\Models\MembershipPlan;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Pricing extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.pricing', [
            'plans' => MembershipPlan::orderBy('price', 'asc')->get()
        ]);
    }
}
