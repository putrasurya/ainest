<?php

namespace App\Livewire\Workbook;

use App\Models;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ButtonBookmark extends Component
{
    public Models\Workbook $workbook;

    // route param
    public string $workbook_id;
    public bool $bookmarked;

    public function toggle_bookmark()
    {
        $this->bookmarked = !((bool)$this->bookmarked);
        Models\Workbook::find($this->workbook_id)->update(['bookmarked' => $this->bookmarked]);
    }

    public function render()
    {
        return view('livewire.workbook.button-bookmark');
    }
}
