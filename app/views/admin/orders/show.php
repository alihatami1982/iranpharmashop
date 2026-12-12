
<?php

$statusLabels = [
    'pending'    => 'در انتظار بررسی',
    'processing' => 'در حال پردازش',
    'shipped'    => 'ارسال شده',
    'delivered'  => 'تحویل شده',
    'cancelled'  => 'لغو شده'
];

$paymentLabels = [
    'unpaid'   => 'پرداخت نشده',
    'paid'     => 'پرداخت شده',
    'refunded' => 'بازپرداخت شده'
];

$deliveryLabels = [
    'courier' => 'پیک',
    'post'    => 'پست'
];

?>

<header class="welcome">

    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1>جزئیات سفارش</h1>
        <p>مشاهده اطلاعات سفارش و مشتری</p>
    </div>

    <div class="search">
        <span>⌕</span>
        <input placeholder="جستجو در پنل...">
    </div>

    <button class="icon-btn" aria-label="اعلان‌ها">♧<i class="dot"></i></button>

    <div class="user-top">
        <div class="avatar">م</div>
        <div>
            <b>مدیر فروشگاه</b>
            <small>خوش آمدید</small>
        </div>
    </div>

</header>

<section class="page active">

    <div class="table-title">
        <div>
            <h2>
                سفارش شماره:
                <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8'); ?>
            </h2>
        </div>

        <a href="<?= BASE_URL; ?>/admin/orders" class="btn soft">
            بازگشت به سفارش‌ها
        </a>
    </div>

    <!-- اطلاعات اصلی سفارش -->
    <div class="card panel" style="padding:20px; margin-bottom:20px;">

        <h3>اطلاعات سفارش</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>نام مشتری</label>
                <p><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="form-group">
                <label>شماره موبایل</label>
                <p><?= htmlspecialchars($order['customer_mobile'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="form-group">
                <label>تاریخ ثبت</label>
                <p><?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="form-group">
                <label>وضعیت پرداخت</label>
                <p><?= htmlspecialchars($paymentLabels[$order['payment_status']] ?? $order['payment_status'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

        </div>

        <hr>

        <div class="form-grid">

            <div class="form-group">
                <label>مبلغ کل محصولات</label>
                <p><?= number_format((float) $order['total_amount']); ?> ریال</p>
            </div>

            <div class="form-group">
                <label>هزینه ارسال</label>
                <p><?= number_format((float) $order['shipping_cost']); ?> ریال</p>
            </div>

            <div class="form-group">
                <label>مبلغ قابل پرداخت</label>
                <p>
                    <strong>
                        <?= number_format((float) $order['payable_amount']); ?> ریال
                    </strong>
                </p>
            </div>

        </div>

    </div>

    <!-- اقلام سفارش -->
    <div class="card panel" style="padding:20px; margin-bottom:20px;">

        <h3>محصولات سفارش</h3>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>نام محصول</th>
                        <th>کد کالا</th>
                        <th>قیمت واحد</th>
                        <th>تعداد</th>
                        <th>مبلغ کل</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($items)): ?>

                        <?php foreach ($items as $item): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['product_sku'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= number_format((float) $item['unit_price']); ?> ریال
                                </td>

                                <td><?= (int) $item['quantity']; ?></td>

                                <td>
                                    <?= number_format((float) $item['subtotal']); ?> ریال
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                محصولی برای این سفارش ثبت نشده است.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- نشانی گیرنده -->
    <div class="card panel" style="padding:20px; margin-bottom:20px;">

        <h3>اطلاعات ارسال</h3>

        <?php if (!empty($address)): ?>

            <div class="form-grid">

                <div class="form-group">
                    <label>نام گیرنده</label>
                    <p><?= htmlspecialchars($address['recipient_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

                <div class="form-group">
                    <label>موبایل گیرنده</label>
                    <p><?= htmlspecialchars($address['recipient_mobile'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

                <div class="form-group">
                    <label>استان</label>
                    <p><?= htmlspecialchars($address['province'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

                <div class="form-group">
                    <label>شهر</label>
                    <p><?= htmlspecialchars($address['city'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

                <div class="form-group">
                    <label>کد پستی</label>
                    <p><?= htmlspecialchars($address['postal_code'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

                <div class="form-group">
                    <label>روش ارسال</label>
                    <p><?= htmlspecialchars($deliveryLabels[$address['delivery_method']] ?? $address['delivery_method'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>

            </div>

            <div class="form-group">
                <label>نشانی کامل</label>
                <p><?= nl2br(htmlspecialchars($address['address'], ENT_QUOTES, 'UTF-8')); ?></p>
            </div>

            <div class="form-group">
                <label>توضیحات ارسال</label>
                <p><?= htmlspecialchars($address['delivery_notes'] ?: 'بدون توضیحات', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

        <?php else: ?>

            <p>اطلاعات نشانی برای این سفارش ثبت نشده است.</p>

        <?php endif; ?>

    </div>

    <!-- تغییر وضعیت سفارش -->
    <div class="card panel" style="padding:20px;">

        <h3>مدیریت وضعیت سفارش</h3>

        <p>
            وضعیت فعلی:
            <strong>
                <?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status'], ENT_QUOTES, 'UTF-8'); ?>
            </strong>
        </p>

        <form action="<?= BASE_URL; ?>/admin/orders/update-status/<?= (int) $order['id']; ?>" method="POST">
            <?= \App\Core\CSRF::field(); ?>

            <div class="form-group" style="max-width:350px;">

                <label for="status">تغییر وضعیت سفارش</label>

                <select name="status" id="status" class="field" required>

                    <?php foreach ($statusLabels as $value => $label): ?>

                        <option
                            value="<?= $value; ?>"
                            <?= $order['status'] === $value ? 'selected' : ''; ?>
                        >
                            <?= $label; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="btn">
                ذخیره تغییرات
            </button>

        </form>

    </div>

</section>
