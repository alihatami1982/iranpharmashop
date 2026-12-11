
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
    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">
            سبد خرید با موفقیت به‌روزرسانی شد.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['removed'])): ?>
        <div class="alert alert-success">
            محصول از سبد خرید حذف شد.
        </div>
    <?php endif; ?>

    <?php if (!empty($products)): ?>

        <div class="row g-4">

            <!-- فهرست محصولات -->
            <div class="col-lg-8">

                
                <form action="<?= BASE_URL ?>/cart/update" method="POST">

                    <?= \App\Core\CSRF::field() ?>

                    <div class="table-responsive">

                        <table class="table cart-table align-middle">

                            <thead>
                                <tr>
                                    <th>محصول</th>
                                    <th>قیمت</th>
                                    <th>تعداد</th>
                                    <th>جمع</th>
                                    <th></th>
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
                                            <?= number_format((float) $item['price']) ?> ریال
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                class="form-control qty-input"
                                                name="qty[<?= (int) $item['id'] ?>]"
                                                value="<?= (int) $item['quantity'] ?>"
                                                min="1"
                                                max="<?= min(99, (int) $item['stock']) ?>"
                                                required
                                            >
                                        </td>

                                        <td>
                                            <strong>
                                                <?= number_format((float) $item['subtotal']) ?> ریال
                                            </strong>
                                        </td>

                                        <td>
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                formaction="<?= BASE_URL ?>/cart/remove"
                                                name="product_id"
                                                value="<?= (int) $item['id'] ?>"
                                                formnovalidate
                                                title="حذف محصول"
                                                onclick="return confirm('آیا از حذف این محصول مطمئن هستید؟');"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="18"
                                                    height="18"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >
                                                    <path d="M3 6h18"/>
                                                    <path d="M8 6V4h8v2"/>
                                                    <path d="m19 6-1 14H6L5 6"/>
                                                    <path d="M10 11v5"/>
                                                    <path d="M14 11v5"/>
                                                </svg>
                                            </button>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                    <button type="submit" class="btn btn-outline-success mt-3">
                        به‌روزرسانی سبد خرید
                    </button>

                </form>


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
