<?php

declare(strict_types=1);

final class Csrf
{
    private const KEY = '_csrf';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY]) || !is_string($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::KEY];
    }

    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');

        return '<input type="hidden" name="_csrf" value="' . $token . '">';
    }

    public static function check(mixed $token): bool
    {
        $saved = $_SESSION[self::KEY] ?? '';

        if (!is_string($token) || !is_string($saved) || $saved === '') {
            return false;
        }

        return hash_equals($saved, $token);
    }
}
