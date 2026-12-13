<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;
use PDO;

class AuthController extends Controller
{
    /*** نمایش فرم ورود*/
    public function login(): void
    {
        $this->render(
            'auth/login',
            [
                'pageTitle' => 'ورود به حساب کاربری'
            ],
            'frontend/layouts/main'
        );
    }

    /*** پردازش ورود کاربر*/
    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(403);
            exit('درخواست نامعتبر است. لطفاً صفحه را دوباره بارگذاری کنید.');
        }

        $mobile = trim($_POST['mobile'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($mobile === '' || $password === '') {
            $this->render(
                'auth/login',
                [
                    'pageTitle' => 'ورود به حساب کاربری',
                    'error' => 'شماره موبایل و رمز عبور را وارد کنید.',
                    'mobile' => $mobile
                ]
            );
            return;
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("
            SELECT id, first_name, last_name, mobile, password, role, is_active
            FROM users
            WHERE mobile = :mobile
            LIMIT 1
        ");

        $stmt->execute(['mobile' => $mobile]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$user ||
            !(int) $user['is_active'] ||
            !password_verify($password, $user['password'])
        ) {
            $this->render(
                'auth/login',
                [
                    'pageTitle' => 'ورود به حساب کاربری',
                    'error' => 'شماره موبایل یا رمز عبور صحیح نیست.',
                    'mobile' => $mobile
                ]
            );
            return;
        }

        Session::regenerate();

        Session::set('user_id', (int) $user['id']);
        Session::set('user_role', $user['role']);
        Session::set('user_name', $user['first_name'] . ' ' . $user['last_name']);

        $update = $db->prepare("
            UPDATE users
            SET last_login_at = NOW()
            WHERE id = :id
        ");

        $update->execute(['id' => $user['id']]);

        if ($user['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard');
            exit;
        }

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    /*** خروج کاربر*/
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(403);
            exit('درخواست نامعتبر است. لطفاً صفحه را دوباره بارگذاری کنید.');
        }

        Session::destroy();

        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
