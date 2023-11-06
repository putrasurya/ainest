<?php

namespace App\Enums;

use App\Helpers\Helper;
use App\Helpers\WebConfig;

enum ImageSizeEnum: string
{
    case s256x256 = '256x256';
    case s512x512 = '512x512';
    case s1024x2014 = '1024x1024';

    public static function GetTokenCost(ImageSizeEnum $enum): int
    {
        return match ($enum) {
            self::s256x256 => WebConfig::Int(WebConfigEnum::OpenAiTokenImage256x256),
            self::s512x512 => WebConfig::Int(WebConfigEnum::OpenAiTokenImage512x512),
            self::s1024x2014 => WebConfig::Int(WebConfigEnum::OpenAiTokenImage1024x1024)
        };
    }

    public static function GetTokenCostFormatted(ImageSizeEnum $enum): string
    {
        return Helper::NumberFormat(self::GetTokenCost($enum));
    }
}
