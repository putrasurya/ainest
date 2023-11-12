<?php

namespace App\Helpers;

use App\Attributes\ConfigRetrieval;
use App\Enums\WebConfigEnum;
use App\Models\Webconfigs;

class WebConfig {
    public static function String(WebConfigEnum $config): string
    {
        return (string) ConfigRetrieval::Retrieve($config);
    }

    public static function Boolean(WebConfigEnum $config): bool
    {
        return filter_var(ConfigRetrieval::Retrieve($config), FILTER_VALIDATE_BOOLEAN);
    }

    public static function Int(WebConfigEnum $config): int
    {
        return (int) ConfigRetrieval::Retrieve($config);
    }

    public static function Float(WebConfigEnum $config): float
    {
        return (float) ConfigRetrieval::Retrieve($config);
    }

    public static function UpdateConfig(WebConfigEnum $enum, mixed $value): void
    {
        $key = ConfigRetrieval::RetrieveKey($enum);
        $config = Webconfigs::firstOrNew(['key' => $key]);
        $config->value = (string) $value;
        $config->save();
    }
}
