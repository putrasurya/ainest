<?php

namespace App\Helpers;

use Composer\Semver\Semver;
use Illuminate\Support\Facades\Crypt;

class ExtensionReflection {

    public static function GetExtensionsClasses(): array
    {
        // scan extensions directory and check if the config.json file exists
        $extensions = [];
        $directory = dir(base_path('extensions'));
        while (false !== ($entry = $directory->read())) {
            if ($entry == '.' || $entry == '..') {
                continue;
            }
            $extensionPath = base_path('extensions/' . $entry);
            if (is_dir($extensionPath)) {
                $configPath = $extensionPath . '/config.json';
                if (file_exists($configPath)) {
                    $extensions[] = $entry;
                }
            }
        }

        return $extensions;
    }

    public static function GetActiveExtensionsClasses(): array
    {
        // scan extensions directory and check if the config.json file exists
        // and have property "enabled" set to true
        $extensions = [];
        $directory = dir(base_path('extensions'));
        while (false !== ($entry = $directory->read())) {
            if ($entry == '.' || $entry == '..') {
                continue;
            }
            $extensionPath = base_path('extensions/' . $entry);
            if (is_dir($extensionPath)) {
                $configPath = $extensionPath . '/config.json';
                $infoPath = $extensionPath . '/extension.json';
                if (file_exists($configPath) && file_exists($infoPath)) {
                    $config = json_decode(file_get_contents($configPath), true);
                    $info = json_decode(file_get_contents($infoPath), true);
                    if (true === $config['enabled'] && true === Semver::satisfies(Helper::GetVersion(), $info['ainest_version'])) {
                        $extensions[] = $entry;
                    }
                }
            }
        }

        return $extensions;
    }

    public static function GetExtensionMethodWithAttribute(string $extension, string $attribute, bool $ignore_exclude = false): array
    {
        $extensionPath = base_path('extensions/' . $extension);
        $extensionClass = 'Extensions\\' . $extension . '\\' . $extension;
        $methods = [];

        if (file_exists($extensionPath . '/' . $extension . '.php')) {
            require_once $extensionPath . '/' . $extension . '.php';
            $reflection = new \ReflectionClass($extensionClass);
            $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
            $methods = array_filter($methods, function ($method) use ($attribute, $extension, $ignore_exclude) {
                $attributes = $method->getAttributes($attribute);
                $attribute_instance = $attributes[0]->newInstance();
                if (!$ignore_exclude && self::IdentifierOfAttributeIsExcluded($extension, $attribute_instance->id)) {
                    return false;
                }
                return count($attributes) > 0;
            });
            $methods = array_map(function ($method) use ($attribute) {
                $attributes = $method->getAttributes($attribute);
                $attribute_instance = $attributes[0]->newInstance();
                return [
                    'method' => $method,
                    'attribute' => $attribute_instance,
                    'nscrypted' => Crypt::encryptString("{$method->class}::{$method->getName()}")
                ];
            }, $methods);
        }

        return $methods;
    }

    public static function GetExtensionClassWithAttribute(string $extension, string $attribute, bool $ignore_exclude = false): array
    {
        // scan every class inside folder /extensions/{extension}/
        // and check if the class have the attribute
        $extensionPath = base_path('extensions/' . $extension);
        $extensionClasses = [];
        $directory = dir($extensionPath);

        // loop through all files in the extension directory
        // and check if the file is a php file and the class inside php file has attribute
        while (false !== ($entry = $directory->read())) {
            if ($entry == '.' || $entry == '..') {
                continue;
            }
            $filePath = $extensionPath . '/' . $entry;
            if (is_file($filePath) 
                && pathinfo($filePath, PATHINFO_EXTENSION) == 'php'
                && !str_ends_with($filePath, '.blade.php')) {
                require_once $extensionPath . '/' . $entry;
                $class = "Extensions\\$extension\\" . str_replace('.php', '', $entry);
                $reflection = new \ReflectionClass($class);
                $attributes = $reflection->getAttributes($attribute);
                if (count($attributes) > 0) {
                    $attribute_instance = $attributes[0]->newInstance();
                    if (!$ignore_exclude && self::IdentifierOfAttributeIsExcluded($extension, $attribute_instance->id)) {
                        continue;
                    }
                    $extensionClasses[$class] = [
                        'class' => $class,
                        'livewire_class' => str_replace('.-', '.', str_replace('\\', '.', Helper::CCDC($class))),
                        'attribute' => $attribute_instance
                    ];
                }
            }
        }

        return $extensionClasses;
    }

    public static function IdentifierOfAttributeIsExcluded(string $extension, string $identifier): bool
    {
        $extensionPath = base_path('extensions/' . $extension);
        $configPath = $extensionPath . '/config.json';
        if (file_exists($configPath)) {
            $config = json_decode(file_get_contents($configPath), true);
            return in_array($identifier, $config['exclude_identifiers'] ?? []);
        }
        return true;
    }
}