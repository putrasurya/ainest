<?php

namespace App\Livewire\Workbook;

use Livewire\Component;

class FilterBookmark extends Component
{
    public bool $only_bookmark = false;

    public function handleShowOnlyBookmarkedChange(): void
    {
        $this->dispatch('show_only_bookmarked', $this->only_bookmark);
    }

    public function toggle_bookmark(): void
    {
        $this->only_bookmark = !$this->only_bookmark;
        $this->handleShowOnlyBookmarkedChange();
    }

    public function render()
    {
        return view('livewire.workbook.filter-bookmark');
    }
}