<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;
use App\Models\Cart;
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

    /*** نمایش فرم ثبت‌نام مشتری*/
    public function register(): void
    {
        $this->render(
            'auth/register',
            [
                'pageTitle' => 'ایجاد حساب کاربری'
            ],
            'frontend/layouts/main'
        );
    }


    /*** پردازش ثبت‌نام مشتری*/
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(403);
            exit('درخواست نامعتبر است. لطفاً صفحه را دوباره بارگذاری کنید.');
        }

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $birthDate = trim($_POST['birth_date'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        $old = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'mobile' => $mobile,
            'email' => $email,
            'birth_date' => $birthDate
        ];

        $error = null;

        if (
            $firstName === '' ||
            $lastName === '' ||
            $mobile === '' ||
            $password === '' ||
            $passwordConfirmation === ''
        ) {
            $error = 'لطفاً تمام فیلدهای الزامی را تکمیل کنید.';
        } elseif (!preg_match('/^09\d{9}$/', $mobile)) {
            $error = 'شماره موبایل معتبر نیست.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'آدرس ایمیل معتبر نیست.';
        } elseif ($password !== $passwordConfirmation) {
            $error = 'رمز عبور و تکرار آن یکسان نیستند.';
        } elseif (strlen($password) < 8) {
            $error = 'رمز عبور باید حداقل ۸ کاراکتر باشد.';
        }

        if ($error !== null) {
            $this->render(
                'auth/register',
                [
                    'pageTitle' => 'ایجاد حساب کاربری',
                    'error' => $error,
                    'old' => $old
                ],
                'frontend/layouts/main'
            );
            return;
        }

        $db = Database::getInstance()->getConnection();

        $check = $db->prepare("
            SELECT id
            FROM users
            WHERE mobile = :mobile
            LIMIT 1
        ");
        $check->execute(['mobile' => $mobile]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            $error = 'این شماره موبایل قبلاً ثبت شده است.';
        }

        if ($error === null && $email !== '') {
            $check = $db->prepare("
                SELECT id
                FROM users
                WHERE email = :email
                LIMIT 1
            ");
            $check->execute(['email' => $email]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {
                $error = 'این ایمیل قبلاً ثبت شده است.';
            }
        }

        if ($error !== null) {
            $this->render(
                'auth/register',
                [
                    'pageTitle' => 'ایجاد حساب کاربری',
                    'error' => $error,
                    'old' => $old
                ],
                'frontend/layouts/main'
            );
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("
            INSERT INTO users (
                first_name,
                last_name,
                birth_date,
                mobile,
                email,
                password,
                role,
                is_active
            ) VALUES (
                :first_name,
                :last_name,
                :birth_date,
                :mobile,
                :email,
                :password,
                'customer',
                1
            )
        ");

        $stmt->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'birth_date' => $birthDate !== '' ? $birthDate : null,
            'mobile' => $mobile,
            'email' => $email !== '' ? $email : null,
            'password' => $passwordHash
        ]);

        header('Location: ' . BASE_URL . '/login?registered=1');
        exit;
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

        // ادغام سبد مهمان با سبد دیتابیسی مشتری
        if ($user['role'] === 'customer') {

            $sessionCart = Session::get('cart', []);

            if (!empty($sessionCart)) {
                $cartModel = new Cart();

                $cartModel->mergeSessionCart(
                    (int) $user['id'],
                    $sessionCart
                );

                // حذف سبد موقت پس از ادغام موفق
                Session::remove('cart');
            }
        }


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
