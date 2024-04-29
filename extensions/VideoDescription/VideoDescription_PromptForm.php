<?php

namespace Extensions\VideoDescription;

use App\Attributes\ExtPromptForm;
use App\Enums\ExtPromptFormLocation;
use App\Models\Prompt;
use Livewire\Form;

#[ExtPromptForm(
    id: 'video_description',
    title: /*__(*/'Video Description'/*)*/,
    description: /*__(*/'Embed a video URL to your AI description. (optional)'/*)*/,
    location: ExtPromptFormLocation::AfterGeneralSection
)]
class VideoDescription_PromptForm
{
    public function fields(): array
    {
        return ['video_url' => ''];
    }

    public function rules(): array
    {
        $validation = ['extension_models.video_description.video_url' => 'string|max:500|url'];
        $messages = ['extension_models.video_description.video_url' => 'The video url should be a valid URL.'];
        $attributes = [];

        return [$validation, $messages, $attributes];
    }

    public function save(int $prompt_id, array $data)
    {
        $prompt = Prompt::findOrFail($prompt_id);
        $prompt->url_video_description = $data['video_url'];
        $prompt->save();
    }

    public function load(int $prompt_id): array
    {
        $prompt = Prompt::findOrFail($prompt_id);
        return ['video_url' => $prompt->url_video_description];
    }
}
