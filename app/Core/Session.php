<?php

declare(strict_types=1);

namespace App\Core;

class Session
{
    /*** شروع نشست */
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
     * تغییر شناسه نشست برای جلوگیری از Session Fixation
     */
    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true);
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

   
    /**
     * پایان نشست کاربر با حفظ سبد مهمان
     */
    public static function destroy(): void
    {
        self::start();

        // فقط سبد مهمان حفظ می‌شود؛
        // سبد مشتری در دیتابیس نگهداری می‌شود.
        $cart = [];

        if (!isset($_SESSION['user_id'])) {
            $cart = $_SESSION['cart'] ?? [];
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        session_destroy();

        // شروع نشست جدید
        session_start();
        session_regenerate_id(true);

        // بازگرداندن سبد مهمان در صورت وجود
        if (!empty($cart)) {
            $_SESSION['cart'] = $cart;
        }
    }
 
   
}
