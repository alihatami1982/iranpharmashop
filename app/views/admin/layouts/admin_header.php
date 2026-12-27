<?php

$basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// حذف بخش /iran/public از ابتدای آدرس درخواست
if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
    $requestPath = substr($requestPath, strlen($basePath));
}

// یکسان‌سازی مسیر
$currentPath = '/' . trim($requestPath, '/');

// تشخیص منوی فعال
$isActive = function ($path) use ($currentPath) {
    return $currentPath === $path ||
           strpos($currentPath, rtrim($path, '/') . '/') === 0;
};

?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#075c3b">
    <title>پنل مدیریت فروشگاه | ایران</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/admin_style.css">

</head>

<body>


    
<div class="layout">
    <!-- <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark">س</div>
            <div><b>ایران</b><small>پیشخوان مدیریت فروشگاه</small></div><button class="mobile-close"
                onclick="closeMenu()" aria-label="بستن منو">✕</button>
        </div>
        <div class="nav-label">مدیریت فروشگاه</div>
        <nav class="nav" id="nav">
            <a href="<?= BASE_URL ?>/admin/index">
                <span class="ico">▦</span>داشبورد</a>
            <a href="#" class="active"><span class="ico">▦</span>داشبورد</a>
            <a href="<?= BASE_URL ?>/admin/products">
                <span class="ico">▣</span>
                محصولات
                <span class="count">۱۲۸</span>
            </a>
            <a href="#"><span class="ico">▤</span>دسته‌بندی‌ها</a>
            <a href="#"><span class="ico">🛍</span>سفارش‌ها <span class="count">۱۲</span></a>
            <a href="#"><span class="ico">♙</span>مشتریان</a>
            <a href="#"><span class="ico">▥</span>مدیریت انبار</a>
            <a href="#"><span class="ico">٪</span>تخفیف‌ها</a>
            <a href="#"><span class="ico">▧</span>گزارش‌ها</a>
        </nav>
        <div class="nav-label">امور تکمیلی</div>
        <nav class="nav">
            <a href="#" data-page="brands"><span class="ico">✦</span>مدیریت برندها</a>
            <a href="#" data-page="suppliers"><span class="ico">♧</span>تأمین‌کنندگان</a>
            <a href="#" data-page="reviews"><span class="ico">☆</span>نظرات و امتیازها <span class="count">۷</span></a>
            <a href="#" data-page="returns"><span class="ico">↩</span>مرجوعی‌ها</a>
            <a href="#" data-page="shipping"><span class="ico">🚚</span>روش‌های ارسال</a>
            <a href="#" data-page="payments"><span class="ico">▤</span>درگاه‌های پرداخت</a>
            <a href="#" data-page="content"><span class="ico">▧</span>محتوای سایت</a>
            <a href="#" data-page="staff"><span class="ico">♙</span>کاربران و دسترسی‌ها</a>
        </nav>
        <div class="nav-label">سایر</div>
        <nav class="nav"><a href="#settings" data-page="settings"><span class="ico">⚙</span>تنظیمات فروشگاه</a><a
                href="#support" data-page="support"><span class="ico">ⓘ</span>پشتیبانی</a></nav>
        <div class="side-bottom">
            <div class="profile">
                <div class="avatar">م</div>
                <div><b>مدیر فروشگاه</b><small>دسترسی مدیر کل</small></div>
            </div>
        </div>
    </aside> -->
    <aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-mark">س</div>
        <div>
            <b>ایران</b>
            <small>پیشخوان مدیریت فروشگاه</small>
        </div>
        <button class="mobile-close"
                onclick="closeMenu()"
                aria-label="بستن منو">✕</button>
    </div>

    <div class="nav-label">مدیریت فروشگاه</div>

    <nav class="nav" id="nav">

    <a href="<?= BASE_URL ?>/admin/dashboard"
       class="<?= $isActive('/admin/dashboard') ? 'active' : '' ?>">
        <span class="ico">▦</span>
        داشبورد
    </a>

    <a href="<?= BASE_URL ?>/admin/products"
       class="<?= $isActive('/admin/products') ? 'active' : '' ?>">
        <span class="ico">▣</span>
        محصولات
        <span class="count">۱۲۸</span>
    </a>

    <a href="<?= BASE_URL ?>/admin/categories"
       class="<?= $isActive('/admin/categories') ? 'active' : '' ?>">
        <span class="ico">▤</span>
        دسته‌بندی‌ها
    </a>
    <a href="<?= BASE_URL ?>/admin/orders"
        class="<?= $isActive('/admin/orders') ? 'active' : '' ?>">
        <span class="ico">🛍</span>سفارش‌ها
        <span class="count">۱۲</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/sliders"
        class="<?= $isActive('/admin/sliders') ? 'active' : '' ?>">
        <span class="ico">🖼️</span>اسلایدها
    </a>
