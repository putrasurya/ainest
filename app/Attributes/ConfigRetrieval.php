<?php

namespace App\Attributes;

use App\Enums\WebConfigEnum;
use Attribute;
use Illuminate\Support\Facades\Config;

#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
class ConfigRetrieval
{
    public function __construct(public string $path) { }

    public static function Retrieve(WebConfigEnum $config)
    {
        $reflection = new \ReflectionEnum(WebConfigEnum::class);
        $path = self::GetConfigPath($reflection, $config);

        return Config::get($path);
    }

    private static function GetConfigPath(\ReflectionEnum $reflection, WebConfigEnum $config): string
    {
        $path = '';

        foreach ($reflection->getCases() as $case) {
            if ($case->name === $config->name) {
                $attributes = $case->getAttributes(ConfigRetrieval::class);

                if (empty($attributes)) break;

                $path = $attributes[0]->newInstance()->path;
            }
        }

        return $path;
    }
}
