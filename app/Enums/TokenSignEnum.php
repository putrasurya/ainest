<?php

namespace App\Enums;

enum TokenSignEnum: string
{
    case Plus = '+';
    case Minus = '-';

    public function asString(): string
    {
        return match ($this) {
            self::Plus => '+',
            self::Minus => '-',
            default => throw new \UnhandledMatchError('Enum of TokenSignEnum not match')
        };
    }
}
