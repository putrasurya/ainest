<?php

namespace App\Helpers;

use App\Enums\DurationMetricEnum;
use Carbon\Carbon;
use Carbon\CarbonInterval;

class Helper
{
    public static function GetDurationDate(int $duration, DurationMetricEnum $metric): Carbon
    {
        $now = Carbon::now();

        $interval = match ($metric) {
            DurationMetricEnum::Days => CarbonInterval::days($duration),
            DurationMetricEnum::Months => CarbonInterval::months($duration),
            DurationMetricEnum::Years => CarbonInterval::years($duration),
            default => throw new \UnhandledMatchError("metric duration not found"),
        };

        return $now->add($interval);
    }

    public static function NumberIsZero($number): bool
    {
        return empty($number) or (is_numeric($number) and (float)$number == 0);
    }
}
