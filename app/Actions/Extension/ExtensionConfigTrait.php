<?php

namespace App\Actions\Extension;

trait ExtensionConfigTrait
{
    private array $config;

    public function getExtensionName()
    {
        $class = get_class($this);
        return str_replace("Extensions\\", '', substr($class, 0, strrpos($class, '\\')));
    }

    public function loadConfig()
    {
        if (isset($this->config))
            return;
        $this->config = json_decode(file_get_contents(base_path("extensions/{$this->getExtensionName()}/config.json")), true) ?? [];
    }

    public function saveConfig()
    {
        file_put_contents(base_path("extensions/{$this->getExtensionName()}/config.json"), json_encode($this->config, JSON_PRETTY_PRINT));
    }

    public function getConfig(string $key, $default = null)
    {
        $this->loadConfig();
        return $this->config[$key] ?? $default;
    }

    public function setConfig(string $key, $value)
    {
        $this->loadConfig();
        $this->config[$key] = $value;
        $this->saveConfig();
    }

    public function hasConfig(string $key): bool
    {
        $this->loadConfig();
        return isset($this->config[$key]);
    }

    public function forgetConfig(string $key)
    {
        $this->loadConfig();
        unset($this->config[$key]);
        $this->saveConfig();
    }

    public function excludeIdentifierHas(string $identifier): bool
    {
        $this->loadConfig();
        return isset($this->config['exclude_identifiers']) && in_array($identifier, $this->config['exclude_identifiers']);
    }

    public function excludeIdentifierHasNot(string $identifier): bool
    {
        return !$this->excludeIdentifierHas($identifier);
    }

    public function excludeIdentifierSet(string $identifier)
    {
        $this->loadConfig();
        if (!isset($this->config['exclude_identifiers'])) {
            $this->config['exclude_identifiers'] = [];
        }

        if (in_array($identifier, $this->config['exclude_identifiers'])) {
            return; // Identifier already exists, no need to add it again
        }

        $this->config['exclude_identifiers'][] = $identifier;
        $this->saveConfig();
    }

    public function excludeIdentifierUnset(string $identifier)
    {
        $this->loadConfig();
        if (!isset($this->config['exclude_identifiers'])) {
            return;
        }

        $this->config['exclude_identifiers'] = array_values(array_filter($this->config['exclude_identifiers'], function ($value) use ($identifier) {
            return $value !== $identifier;
        }));

        $this->saveConfig();
    }
}
