<?php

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"> -->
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
                <button class="btn mobile-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="بازکردن منو">
                    <i class="bi bi-list fs-3"></i>
                </button>

                <a class="brand" href="<?= BASE_URL ?>/">
                    <span class="brand-mark"><i class="bi bi-leaf-fill"></i></span>
                    <span><strong>ایران</strong><small>زیبایی، حق شماست</small></span>
                </a>

                <form class="search-box d-none d-md-flex flex-grow-1" action="<?= BASE_URL ?>/products" method="get">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" class="form-control" placeholder="نام محصول، برند یا دسته‌بندی مورد نظر را جستجو کنید...">
                    <button type="submit" aria-label="جستجو"><i class="bi bi-arrow-left"></i></button>
                </form>

                <div class="header-actions ms-auto ms-lg-0 d-flex align-items-center gap-3">
                    <a href="#" class="header-action"><i class="bi bi-person"></i><span class="d-none d-xl-inline">ورود | ثبت‌نام</span></a>
                    <a href="#" class="header-action"><i class="bi bi-heart"></i><span class="d-none d-xl-inline">علاقه‌مندی</span></a>
                    <a href="#" class="header-action cart-link"><i class="bi bi-bag"></i><span class="d-none d-xl-inline">سبد خرید</span><b id="cartCount">0</b></a>
                </div>
            </div>

            <form class="search-box mobile-search d-md-none mb-3" action="<?= BASE_URL ?>/products" method="get">
                <i class="bi bi-search"></i>
                <input type="search" name="q" class="form-control" placeholder="جستجوی محصولات...">
                <button type="submit" aria-label="جستجو"><i class="bi bi-arrow-left"></i></button>
            </form>

            <nav class="main-nav d-none d-lg-flex align-items-center">
                <a href="#" class="nav-all"><i class="bi bi-list"></i> دسته‌بندی کالاها</a>
                <?php foreach ($categories as $category): ?>
                    <a href="<?= BASE_URL ?>/products?category=<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a>
                <?php endforeach; ?>
                <a href="#offers" class="nav-sale"><i class="bi bi-fire"></i> پیشنهادهای ویژه</a>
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