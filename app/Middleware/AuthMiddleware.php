<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

class AuthMiddleware
{
    /**
     * بررسی ورود کاربر
     */
    public static function handle(): bool
    {
        if (!Session::has('user_id')) {
            return false;
        }

        return true;
    }
}
