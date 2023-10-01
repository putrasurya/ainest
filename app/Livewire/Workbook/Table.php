<?php

namespace App\Livewire\Workbook;

use App\Models;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.workbook.table', [
            'workbooks' => Models\Workbook::where('user_id', auth()->id())->paginate(25),
        ]);
    }
}
