
<?php

$products = $products ?? [];
$total = (float) ($total ?? 0);

?>

<main class="container page-wrap">

    <div class="breadcrumb-line">
        <a href="<?= BASE_URL ?>/">خانه</a>
        /
        سبد خرید
    </div>

    <div class="page-heading">
        <div>
            <h1>سبد خرید شما</h1>
            <p>محصولات انتخاب‌شده را بررسی کنید.</p>
        </div>
    </div>

    <?php if (isset($_GET['added'])): ?>

        <div class="alert alert-success">
            محصول با موفقیت به سبد خرید اضافه شد.
        </div>

    <?php endif; ?>

    <?php if (!empty($products)): ?>

        <div class="row g-4">

            <!-- فهرست محصولات -->
            <div class="col-lg-8">

                <div class="table-responsive">

                    <table class="table cart-table align-middle">

                        <thead>
                            <tr>
                                <th>محصول</th>
                                <th>قیمت</th>
                                <th>تعداد</th>
                                <th>جمع</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($products as $item): ?>

                                <?php
                                    $image = !empty($item['image'])
                                        ? BASE_URL . '/uploads/products/' . rawurlencode($item['image'])
                                        : BASE_URL . '/uploads/products/icon.png';
                                ?>

                                <tr>

                                    <td>
                                        <div class="cart-product">

                                            <img
                                                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                onerror="this.onerror=null;this.src='<?= BASE_URL ?>/uploads/products/icon.png';"
                                            >

                                            <a href="<?= BASE_URL ?>/product/<?= (int) $item['id'] ?>">
                                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>

                                        </div>
                                    </td>

                                    <td>
                                        <?= number_format((float) $item['price']) ?>
                                        ریال
                                    </td>

                                    <td>
                                        <span class="cart-quantity">
                                            <?= (int) $item['quantity'] ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= number_format((float) $item['subtotal']) ?>
                                            ریال
                                        </strong>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <a
                    href="<?= BASE_URL ?>/products"
                    class="btn btn-outline-success mt-3"
                >
                    ادامه خرید
                </a>

            </div>

            <!-- خلاصه سفارش -->
            <div class="col-lg-4">

                <div class="summary-box">

                    <h3>خلاصه سفارش</h3>

                    <div class="summary-row">
                        <span>جمع کالاها</span>
                        <strong>
                            <?= number_format($total) ?> ریال
                        </strong>
                    </div>

                    <div class="summary-row">
                        <span>هزینه ارسال</span>
                        <strong>در مرحله بعد محاسبه می‌شود</strong>
                    </div>

                    <hr>

                    <div class="summary-total">
                        <span>مبلغ قابل پرداخت</span>
                        <strong>
                            <?= number_format($total) ?> ریال
                        </strong>
                    </div>

                    <button
                        type="button"
                        class="btn btn-green w-100 mt-3"
                        disabled
                    >
                        ادامه فرایند خرید
                    </button>

                </div>

            </div>

        </div>

    <?php else: ?>

        <div class="empty-state">

            <div class="empty-state-icon">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="52"
                    height="52"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M6 7h12l1 14H5L6 7Z"/>
                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                </svg>
            </div>

            <h2>سبد خرید شما خالی است</h2>

            <p>
                هنوز محصولی به سبد خرید اضافه نکرده‌اید.
            </p>

            <a href="<?= BASE_URL ?>/products" class="btn btn-green">
                مشاهده محصولات
            </a>

        </div>

    <?php endif; ?>

</main>
