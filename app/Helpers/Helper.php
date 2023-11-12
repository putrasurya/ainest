<?php

namespace App\Helpers;

use App\Enums\DurationMetricEnum;
use App\Enums\WebConfigEnum;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Config;

class Helper
{
    public static function GetDurationDate(int $duration, DurationMetricEnum $metric): Carbon
    {
        $now = Carbon::now();

        $interval = match ($metric) {
            DurationMetricEnum::Day => CarbonInterval::days($duration),
            DurationMetricEnum::Week => CarbonInterval::weeks($duration),
            DurationMetricEnum::Month => CarbonInterval::months($duration),
            DurationMetricEnum::Year => CarbonInterval::years($duration),
            default => throw new \UnhandledMatchError("metric duration not found"),
        };

        return $now->add($interval);
    }

    public static function DecimalIsZero($number): bool
    {
        return empty($number) || (is_numeric($number) && (float)$number == 0);
    }

    public static function MergeNumberToFloat(int $int, ?int $decimal): float
    {
        if (is_null($decimal)) {
            return floatval($int);
        }

        return floatval($int . '.' . $decimal);
    }

    public static function NumberFormat($number, $decimal = 0): string
    {
        return number_format(
            $number,
            $decimal,
            WebConfig::String(WebConfigEnum::NumberDecimalSeparator),
            WebConfig::String(WebConfigEnum::NumberThousandSeparator)
        );
    }
}
