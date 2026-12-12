<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

class RoleMiddleware
{
    /**
     * بررسی مجوز نقش کاربر
     */
    public static function handle(array $allowedRoles): bool
    {
        $userRole = Session::get('user_role');

        if (!$userRole) {
            return false;
        }

        return in_array($userRole, $allowedRoles, true);
    }
}
