<?php

namespace App\Helpers;

use App\Enums\ApiAccessEnum;
use App\Enums\DurationMetricEnum;
use App\Enums\WebConfigEnum;
use App\Models\Weblang;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Yethee\Tiktoken\EncoderProvider;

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

    // get version by read the composer.json inside the zip file
    public static function GetVersionFromZip($zipFile)
    {
        $zip = new \ZipArchive;
        if ($zip->open($zipFile) === true) {
            $composerJson = $zip->getFromName('composer.json');
            $composerJson = json_decode($composerJson, true);
            $zip->close();
            return $composerJson['version'] ?? '1.0';
        }
        return '1.0';
    }

    public static function GetReadableFileSize($size)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $size >= 1024 && $i < 4; $i++) {
            $size /= 1024;
        }
        return round($size, 1) . ' ' . $units[$i];
    }

    public static function ExtractZipFile($zipFile, $destination)
    {
        $zip = new \ZipArchive;
        if ($zip->open($zipFile) === true) {
            $zip->extractTo($destination);
            $zip->close();
            return true;
        }
        return false;
    }

    public static function CopyDirectory($source, $destination)
    {
        if (is_dir($source)) {
            @mkdir($destination, 0755, true);
            $directory = dir($source);
            while (false !== ($entry = $directory->read())) {
                if ($entry == '.' || $entry == '..') {
                    continue;
                }
                self::CopyDirectory("$source/$entry", "$destination/$entry");
            }
            $directory->close();
        } else {
            copy($source, $destination);
        }
    }

    public static function RemoveDirectory($dir)
    {
        if (!file_exists($dir)) {
            return true;
        }
        if (!is_dir($dir)) {
            return unlink($dir);
        }
        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }
            if (!self::RemoveDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }
        return rmdir($dir);
    }

    public static function ApproximateTokenCount($text, $model) 
    {
        $provider = new EncoderProvider();
        $encoder = $provider->getForModel($model);
        $tokens = $encoder->encode($text);
        return count($tokens);
    }

    public static function IsDemoMode()
    {
        return config('ainest.demo_mode', false);
    }

    public static function IsSettingsLocked()
    {
        return Helper::IsDemoMode() || config('ainest.settings_locked', false);
    }

    public static function ObfuscateString($str, $exc_first = 3, $exc_last = 5)
    {
        $start = substr($str, 0, $exc_first);
        $end = substr($str, -($exc_last));
        $middle = str_repeat('*', strlen($str) - ($exc_first + $exc_last));
    
        return $start . $middle . $end;
    }

    public static function AreModulesAvailable(array $moduleNames): array
    {
        $results = [];
        $loadedExtensions = array_map('strtolower', get_loaded_extensions());
        foreach ($moduleNames as $moduleName) {
            $results[$moduleName] = in_array(strtolower($moduleName), $loadedExtensions);
        }
        return $results;
    }
    
    public static function HasApiAccess(): bool
    {
        $r = WebConfig::String(WebConfigEnum::ApiAccess);
        $config = ApiAccessEnum::from($r);

        if ($config === ApiAccessEnum::Off) {
            return false;
        }
        else if ($config === ApiAccessEnum::On) {
            return true;
        }
        else if ($config === ApiAccessEnum::OnForAdmin && auth()->user()->is_admin()) {
            return true;
        }

        return false;
    }

    public static function CCDC(string $name)
    {
        // converting camelCase to dash-case
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $name));
    }

    public static function AppendObjectBToObjectARecursivelyOnlyIfNotExists($a, $b)
    {
        foreach ($b as $key => $value) {
            if (is_array($value) && is_string($key)) {
                $a[$key] = self::AppendObjectBToObjectARecursivelyOnlyIfNotExists($a[$key], $value);
            } else {
                if (is_string($key) && !isset($a[$key])) {
                    $a[$key] = $value;
                }
            }
        }
        return $a;
    }
}
