<?php

namespace App\Livewire\Workbook;

use App\Models;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Workbook extends Component
{
    public Models\Workbook $workbook;

    // route param
    public string $workbook_id;

    // to determine current page
    public bool $is_table = false;
    public bool $is_editor = false;

    public function mount(): void
    {
        $this->determine_current_page();
    }

    public function determine_current_page(): void
    {
        $current = Route::currentRouteName();

        $this->is_table = 'workbook' === $current || 'workbook.pagination' === $current;
        $this->is_editor = 'workbook.editor' === $current;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.workbook.workbook');
    }
}
