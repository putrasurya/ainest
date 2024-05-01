<?php

namespace App\Livewire\Extension;

use App\Helpers\ExtensionHelper;
use Artisan;

class Setting extends \Livewire\Component
{
    public string $ns = '';
    public object $config;
    public object $extension;

    public bool $enabled;

    public function mount()
    {
        // get extension.json and config 
        $this->extension = json_decode(file_get_contents(base_path("extensions/$this->ns/extension.json")));
        $this->config = ExtensionHelper::GetConfig($this->ns);
        $this->enabled = $this->config->enabled ?? false;
    }

    public function update_enabled()
    {
        $this->config->enabled = $this->enabled;
        ExtensionHelper::SaveConfig($this->ns, $this->config);
        Artisan::call('route:clear');
    }

    public function render()
    {
        return view('livewire.extension.setting');
    }
}