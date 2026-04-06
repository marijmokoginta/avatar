<?php

declare(strict_types=1);

namespace M2Code\Avatar\Support;

use Throwable;

class AvatarConfig
{
    public static function all(): array
    {
        $config = self::readLaravelAvatarConfig();
        if (!is_array($config)) {
            $config = self::readPackageConfigFile();
        }

        return array_replace_recursive(self::defaults(), is_array($config) ? $config : []);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::all();
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public static function reset(): void
    {
        // No-op: values are loaded on-demand.
    }

    protected static function defaults(): array
    {
        return [
            'default_driver' => 'initial',
            'initial' => [
                'length' => 2,
                'size' => 100,
                'font_size' => 40,
                'background' => 'auto',
            ],
        ];
    }

    protected static function readPackageConfigFile(): ?array
    {
        $path = dirname(__DIR__, 2) . '/config/avatar.php';
        if (!is_file($path)) {
            return null;
        }

        $config = require $path;

        return is_array($config) ? $config : null;
    }

    protected static function readLaravelAvatarConfig(): ?array
    {
        if (!function_exists('config')) {
            return null;
        }

        try {
            $config = config('avatar');
        } catch (Throwable) {
            return null;
        }

        return is_array($config) ? $config : null;
    }
}
