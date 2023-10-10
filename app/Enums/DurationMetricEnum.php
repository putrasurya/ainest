<?php

namespace App\Enums;

enum DurationMetricEnum: string
{
    case Day = 'day';
    case Week = 'week';
    case Month = 'month';
    case Year = 'year';

    public function asString(): string
    {
        return match ($this) {
            self::Day => 'day',
            self::Week => 'week',
            self::Month => 'month',
            self::Year => 'year',
            default => throw new \UnhandledMatchError('Enum of DurationMetric not match')
        };
    }
}
