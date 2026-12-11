<?php

declare(strict_types=1);

namespace App\Core;

class Session
{
    /**
     * شروع نشست
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (headers_sent()) {
            throw new \RuntimeException(
                'Session cannot start because headers have already been sent.'
            );
        }

        session_start();
    }

    /**
     * ذخیره مقدار در نشست
     */
    public static function set(string $key, mixed $value): void
    {
        self::start();

        $_SESSION[$key] = $value;
    }

    /**
     * دریافت مقدار از نشست
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();

        return $_SESSION[$key] ?? $default;
    }

    /**
     * حذف مقدار از نشست
     */
    public static function remove(string $key): void
    {
        self::start();

        unset($_SESSION[$key]);
    }

    /**
     * بررسی وجود مقدار
     */
    public static function has(string $key): bool
    {
        self::start();

        return isset($_SESSION[$key]);
    }
}