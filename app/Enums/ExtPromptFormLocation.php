<?php

namespace App\Enums;

enum ExtPromptFormLocation: string
{
    case BeforeGeneralSection = 'before.general-section';
    case AfterGeneralSection = 'after.general-section';
    case BeforeTagsSection = 'before.tags-section';
    case AfterTagsSection = 'after.tags-section';

    public function asString(): string
    {
        return match ($this) {
            self::AfterGeneralSection => 'after.general-section',
            self::BeforeGeneralSection => 'before.general-section',
            self::AfterTagsSection => 'after.tags-section',
            self::BeforeTagsSection => 'before.tags-section',
            default => throw new \UnhandledMatchError('Enum of ExtPromptFormLocation not match')
        };
    }
}
