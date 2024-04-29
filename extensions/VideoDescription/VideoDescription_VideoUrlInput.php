<?php

namespace Extensions\VideoDescription;

use App\Attributes\ExtComponent;
use Livewire\Attributes\Modelable;
use Livewire\Component;

#[ExtComponent]
class VideoDescription_VideoUrlInput extends Component
{
    use TraitTurnToEmbedUrl;

    #[Modelable]
    public string $videoUrl = '';
    public string $inputUrl = '';
    public string $previewUrl = '';

    public function mount()
    {
        if(!empty($this->videoUrl)) {
            $this->inputUrl = $this->videoUrl;
            $this->generatePreview();
        }
    }

    public function invalidateUrl()
    {
        $this->videoUrl = 'incorrect-url';
    }

    public function generatePreview()
    {
        if (empty($this->inputUrl)) {
            $this->videoUrl = '';
            return;
        }

        if (!$this->generatePreviewUrl()) {
            $this->invalidateUrl();
        } else {
            $this->videoUrl = $this->inputUrl;
        }
    }

    public function render()
    {
        return <<<'blade'
            <div>
                <x-input class="w-full max-w-[400px]" wire:model="inputUrl" wire:keyup="generatePreview" />
                @if (!empty($previewUrl))
                <div class="w-full max-w-[320px] overflow-hidden rounded-lg mt-3">
                    <iframe src="{{ $previewUrl }}" class="w-full" height="180" frameborder="0" allowfullscreen></iframe>
                </div>
                @endif
            </div>
        blade;
    }
}