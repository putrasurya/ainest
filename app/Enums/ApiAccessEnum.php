<?php

namespace App\Enums;

enum ApiAccessEnum: string
{
    case Off = '0';
    case On = '1';
    case OnForAdmin = '2';

    public function asString(): string
    {
        return match ($this) {
            self::Off => '0',
            self::On => '1',
            self::OnForAdmin => '2',
            default => throw new \UnhandledMatchError('Enum of ApiAccessEnum not match')
        };
    }
}
