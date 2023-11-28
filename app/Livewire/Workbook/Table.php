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

    // delete confirmation
    public Models\Workbook $workbook_to_delete;
    public bool $delete_modal = false;

    public function toggle_delete_modal(?string $id): void
    {
        $this->delete_modal = !$this->delete_modal;
        if ($this->delete_modal) $this->retrieve_workbook($id);
    }

    protected function retrieve_workbook(string $id): void
    {
        $this->workbook_to_delete = Models\Workbook::findorFail($id);
    }

    public function delete_workbook(): void
    {
        $this->workbook_to_delete->delete();
        $this->reset();
    }

    public function render()
    {
        return view('livewire.workbook.table', [
            'workbooks' => Models\Workbook::where('user_id', auth()->id())->latest()->paginate(25),
        ]);
    }
}
