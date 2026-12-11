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

$category = $product['category'] ?? 'بدون دسته‌بندی';
$stock = (int) $product['stock'];
?>

<section class="container mt-4">

    <?php if (!$product): ?>

        <div class="empty-state">
            <h1>محصول پیدا نشد</h1>
            <a class="btn btn-green" href="<?= BASE_URL ?>/products">
                بازگشت به فروشگاه
            </a>
        </div>

    <?php else: ?>

        <div class="breadcrumb-line">
            <a href="<?= BASE_URL ?>/">خانه</a>
            /
            <a href="<?= BASE_URL ?>/products">فروشگاه</a>
            /
            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <!-- اطلاعات اصلی محصول -->
        <div class="row g-4 product-detail">

            <div class="col-md-5">

                <div class="detail-image">

                    <?php if ($hasDiscount): ?>
                        <span class="discount-badge">
                            <?= $discountPercent ?>٪ تخفیف
                        </span>
                    <?php endif; ?>

                    <img
                        src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                        onerror="this.onerror=null;this.src='<?= BASE_URL ?>/uploads/products/icon.png';"
                    >

                </div>

            </div>

            <div class="col-md-7">

                <small class="text-muted">
                    <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                </small>

                <h1>
                    <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <p class="detail-desc">
                    <?= nl2br(htmlspecialchars(
                        $product['description'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    )) ?>
                </p>

                <div class="detail-price">

                    <strong>
                        <?= number_format($price) ?> ریال
                    </strong>

                    <?php if ($hasDiscount): ?>

                        <del>
                            <?= number_format($oldPrice) ?> ریال
                        </del>

                        <span class="badge text-bg-success">
                            <?= $discountPercent ?>٪ تخفیف
                        </span>

                    <?php endif; ?>

                </div>

                <p class="stock-note">

                    <?php if ($stock > 0): ?>

                        <i class="bi bi-check-circle-fill"></i>
                        موجود در انبار (<?= $stock ?> عدد)

                    <?php else: ?>

                        <i class="bi bi-x-circle-fill"></i>
                        ناموجود

                    <?php endif; ?>

                </p>

                
                <div class="d-flex flex-wrap gap-2">

                    <form action="<?= BASE_URL ?>/cart/add" method="POST">

                        <?= \App\Core\CSRF::field() ?>

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= (int) $product['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="quantity"
                            value="1"
                        >

                        <button type="submit" class="btn btn-green" <?= $stock <= 0 ? 'disabled' : '' ?>>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="19"
                                height="19"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M6 7h12l1 14H5L6 7Z"/>
                                <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                <path d="M12 12v5"/>
                                <path d="M9.5 14.5h5"/>
                            </svg>

                            افزودن به سبد خرید
                        </button>

                    </form>

                    <button type="button" class="btn btn-outline-success" disabled>
                        افزودن به علاقه‌مندی
                    </button>

                </div>


                <div class="product-assurance mt-4">

                    <span>
                        <i class="bi bi-shield-check"></i>
                        ضمانت اصالت کالا
                    </span>

                    <span>
                        <i class="bi bi-truck"></i>
                        ارسال به سراسر ایران
                    </span>

                    <span>
                        <i class="bi bi-arrow-repeat"></i>
                        ۷ روز ضمانت بازگشت
                    </span>

                </div>

            </div>

        </div>

        <!-- معرفی و مشخصات محصول -->
        <div class="content-panel mt-5">

            <h2>معرفی محصول</h2>

            <p>
                <?= nl2br(htmlspecialchars(
                    $product['description'] ?? 'توضیحاتی برای این محصول ثبت نشده است.',
                    ENT_QUOTES,
                    'UTF-8'
                )) ?>
            </p>

            <h3>مشخصات کلی</h3>

            <ul>

                <li>
                    دسته‌بندی:
                    <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                </li>

                <li>
                    کد محصول:
                    <?= htmlspecialchars($product['sku'], ENT_QUOTES, 'UTF-8') ?>
                </li>

                <li>
                    وضعیت موجودی:
                    <?= $stock > 0 ? 'موجود' : 'ناموجود' ?>
                </li>

            </ul>

        </div>

        <!-- محصولات پیشنهادی -->
        <?php if (!empty($relatedProducts)): ?>

            <section class="section-space">

                <div class="section-heading">
                    <div>
                        <h2>محصولات پیشنهادی</h2>
                    </div>
                </div>

                <div class="row row-cols-2 row-cols-md-4 g-3">

                    <?php foreach ($relatedProducts as $other): ?>

                        <?php
                            $otherPrice = (float) $other['price'];
                            $otherOldPrice = (float) $other['old_price'];

                            $otherDiscount = $otherOldPrice > $otherPrice
                                && $otherOldPrice > 0;

                            $otherPercent = $otherDiscount
                                ? round((($otherOldPrice - $otherPrice) / $otherOldPrice) * 100)
                                : 0;

                            $otherImage = !empty($other['image'])
                                ? BASE_URL . '/uploads/products/' . rawurlencode($other['image'])
                                : BASE_URL . '/uploads/products/icon.png';
                        ?>

                        <div class="col">

                            <article class="product-card h-100">

                                <div class="product-image">

                                    <?php if ($otherDiscount): ?>
                                        <span class="discount-badge">
                                            <?= $otherPercent ?>٪
                                        </span>
                                    <?php endif; ?>

                                    <img
                                        src="<?= htmlspecialchars($otherImage, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($other['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='<?= BASE_URL ?>/uploads/products/icon.png';"
                                    >

                                </div>

                                <div class="product-info">

                                    <small>
                                        <?= htmlspecialchars(
                                            $other['category'] ?? 'بدون دسته‌بندی',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </small>

                                    <h3>
                                        <?= htmlspecialchars($other['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <div class="price-row">
                                        <div>
                                            <strong>
                                                <?= number_format($otherPrice) ?> ریال
                                            </strong>

                                            <?php if ($otherDiscount): ?>
                                                <del>
                                                    <?= number_format($otherOldPrice) ?> ریال
                                                </del>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <a
                                        class="btn btn-add"
                                        href="<?= BASE_URL ?>/product/<?= (int) $other['id'] ?>"
                                    >
                                        <i class="bi bi-eye"></i>
                                        مشاهده محصول
                                    </a>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

    <?php endif; ?>

</section>
