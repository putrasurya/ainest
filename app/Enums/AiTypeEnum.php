<?php

namespace App\Enums;

enum AiTypeEnum: string
{
    case Text = 'text';
    case Chat = 'chat';
    case Image = 'image';

    public function asString(): string
    {
        return match ($this) {
            self::Text => 'text',
            self::Chat => 'chat',
            self::Image => 'image',
            default => throw new \UnhandledMatchError('Enum of AiType not match')
        };
    }
}
