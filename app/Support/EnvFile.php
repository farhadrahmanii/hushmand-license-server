<?php

namespace App\Support;

class EnvFile
{
    public static function path(): string
    {
        return base_path('.env');
    }

    public static function get(string $key): ?string
    {
        if (! is_file(self::path())) {
            return null;
        }

        $lines = file(self::path(), FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return null;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (! str_contains($line, '=')) {
                continue;
            }

            [$name, $value] = explode('=', $line, 2);
            if (trim($name) === $key) {
                return self::unquote(trim($value));
            }
        }

        return null;
    }

    public static function ensure(string $key, string $value): bool
    {
        $current = self::get($key);
        if ($current !== null && $current !== '') {
            return false;
        }

        return self::set($key, $value);
    }

    public static function set(string $key, string $value): bool
    {
        $path = self::path();
        if (! is_file($path)) {
            return false;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return false;
        }

        $line = $key.'='.self::quote($value);
        $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $line, $content);
        } else {
            $content = rtrim($content)."\n".$line."\n";
        }

        file_put_contents($path, $content);
        self::syncRuntime($key, $value);

        return true;
    }

    public static function syncRuntime(string $key, string $value): void
    {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    private static function quote(string $value): string
    {
        if ($value === '' || preg_match('/[\s#=@\'"]/', $value)) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }

    private static function unquote(string $value): string
    {
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        return str_replace('\\"', '"', $value);
    }
}
