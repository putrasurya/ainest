<?php

namespace Extensions\VideoDescription;

use App\Attributes\ExtPromptCard;
use App\Models\Prompt;
use Livewire\Attributes\Computed;
use Livewire\Component;

#[ExtPromptCard(id: 'video_description_embed')]
class VideoDescription_Embed extends Component
{
    use TraitTurnToEmbedUrl;

    public Prompt $prompt;
    public bool $is_detail;

    #[Computed]
    public function url_video_description()
    {
        $this->inputUrl = $this->prompt->url_video_description;
        $this->generatePreviewUrl();
        return $this->previewUrl;
    }

    public function render()
    {
        return <<<'blade'
            <section>
                @if ($is_detail && !empty($prompt->url_video_description))
                <div class="px-2 mt-4 mb-1">
                    <div class="rounded-lg overflow-hidden">
                        <iframe class="w-full" height="230" src="{{ $this->url_video_description }}" title="{{ $prompt->title }}" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
                @endif
            </section>
        blade;
    }
}