<?php

namespace App\Livewire\Layouts;

use App\Attributes\ExtPage;
use App\Helpers\ExtensionReflection;
use App\Models\UserState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class SideNavigation extends Component
{
    public Collection $saved_tags;

    public array $extension_group_links = [
        'admin' => [],
        'user' => []
    ];

    public function mount(): void
    {
        $this->fetch_saved_tags();
        $this->populate_extension_links();
    }

    #[On('saved_tags_changes')]
    public function fetch_saved_tags()
    {
        $this->saved_tags = auth()->user()->tags;
    }

    public function toggle_navigation_state(): void
    {
        $state = Auth::user()->state;
        UserState::updateOrCreate(['user_id' => Auth::id()], ['navigation_maximize' => !$state->navigation_maximize]);
    }

    public function render()
    {
        return view('livewire.layouts.side-navigation');
    }

    private function populate_extension_links()
    {
        $active_extensions = ExtensionReflection::GetActiveExtensionsClasses();
        foreach ($active_extensions as $extension) {
            foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPage::class) as $page) {
                list('attribute' => $attribute) = $page;
                if ($attribute->hidden_page) {
                    continue;
                }
                if (empty($attribute->link_label)) {
                    $attribute->link_label = $attribute->id;
                }
                if (empty($attribute->link_group)) {
                    $this->extension_group_links[$attribute->route_level->value][] = get_object_vars($attribute);
                } else {
                    $this->extension_group_links[$attribute->link_group][] = get_object_vars($attribute);
                }
            }
        }
    }
}