</nav>

    <!-- <nav class="nav" id="nav">

        <a href="<?= BASE_URL ?>/admin/dashboard"
           class="<?= $isActive('/admin/dashboard') ? 'active' : '' ?>">
            <span class="ico">▦</span>داشبورد
        </a>

        <a href="<?= BASE_URL ?>/admin/products"
           class="<?= $isActive('/admin/products') ? 'active' : '' ?>">
            <span class="ico">▣</span>محصولات
            <span class="count">۱۲۸</span>
        </a>

        <a href="<?= BASE_URL ?>/admin/categories"
           class="<?= $isActive('/admin/categories') ? 'active' : '' ?>">
            <span class="ico">▤</span>دسته‌بندی‌ها
        </a>

        

        <a href="<?= BASE_URL ?>/admin/customers"
           class="<?= $isActive('/admin/customers') ? 'active' : '' ?>">
            <span class="ico">♙</span>مشتریان
        </a>

        <a href="<?= BASE_URL ?>/admin/inventory"
           class="<?= $isActive('/admin/inventory') ? 'active' : '' ?>">
            <span class="ico">▥</span>مدیریت انبار
        </a>

        <a href="<?= BASE_URL ?>/admin/discounts"
           class="<?= $isActive('/admin/discounts') ? 'active' : '' ?>">
            <span class="ico">٪</span>تخفیف‌ها
        </a>

        <a href="<?= BASE_URL ?>/admin/reports"
           class="<?= $isActive('/admin/reports') ? 'active' : '' ?>">
            <span class="ico">▧</span>گزارش‌ها
        </a>

    </nav> -->

    <!-- <div class="nav-label">امور تکمیلی</div>

    <nav class="nav">

        <a href="<?= BASE_URL ?>/admin/brands"
           class="<?= $isActive('/admin/brands') ? 'active' : '' ?>">
            <span class="ico">✦</span>مدیریت برندها
        </a>

        <a href="<?= BASE_URL ?>/admin/suppliers"
           class="<?= $isActive('/admin/suppliers') ? 'active' : '' ?>">
            <span class="ico">♧</span>تأمین‌کنندگان
        </a>

        <a href="<?= BASE_URL ?>/admin/reviews"
           class="<?= $isActive('/admin/reviews') ? 'active' : '' ?>">
            <span class="ico">☆</span>نظرات و امتیازها
            <span class="count">۷</span>
        </a>

        <a href="<?= BASE_URL ?>/admin/returns"
           class="<?= $isActive('/admin/returns') ? 'active' : '' ?>">
            <span class="ico">↩</span>مرجوعی‌ها
        </a>

        <a href="<?= BASE_URL ?>/admin/shipping"
           class="<?= $isActive('/admin/shipping') ? 'active' : '' ?>">
            <span class="ico">🚚</span>روش‌های ارسال
        </a>

        <a href="<?= BASE_URL ?>/admin/payments"
           class="<?= $isActive('/admin/payments') ? 'active' : '' ?>">
            <span class="ico">▤</span>درگاه‌های پرداخت
        </a>

        <a href="<?= BASE_URL ?>/admin/content"
           class="<?= $isActive('/admin/content') ? 'active' : '' ?>">
            <span class="ico">▧</span>محتوای سایت
        </a>

        <a href="<?= BASE_URL ?>/admin/staff"
           class="<?= $isActive('/admin/staff') ? 'active' : '' ?>">
            <span class="ico">♙</span>کاربران و دسترسی‌ها
        </a>

    </nav> -->

    <div class="nav-label">سایر</div>

    <nav class="nav">

        <a href="<?= BASE_URL ?>/admin/settings"
           class="<?= $isActive('/admin/settings') ? 'active' : '' ?>">
            <span class="ico">⚙</span>تنظیمات فروشگاه
        </a>

        <a href="<?= BASE_URL ?>/admin/support"
           class="<?= $isActive('/admin/support') ? 'active' : '' ?>">
            <span class="ico">ⓘ</span>پشتیبانی
        </a>

    </nav>

    <div class="side-bottom">
        <div class="profile">
            <div class="avatar">م</div>
            <div>
                <b>مدیر فروشگاه</b>
                <small>دسترسی مدیر کل</small>
            </div>
        </div>

        <form action="<?= BASE_URL ?>/logout" method="POST">
            <input
                type="hidden"
                name="_csrf_token"
                value="<?= htmlspecialchars(\App\Core\CSRF::token()) ?>"
            >

            <button type="submit" class="btn btn-outline-danger w-100 mt-3">
                خروج از حساب
            </button>
        </form>
    </div>

</aside>
<div class="overlay" id="overlay" onclick="closeMenu()"></div>
<main class="main">