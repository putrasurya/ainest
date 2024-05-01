<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\ExtensionHelper;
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

        foreach (ExtensionHelper::GetExtensionsClasses() as $dir) {
            $this->extensions[$dir] = json_decode(file_get_contents(base_path("extensions/$dir/extension.json")));
            $this->configs[$dir] = ExtensionHelper::GetConfig($dir);
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.extension');
    }
}
