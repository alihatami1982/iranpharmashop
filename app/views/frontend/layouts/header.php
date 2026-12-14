<?php


\App\Core\Session::start();

$headerUserId = (int) \App\Core\Session::get('user_id', 0);
$headerUserRole = \App\Core\Session::get('user_role');
$headerUserName = \App\Core\Session::get('user_name');

$cartCount = 0;

if ($headerUserId > 0 && $headerUserRole === 'customer') {

    $cartModel = new \App\Models\Cart();
    $cartItems = $cartModel->getItems($headerUserId);

    foreach ($cartItems as $item) {
        $cartCount += (int) $item['quantity'];
    }

} else {

    $headerCart = \App\Core\Session::get('cart', []);

    foreach ($headerCart as $quantity) {
        $cartCount += (int) $quantity;
    }
}


function toman($price) {
    return number_format($price, 0, '.', ',') . ' تومان';
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ایران | فروشگاه آرایشی و بهداشتی</title>
    <meta name="description" content="خرید محصولات آرایشی، بهداشتی و مراقبت پوست و مو از ایران">
    <link href="<?= BASE_URL ?>/assets/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css?v=2" rel="stylesheet">
    
</head>
<body>
    <div class="topbar">
        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center flex-wrap gap-2">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M10 17h4V5H2v12h3"/>
                    <path d="M14 9h4l4 4v4h-3"/>
                    <circle cx="7.5" cy="17.5" r="2.5"/>
                    <circle cx="16.5" cy="17.5" r="2.5"/>
                </svg>
                 ارسال رایگان سفارش‌های بالای یک میلیون تومان
            </span>
            <span class="d-none d-lg-inline">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                 ضمانت اصالت کالا
            </span>
            <span class="d-none d-lg-inline">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M20 7v5h-5"/>
                    <path d="M4 17v-5h5"/>
                    <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12"/>
                    <path d="M4 12l2.8 5a7 7 0 0 0 11.6-2"/>
                </svg>
                 ۷ روز ضمانت بازگشت کالا
            </span>
        </div>
    </div>

    <header class="site-header sticky-top">
        <div class="container">
            <div class="header-main d-flex align-items-center gap-3">
                <button class="btn mobile-menu-btn d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileMenu"
                        aria-label="بازکردن منو">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="26"
                        height="26"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>

                </button>

                <a class="brand" href="<?= BASE_URL ?>/">
                    <span class="brand-mark">
                        <img
                            src="<?= BASE_URL ?>/assets/img/logo.png"
                            alt="لوگوی فروشگاه ایران"
                            class="brand-logo"
                        >
                    </span>
                    <span><strong>ایران</strong><small>زیبایی، حق شماست</small></span>
                </a>

                <form class="search-box d-none d-md-flex flex-grow-1" action="<?= BASE_URL ?>/products" method="get">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                    <input type="search" name="q" class="form-control" placeholder="نام محصول، برند یا دسته‌بندی مورد نظر را جستجو کنید...">
                    <button type="submit" aria-label="جستجو">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M19 12H5"/>
                            <path d="m12 19-7-7 7-7"/>
                        </svg>
                    </button>
                </form>

                <div class="header-actions ms-auto ms-lg-0 d-flex align-items-center gap-3">
                    
                    <?php if ($headerUserId): ?>

                    <a href="<?= BASE_URL ?>/account" class="header-action">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                        <span class="d-none d-xl-inline">
                            <?= htmlspecialchars($headerUserName ?? 'حساب کاربری', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </a>

                    <form action="<?= BASE_URL ?>/logout" method="POST" class="d-inline">
                        <?= \App\Core\CSRF::field() ?>

                        <button type="submit"
                            class="header-action border-0 bg-transparent"
                            style="cursor: pointer;">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>

                            <span class="d-none d-xl-inline">خروج</span>
                        </button>
                    </form>

                    <?php else: ?>

                    <a href="<?= BASE_URL ?>/login" class="header-action">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                        <span class="d-none d-xl-inline">ورود | ثبت‌نام</span>
                    </a>

                    <?php endif; ?>

                    <a href="#" class="header-action">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                        </svg>
                        <span class="d-none d-xl-inline">علاقه‌مندی</span>
                    </a>
                    <a href="<?= BASE_URL ?>/cart" class="header-action cart-link">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 8h14l1 13H4L5 8z"/>
                            <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                        </svg>
                        <span class="d-none d-xl-inline">سبد خرید</span>
                        <b id="cartCount"><?= $cartCount ?></b>
                    </a>
                </div>
            </div>

            <form class="search-box mobile-search d-md-none mb-3" action="<?= BASE_URL ?>/products" method="get">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
                <input type="search" name="q" class="form-control" placeholder="جستجوی محصولات...">
                <button type="submit" aria-label="جستجو">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>
                </button>
            </form>

            <nav class="main-nav d-none d-lg-flex align-items-center">
                <a href="#" class="nav-all">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                    دسته‌بندی کالاها
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="<?= BASE_URL ?>/products?category=<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a>
                <?php endforeach; ?>
                    <a href="#offers" class="nav-sale">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M12 22c4.4 0 7-3 7-7 0-3-2-5-4-7-.2 2-1.2 3-2 3-1-3-2-5-5-7 0 4-3 7-3 11 0 4 2.8 7 7 7z"/>
                            <path d="M12 22c-2 0-3-1.5-3-3.5 0-1.5 1-3 2-4 .5 1.5 1.5 2 2 2.5 1 1 1 3.5-1 5z"/>
                        </svg>
                        پیشنهادهای ویژه
                    </a>
            </nav>
        </div>
    </header>

    <!-- منوی موبایل -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title text-green fw-bold">ایران</h5>
            <button type="button" class="btn-close ms-0" data-bs-dismiss="offcanvas" aria-label="بستن"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-3">
            <?php foreach ($categories as $category): ?>
                <a href="<?= BASE_URL ?>/products?category=<?= (int)$category['id'] ?>" class="mobile-nav-link">🛍️ <?= htmlspecialchars($category['name']) ?></a>
            <?php endforeach; ?>
            <a href="#offers" class="mobile-nav-link text-danger">🔥 پیشنهادهای ویژه</a>
        </div>
    </div>