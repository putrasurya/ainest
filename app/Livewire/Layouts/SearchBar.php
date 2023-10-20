<?php

namespace App\Livewire\Layouts;

use App\Models\Prompt;
use App\Models\Tags;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SearchBar extends Component
{
    public string $search = '';
    public Collection $search_tags;
    public Collection $search_prompts;

    public function search_tags(): void
    {
        $this->search_tags = Tags::where('tag', 'like', $this->search.'%')
            ->limit(10)
            ->get();
    }

    public function search_prompts(): void
    {
        $this->search_prompts = Prompt::where('title', 'like', '%'.$this->search.'%')
            ->limit(7)
            ->get();
    }

    public function cleanup(): void
    {
        $this->search = '';
        unset($this->search_tags);
        unset($this->search_prompts);
    }

    public function render()
    {
        if (str()->length($this->search) > 3) {
            $this->search_tags();
            $this->search_prompts();
        }

        return view('livewire.layouts.search-bar');
    }
}
