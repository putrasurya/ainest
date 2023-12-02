<?php

namespace App\Livewire\Admin;

use App\Models\TokenPricing;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Pricing extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.pricing', [
            'tokens' => TokenPricing::orderBy('price', 'asc')->get()
        ]);
    }
}
