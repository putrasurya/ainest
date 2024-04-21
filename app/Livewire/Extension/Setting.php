<?php

namespace App\Livewire\Extension;

use Artisan;

class Setting extends \Livewire\Component
{
    public string $ns = '';
    public object $config;
    public object $extension;

    public bool $enabled;

    public function mount()
    {
        // get extension.json and config.json 
        $this->extension = json_decode(file_get_contents(base_path("extensions/$this->ns/extension.json")));
        $this->config = json_decode(file_get_contents(base_path("extensions/$this->ns/config.json")));
        $this->enabled = $this->config->enabled ?? false;
    }

    public function update_enabled()
    {
        $this->config->enabled = $this->enabled;
        file_put_contents(base_path("extensions/$this->ns/config.json"), json_encode($this->config, JSON_PRETTY_PRINT));
        Artisan::call('route:clear');
    }

    public function render()
    {
        return view('livewire.extension.setting');
    }
}