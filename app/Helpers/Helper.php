<?php

namespace App\Helpers;

use App\Enums\DurationMetricEnum;
use App\Enums\WebConfigEnum;
use App\Models\Weblang;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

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
        if (null == $number) return 0;

        return number_format(
            $number,
            $decimal,
            WebConfig::String(WebConfigEnum::NumberDecimalSeparator),
            WebConfig::String(WebConfigEnum::NumberThousandSeparator)
        );
    }

    /**
     * @throws \Exception
     */
    public static function TestDBConnection(string $host, string $port, string $schema, string $user, string $pass): string
    {
        try {
            // Temporarily set the database configuration
            config([
                'database.connections.temp' => [
                    'driver' => 'mysql',
                    'host' => $host,
                    'port' => $port,
                    'database' => $schema,
                    'username' => $user,
                    'password' => $pass,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                ],
            ]);

            // Use the temporary configuration to test the connection
            DB::connection('temp')->getPdo();

            return "The database connection was successful";
        } catch (\Exception $e) {
            throw new \Exception("Could not connect to the database. Error: " . $e->getMessage());
        } finally {
            // Reset the configuration to the original state
            config([
                'database.connections.temp' => null,
            ]);
        }
    }

    public static function ModifyEnvFile($key, $value): void
    {
        if (str_contains($value, ' ')) {
            $value = '"'.addslashes($value).'"';
        }

        $envPath = base_path('.env');

        // Read the content of the .env file
        $content = file_get_contents($envPath);

        if (str_contains($content, "{$key}=")) {
            // If the key exists, replace its value
            $content = preg_replace("/{$key}=.*/", "{$key}={$value}", $content);
        } else {
            // If the key doesn't exist, add a new key-value pair
            $content .= "\n{$key}={$value}\n";
        }

        // Write the modified content back to the .env file
        file_put_contents($envPath, $content);
    }


    public static function get_available_languages(): array
    {
        return array_values(self::get_existing_languages());
    }

    public static function get_existing_languages() 
    {
        $langs = [];
        
        foreach (scandir(lang_path()) as $k => $file) {
            if (!is_file(lang_path($file))) continue;
            $_code = str_replace(".json", "", $file);
            $langs[ \Locale::getDisplayLanguage($_code) ] = $_code;
        }

        ksort($langs);
        return $langs;
    }
  
    public static function ApproximateTokenCount($text) 
    {
        return ceil(mb_strlen($text, 'UTF-8') / 4);
    }

    public static function GptVersionDisplay($version) 
    {
        return match ($version) {
            'gpt-4-vision-preview' => 'GPT-4 Vision (Preview)',
            'gpt-4' => 'GPT-4',
            'gpt-3.5-turbo' => 'GPT-3.5 Turbo',
            'gpt-3.5' => 'GPT-3.5',
            'gpt-3' => 'GPT-3',
            'dall-e' => 'DALL-E',
            'dall-e-2' => 'DALL-E 2',
            'dall-e-3' => 'DALL-E 3',
            default => 'Unknown',
        };
    }

    public static function CheckIfRTL(string $lang_code)
    {
        $lang = Weblang::where('code', strtolower($lang_code))->first();

        if ($lang) {
            return $lang->rtl;
        }

        return false;
    }

    public static function IsValidLanguageCode_ISO639_1(string $code)
    {
        return preg_match('/^[a-z]{2}$/i', $code) && ($code != \Locale::getDisplayLanguage($code, $code));
    }

    // get version of the app, located in the composer.json
    public static function GetVersion()
    {
        $composerJsonPath = base_path('composer.json');
        $composerJson = json_decode(file_get_contents($composerJsonPath), true);
        return $composerJson['version'] ?? '1.0';
    }
}
