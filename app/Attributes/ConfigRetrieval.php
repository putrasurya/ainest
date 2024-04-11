<?php

namespace App\Attributes;

use App\Enums\WebConfigEnum;
use App\Models\Webconfigs;
use Attribute;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
class ConfigRetrieval
{
    public function __construct(public string $path) { }

    public static function Retrieve(WebConfigEnum $config)
    {
        $reflection = new \ReflectionEnum(WebConfigEnum::class);
        $path = self::GetConfigPath($reflection, $config);

        return self::RetrieveConfig($path);
    }

    public static function RetrieveKey(WebConfigEnum $config): string
    {
        $reflection = new \ReflectionEnum(WebConfigEnum::class);
        return self::GetConfigPath($reflection, $config);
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

    private static function RetrieveConfig(string $key)
    {
        $value = self::RetrieveFromCache($key);
        $cached = true;

        if (null === $value) {
            $value = self::RetrieveFromDB($key);
            $cached = false;
        }

        if (null === $value) {
            $value = self::RetrieveFromEnvironment($key);
            $cached = false;
        }

        if (!$cached) Cache::store('file')->forever($key, $value);

        return $value;
    }

    private static function RetrieveFromCache(string $key)
    {
        return Cache::store('file')->get($key);
    }

    private static function RetrieveFromDB(string $key)
    {
        try {
            if (Webconfigs::where('key', $key)->exists()) {
                return Webconfigs::where('key', $key)->first()->value;
            }
        } catch (\Exception $e) {
            // Handle the exception if needed
        }
        
        return null;
    }

    private static function RetrieveFromEnvironment(string $key)
    {
        return Config::get($key, null);
    }
}
