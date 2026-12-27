<?php

declare(strict_types=1);

// جلوگیری از دسترسی مستقیم به فایل‌ها
define('ROOT_PATH', dirname(__DIR__));
define('VIEW_PATH', ROOT_PATH . '/app/Views');
define('PUBLIC_PATH', __DIR__);

use App\Core\Router;
use App\Core\Session;

// لود کردن Autoloader تولید شده توسط Composer
require_once ROOT_PATH . '/vendor/autoload.php';

// لود کردن تنظیمات
require_once ROOT_PATH . '/config/config.php';

// شروع نشست
Session::start();

// شروع عملیات مسیریابی
$router = new Router();

require_once ROOT_PATH . '/routes/web.php';

// اجرای روتر
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
