<?php
declare(strict_types=1);

namespace App\Core;

final class Settings
{
    private static ?array $settings = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        $environmentKey = strtoupper(str_replace('.', '_', $key));
        $environmentValue = getenv($environmentKey);
        if ($environmentValue !== false && $environmentValue !== '') {
            return $environmentValue;
        }

        $value = self::all();
        foreach (explode('.', $key) as $segment) {
            if (!\is_array($value) || !\array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    private static function all(): array
    {
        if (self::$settings !== null) {
            return self::$settings;
        }

        $settingsFile = dirname(__DIR__, 2) . '/config/hosting.php';
        if (!\is_file($settingsFile)) {
            self::$settings = [];
            return self::$settings;
        }

        $settings = require $settingsFile;
        if (!\is_array($settings)) {
            throw new \RuntimeException('The hosting configuration must return an array.');
        }

        self::$settings = $settings;
        return self::$settings;
    }
}
