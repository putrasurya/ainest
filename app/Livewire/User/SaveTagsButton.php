<?php

namespace App\Livewire\User;

use App\Models\Tags;
use Livewire\Component;

class SaveTagsButton extends Component
{
    public Tags $tags;

    public function save_tag(): void
    {
        auth()
            ->user()
            ->tags()
            ->syncWithoutDetaching([$this->tags->id]);

        $this->dispatch('saved_tags_changes');
    }

    public function unsaved_tag(): void
    {
        auth()
            ->user()
            ->tags()
            ->detach([$this->tags->id]);

        $this->dispatch('saved_tags_changes');
    }

    public function render()
    {
        return view('livewire.user.save-tags-button');
    }
}
