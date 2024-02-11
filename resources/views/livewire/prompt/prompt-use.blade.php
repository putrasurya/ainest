<div>
    @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Text)
        <x-mixed.use-ai-text :prompt="$prompt" :image_upload="$image_upload" />
    @elseif ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
        <x-mixed.use-ai-image :prompt="$prompt" />
    @elseif ($prompt->ai_type === \App\Enums\AiTypeEnum::Chat)
        <x-mixed.use-ai-chat :prompt="$prompt" :conversation="$conversation" />
    @endif
</div>