<?php

namespace App\Livewire;

use App\Models\Prompt;
use App\Models\Tags;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Lists extends Component
{
    public Collection $prompts;
    public string $title;

    // route param
    public ?string $tag = '';

    public function mount(): void
    {
        $routeName = $this->define_route_name();

        $this->prompts =  [
            'lists.my' => fn () => auth()->user()->prompts,
            'lists.favorite' => fn () => auth()->user()->favorites,
            'lists.explore' => fn () => Prompt::newest()->get(),
            'lists.explore.tags' => fn () => Tags::which($this->tag)->firstOrFail()->prompts
        ][ $routeName ]();

        $this->title = [
            'lists.my' => 'My Prompts',
            'lists.favorite' => 'Favorite Prompts',
            'lists.explore' => 'Newest Prompts',
            'lists.explore.tags' => '#'.$this->tag
        ][ $routeName ];
    }

    protected function define_route_name(): ?string
    {
        $routeName = Route::currentRouteName();

        $is_one_of_lists_page = in_array($routeName, [
            'lists.my',
            'lists.favorite',
            'lists.explore',
            'lists.explore.tags'
        ]);

        if ($is_one_of_lists_page) {
            return $routeName;
        }

        return 'lists.my';
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.lists');
    }
}
