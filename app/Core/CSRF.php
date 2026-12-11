<?php

declare(strict_types=1);

namespace App\Core;

class CSRF
{
    /**
     * تولید یا دریافت توکن امنیتی
     */
    public static function token(): string
    {
        Session::start();

        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }

    /**
     * بررسی اعتبار توکن
     */
    public static function validate(?string $token): bool
    {
        Session::start();

        if (
            empty($_SESSION['_csrf_token']) ||
            empty($token)
        ) {
            return false;
        }

        return hash_equals(
            $_SESSION['_csrf_token'],
            $token
        );
    }

    /**
     * ساخت فیلد HTML توکن
     */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' .
            htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') .
            '">';
    }
}