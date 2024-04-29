<?php

namespace Extensions\VideoDescription;

use App\Actions\Extension\ExtensionConfigTrait;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportPageComponents\BaseLayout;

class VideoDescription_Setting extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        return <<<'blade'
            <div>
                <livewire:extension.setting ns="VideoDescription" />

                <em class="text-main-500">{{ __('This extension requires no configuration.') }}</em>
            </div>
        blade;
    }
}