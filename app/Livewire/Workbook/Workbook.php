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
    public bool $is_page_table = false;
    public bool $is_page_editor = false;
    public bool $show_only_bookmarked = false;

    public function mount(): void
    {
        $this->determine_current_page();
    }

    public function determine_current_page(): void
    {
        $this->is_page_table = Route::is('workbook') || Route::is('workbook.pagination');
        $this->is_page_editor = Route::is('workbook.editor');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.workbook.workbook');
    }
}
