<?php

namespace App\Enums;

enum AiRoleEnum: string
{
    case System = 'system';
    case Assistant = 'assistant';
    case User = 'user';

    public function asString(): string
    {
        return match ($this) {
            self::System => 'system',
            self::Assistant => 'assistant',
            self::User => 'user',
            default => throw new \UnhandledMatchError('Enum of AiRole not match')
        };
    }
}
