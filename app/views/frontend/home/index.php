<!-- اسلایدر پویا -->
<?php if (!empty($slides)): ?>
    <section class="container mt-4">
        <div id="heroSlider" class="carousel slide hero-slider" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <?php foreach ($slides as $index => $slide): ?>
                    <button
                        type="button"
                        data-bs-target="#heroSlider"
                        data-bs-slide-to="<?= $index ?>"
                        class="<?= $index === 0 ? 'active' : '' ?>"
                        <?= $index === 0 ? 'aria-current="true"' : '' ?>
                        aria-label="اسلاید <?= $index + 1 ?>">
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">

                <?php foreach ($slides as $index => $slide): ?>

                    <?php
                    $desktopImage = BASE_URL . '/uploads/sliders/' .
                        rawurlencode($slide['image']);

                    $mobileImage = !empty($slide['image_mobile'])
                        ? BASE_URL . '/uploads/sliders/' . rawurlencode($slide['image_mobile'])
                        : $desktopImage;
                    ?>

                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                        <div class="hero-slide <?= $index === 0 ? 'hero-one' : ($index === 1 ? 'hero-two' : 'hero-three') ?>">

                            <div class="hero-content">

                                <?php if (!empty($slide['eyebrow'])): ?>
                                    <span class="eyebrow">
                                        <?= htmlspecialchars($slide['eyebrow'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php endif; ?>

                                <h2>
                                    <?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>

                                <?php if (!empty($slide['description'])): ?>
                                    <p>
                                        <?= htmlspecialchars($slide['description'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($slide['button_text']) && !empty($slide['button_link'])): ?>
                                    <a
                                        href="<?= htmlspecialchars($slide['button_link'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="btn btn-green"
                                    >
                                        <?= htmlspecialchars($slide['button_text'], ENT_QUOTES, 'UTF-8') ?>
                                        <i class="bi bi-arrow-left"></i>
                                    </a>
                                <?php endif; ?>

                            </div>

                            <div class="hero-image">
                                <picture>
                                    <source
                                        media="(max-width: 767px)"
                                        srcset="<?= htmlspecialchars($mobileImage, ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                    <img
                                        src="<?= htmlspecialchars($desktopImage, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                </picture>
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if (count($slides) > 1): ?>

                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#heroSlider"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#heroSlider"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon"></span>
                </button>

            <?php endif; ?>

        </div>
    </section>
<?php endif; ?>

<?php
    $benefits = [
        [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>',
            'title' => 'ضمانت اصالت کالا',
            'description' => 'خرید با اطمینان'
        ],
        [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h12v12H3z"/><path d="M15 10h4l3 3v5h-7z"/><circle cx="7.5" cy="18" r="2"/><circle cx="18.5" cy="18" r="2"/></svg>',
            'title' => 'ارسال سریع',
            'description' => 'تحویل در سراسر کشور'
        ],
        [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M3 13h4v7H5a2 2 0 0 1-2-2z"/><path d="M17 13h4v5a2 2 0 0 1-2 2h-2z"/><path d="M17 20h-3"/></svg>',
            'title' => 'پشتیبانی مشتریان',
            'description' => 'همراه شما در خرید'
        ],
        [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3z"/><path d="m19 14 1 2.5 2.5 1-2.5 1L19 21l-1-2.5-2.5-1 2.5-1z"/></svg>',
            'title' => 'انتخاب هوشمندانه',
            'description' => 'محصولات منتخب'
        ]
    ];
?>
<section class="container benefits py-4">
    <div class="row g-3">
        <?php foreach ($benefits as $b): ?>
            <div class="col-6 col-lg-3">
                <div class="benefit">
                    <span class="benefit-icon">
                        <?= $b['icon'] ?>
                    </span>
                    <div>
                        <strong><?= $b['title'] ?></strong>
                        <small><?= $b['description'] ?></small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<!-- دسته‌بندی محصولات -->
<section class="container section-space"><div class="section-heading"><div><h2>دسته‌بندی محصولات</h2><p>محصول مورد نظرت را راحت‌تر پیدا کن</p></div><a href="products.php">مشاهده همه <i class="bi bi-arrow-left"></i></a></div><div class="row row-cols-4 row-cols-md-4 row-cols-lg-8 g-3">
    <?php foreach($categories as $cat): ?>
        <div class="col">
            <a href="<?= BASE_URL ?>/category/<?= $cat['slug'] ?>" class="category-item">
            <span>💄</span>
            <strong><?= $cat['name'] ?></strong>
        </a>
        </div>
    <?php endforeach; ?></div></section>
<!-- دو بنر تبلیغاتی -->
<section class="container section-space">
    <div class="row g-3">
        <div class="col-lg-6"><a href="offers.php" class="promo promo-dark"><div><span>فرصت خرید ویژه</span><h3>تا ۵۰٪ تخفیف</h3><b>خرید با تخفیف <i class="bi bi-arrow-left"></i></b></div><img src="https://cdn.modiseh.com/unsafe/medium/nb5224/nb5224_1_.jpg" alt="مراقبت پوست"></a></div>
        <div class="col-lg-6"><a href="category.php?slug=hair" class="promo promo-light"><div><span>روتین مراقبت مو</span><h3>با بهترین محصولات</h3><b>مشاهده محصولات <i class="bi bi-arrow-left"></i></b></div><img src="https://ghasedak.beauty/wp-content/uploads/2024/11/3.jpg" alt="مراقبت مو"></a></div>
    </div>
</section>

<!-- تازه ترین کالاهای فروشگاه -->
<section class="container section-space">

    <div class="section-heading">
        <div>
            <h2>جدیدترین محصولات</h2>
            <p>محصولات منتخب فروشگاه ایران</p>
        </div>

        <a href="<?= BASE_URL ?>/products">
            مشاهده همه <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="row row-cols-2 row-cols-md-4 g-3 g-lg-4">

        <?php if (!empty($products)): ?>

            <?php foreach ($products as $product): ?>

                <?php
                    $price = (float) $product['price'];
                    $oldPrice = (float) $product['old_price'];

                    $hasDiscount = $oldPrice > $price && $oldPrice > 0;

                    $discountPercent = $hasDiscount
                        ? round((($oldPrice - $price) / $oldPrice) * 100)
                        : 0;

                    $image = !empty($product['image'])
                        ? BASE_URL . '/uploads/products/' . rawurlencode($product['image'])
                        : BASE_URL . '/uploads/products/icon.png';
                ?>

                <div class="col">
                    <article class="product-card h-100">

                        <div class="product-image">

                            <?php if ($hasDiscount): ?>
                                <span class="discount-badge">
                                    <?= $discountPercent ?>٪
                                </span>
                            <?php endif; ?>

                            <img
                                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='<?= BASE_URL ?>/uploads/products/icon.png';"
                            >

                        </div>

                        <div class="product-info">

                            <small>
                                <?= htmlspecialchars(
                                    $product['category'] ?? 'بدون دسته‌بندی',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </small>

                            <h3>
                                <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <div class="price-row">
                                <div>
                                    <strong>
                                        <?= number_format($price) ?> ریال
                                    </strong>

                                    <?php if ($hasDiscount): ?>
                                        <del>
                                            <?= number_format($oldPrice) ?> ریال
                                        </del>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <a class="btn btn-add" href="<?= BASE_URL ?>/products">
                                <i class="bi bi-eye"></i>
                                مشاهده محصولات
                            </a>

                        </div>

                    </article>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info">
                    هنوز محصول فعالی برای نمایش ثبت نشده است.
                </div>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- <section class="container section-space"><div class="section-heading"><div><h2>پرفروش‌ترین محصولات</h2><p>انتخاب‌های محبوب مشتریان سبزکالا</p></div><a href="products.php">مشاهده همه <i class="bi bi-arrow-left"></i></a></div><div class="row row-cols-2 row-cols-md-4 g-3 g-lg-4"></div></section> -->
<!-- <section class="container section-space"><div class="brand-strip"><strong>برندهای محبوب</strong><span>L'ORÉAL</span><span>NIVEA</span><span>Neutrogena</span><span>GARNIER</span><span>The Ordinary</span><span>BIODERMA</span></div></section> -->

<!-- <section class="container section-space"><div class="section-heading"><div><h2>مجله و مقالات زیبایی</h2><p>نکته‌ها و راهنماهای کاربردی برای مراقبت بهتر</p></div><a href="blog.php">همه مقالات</a></div><div class="row g-3"><?php foreach($articles as $a): ?><div class="col-md-4"><a class="article-card" href="article.php?id=<?= $a['id'] ?>"><img src="<?= e($a['image']) ?>" alt=""><div><small><?= e($a['category']) ?></small><h3><?= e($a['title']) ?></h3><span>مطالعه مقاله <i class="bi bi-arrow-left"></i></span></div></a></div><?php endforeach; ?></div></section> -->