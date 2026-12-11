
<?php
$products = $products ?? [];
$total = $total ?? 0;
?>

<section class="checkout-page container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">تکمیل سفارش</h1>
        <p class="text-muted">لطفاً اطلاعات ارسال سفارش خود را وارد کنید.</p>
    </div>

    <form action="<?= BASE_URL ?>/checkout/process" method="POST">

        <?= \App\Core\CSRF::field() ?>

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="checkout-card">

                    <h5 class="checkout-card-title">اطلاعات گیرنده و ارسال</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">نام و نام خانوادگی</label>
                            <input type="text" name="recipient_name"
                                   class="form-control" required maxlength="150"
                                   autocomplete="name" placeholder="نام گیرنده">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">شماره موبایل</label>
                            <input type="tel" name="recipient_mobile"
                                   class="form-control" required maxlength="20"
                                   autocomplete="tel" placeholder="09xxxxxxxxx">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">استان</label>
                            <input type="text" name="province"
                                   class="form-control" required maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">شهر</label>
                            <input type="text" name="city"
                                   class="form-control" required maxlength="100">
                        </div>

                        <div class="col-12">
                            <label class="form-label">کد پستی</label>
                            <input type="text" name="postal_code"
                                   class="form-control" required maxlength="10"
                                   pattern="[0-9]{10}" placeholder="کد پستی ۱۰ رقمی">
                        </div>

                        <div class="col-12">
                            <label class="form-label">نشانی کامل</label>
                            <textarea name="address" class="form-control"
                                      rows="4" required
                                      placeholder="خیابان، کوچه، پلاک و واحد"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">روش ارسال</label>
                            <select name="delivery_method" class="form-select" required>
                                <option value="">انتخاب روش ارسال</option>
                                <option value="courier">پیک (ویژه شهر قم)</option>
                                <option value="post">پست (سایر شهرها)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">توضیحات ارسال (اختیاری)</label>
                            <textarea name="delivery_notes" class="form-control"
                                      rows="2"></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="checkout-card checkout-summary">

                    <h5 class="checkout-card-title">خلاصه سفارش</h5>

                    <?php foreach ($products as $product): ?>
                        <div class="checkout-product">
                            <div>
                                <strong>
                                    <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                                <small>تعداد: <?= (int) $product['quantity'] ?></small>
                            </div>

                            <span>
                                <?= number_format((float) $product['subtotal']) ?> ریال
                            </span>
                        </div>
                    <?php endforeach; ?>

                    <hr>

                    <div class="checkout-total">
                        <span>جمع کل محصولات</span>
                        <strong><?= number_format((float) $total) ?> ریال</strong>
                    </div>

                    <div class="checkout-total">
                        <span>هزینه ارسال</span>
                        <span>فعلاً رایگان</span>
                    </div>

                    <button type="submit" class="btn btn-green w-100 mt-4">
                        ثبت سفارش
                    </button>

                    <a href="<?= BASE_URL ?>/cart"
                       class="btn btn-outline-secondary w-100 mt-2">
                        بازگشت به سبد خرید
                    </a>

                </div>
            </div>

        </div>
    </form>
</section>
