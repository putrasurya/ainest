<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\ExtensionReflection;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\TokenInvoice;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Extension extends Component
{
    public array $extensions = [];
    public array $configs = [];
    public string $ainest_version = '';

    public function mount()
    {
        $this->ainest_version = Helper::GetVersion();

        foreach (ExtensionReflection::GetExtensionsClasses() as $dir) {
            $this->extensions[$dir] = json_decode(file_get_contents(base_path("extensions/$dir/extension.json")));
            $this->configs[$dir] = json_decode(file_get_contents(base_path("extensions/$dir/config.json")));
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.extension');
    }
}
