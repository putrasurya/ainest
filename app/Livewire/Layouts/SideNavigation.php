<?php

namespace App\Livewire\Layouts;

use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class SideNavigation extends Component
{
    public Collection $saved_tags;

    public function mount()
    {
        $this->fetch_saved_tags();
    }

    #[On('saved_tags_changes')]
    public function fetch_saved_tags()
    {
        $this->saved_tags = auth()->user()->tags;
    }

    public function render()
    {
        return view('livewire.layouts.side-navigation');
    }
}
