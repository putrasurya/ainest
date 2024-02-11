<?php

namespace App\Livewire;

use App\Models\Prompt;
use App\Models\Tags;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Lists extends Component
{
    use WithPagination;

    public Tags $tags;
    public string $title;
    public string $filter = 'latest_used';

    // route param
    public ?string $tag = '';
    public ?string $route_name = '';

    public function mount(): void
    {
        $this->define_tag_if_possible();
        $this->define_route_name();
        $this->define_title();
    }

    public function define_title(): void
    {
        $this->title = [
            'lists.my' => __('My AI'),
            'lists.favorite' => __('Favorite AI'),
            'lists.explore' => __('Explore'),
            'lists.explore.tags' => $this->tag
        ][ $this->route_name ];
    }

    protected function define_route_name(): void
    {
        $routeName = Route::currentRouteName();

        $is_one_of_lists_page = in_array($routeName, [
            'lists.my',
            'lists.favorite',
            'lists.explore',
            'lists.explore.tags'
        ]);

        if ($is_one_of_lists_page) {
            $this->route_name = $routeName;
            return;
        }

        $this->route_name = 'lists.my';
    }

    protected function define_tag_if_possible(): void
    {
        if ('' === $this->tag) return;
        $this->tags = Tags::firstOrCreate(['tag' => $this->tag]);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.lists', [
            'prompts' => [
                'lists.my' => fn () => Auth::user()->prompts()->filter($this->filter)->paginate(42),
                'lists.favorite' => fn () => Auth::user()->favorites()->filter($this->filter)->paginate(42),
                'lists.explore' => fn () => Prompt::includeFeatured()->filter($this->filter)->paginate(42),
                'lists.explore.tags' => fn () => Tags::which($this->tag)->firstOrFail()->prompts()->includeFeatured()->filter($this->filter)->paginate(42),
            ][ $this->route_name ]()
        ]);
    }
}
