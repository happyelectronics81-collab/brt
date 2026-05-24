<?php

namespace App\Core;

class Config
{
    /** @var array<string,mixed> */
    private static array $cache = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        [$file, $rest] = array_pad(explode('.', $key, 2), 2, null);
        if (!isset(self::$cache[$file])) {
            $path = BASE_PATH . '/config/' . $file . '.php';
            if (!is_file($path)) {
                return $default;
            }
            self::$cache[$file] = require $path;
        }
        $value = self::$cache[$file];
        if ($rest === null) {
            return $value;
        }
        foreach (explode('.', $rest) as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                return $default;
            }
        }
        return $value;
    }
}
