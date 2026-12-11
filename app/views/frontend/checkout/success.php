
<?php
$order = $order ?? [];
?>

<section class="container py-5">

    <div class="order-success-card">

        <div class="order-success-icon">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                <circle cx="32" cy="32" r="30" fill="#EAF0E7"/>
                <path d="M19 32L27 40L45 23"
                      stroke="#204D26"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </div>

        <h1>سفارش شما با موفقیت ثبت شد!</h1>

        <p class="text-muted">
            از خرید شما سپاسگزاریم. سفارش شما در انتظار بررسی و پردازش است.
        </p>

        <div class="order-success-details">

            <div>
                <span>شماره سفارش</span>
                <strong>
                    <?= htmlspecialchars($order['order_number']) ?>
                </strong>
            </div>

            <div>
                <span>نام مشتری</span>
                <strong>
                    <?= htmlspecialchars($order['customer_name']) ?>
                </strong>
            </div>

            <div>
                <span>مبلغ محصولات</span>
                <strong>
                    <?= number_format((float) $order['total_amount']) ?> ریال
                </strong>
            </div>

            <div>
                <span>هزینه ارسال</span>
                <strong>
                    <?= number_format((float) $order['shipping_cost']) ?> ریال
                </strong>
            </div>

            <div class="order-success-total">
                <span>مبلغ قابل پرداخت</span>
                <strong>
                    <?= number_format((float) $order['payable_amount']) ?> ریال
                </strong>
            </div>

        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">

            <a href="<?= BASE_URL ?>/products" class="btn btn-green">
                ادامه خرید
            </a>

            <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary">
                بازگشت به صفحه اصلی
            </a>

        </div>

    </div>

</section>
