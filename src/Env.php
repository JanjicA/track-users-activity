<?php

declare(strict_types=1);

class Env
{
    public static function load(string $path): void {
        if (!file_exists($path)) {
            throw new Exception("Missing .env file");
        }

        $lines = file ($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            throw new Exception("Failed to read .env file");
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
            $_ENV[trim($name)] = trim($value);
        }
    }

    public static function get(string $key): string {
        $value = $_ENV[$key] ?? null;
        if ($value === null) {
            throw new Exception("Missing environment variable: $key");
        }

        return $value;
    }
}