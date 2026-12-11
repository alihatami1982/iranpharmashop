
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
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1>مدیریت سفارش‌ها</h1>
        <p>مشاهده و پیگیری سفارش‌های مشتریان</p>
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

<section class="page active" id="page-orders">

    <div class="table-title">
        <div>
            <h2>فهرست سفارش‌های فروشگاه</h2>
        </div>
    </div>

    <div class="card panel">

        <div class="table-wrap">

            <table id="orderTable">

                <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>شماره سفارش</th>
                        <th>نام مشتری</th>
                        <th>موبایل</th>
                        <th>مبلغ سفارش</th>
                        <th>وضعیت سفارش</th>
                        <th>وضعیت پرداخت</th>
                        <th>تاریخ ثبت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($orders)): ?>

                    <?php foreach ($orders as $order): ?>

                        <?php
                            $status = $order['status'];
                            $paymentStatus = $order['payment_status'];
                        ?>

                        <tr>

                            <td><?= (int) $order['id']; ?></td>

                            <td>
                                <b>
                                    <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8'); ?>
                                </b>
                            </td>

                            <td>
                                <?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($order['customer_mobile'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                <?= number_format((float) $order['payable_amount']); ?>
                                ریال
                            </td>

                            <td>
                                <span class="status <?= $status === 'cancelled' ? 'inactive-status' : 'active-status'; ?>">
                                    <?= htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>

                            <td>
                                <span class="status <?= $paymentStatus === 'paid' ? 'active-status' : 'inactive-status'; ?>">
                                    <?= htmlspecialchars($paymentLabels[$paymentStatus] ?? $paymentStatus, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                <a
                                    href="<?= BASE_URL; ?>/admin/orders/show/<?= (int) $order['id']; ?>"
                                    class="btn soft small">
                                    مشاهده جزئیات
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center">
                            هنوز سفارشی ثبت نشده است.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>
