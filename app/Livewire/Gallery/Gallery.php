<?php

namespace App\Livewire\Gallery;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Gallery extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    public function render()
    {
        $galleries = \App\Models\Gallery::whereUserId(Auth::id())
            ->latest()
            ->paginate(42);

        return view('livewire.gallery.gallery', [
            'galleries' => $galleries
        ]);
    }
}
