```php
<?php

use App\Core\CSRF;

$error = $error ?? null;
$old = $old ?? [];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h1 class="h4 text-center mb-4">
                        ایجاد حساب کاربری
                    </h1>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/register/store" method="POST">

                        <?= CSRF::field() ?>

                        <div class="mb-3">
                            <label for="first_name" class="form-label">نام</label>
                            <input
                                type="text"
                                name="first_name"
                                id="first_name"
                                class="form-control"
                                value="<?= htmlspecialchars($old['first_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="form-label">نام خانوادگی</label>
                            <input
                                type="text"
                                name="last_name"
                                id="last_name"
                                class="form-control"
                                value="<?= htmlspecialchars($old['last_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">شماره موبایل</label>
                            <input
                                type="tel"
                                name="mobile"
                                id="mobile"
                                class="form-control"
                                value="<?= htmlspecialchars($old['mobile'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="09123456789"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">ایمیل (اختیاری)</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="birth_date" class="form-label">تاریخ تولد (اختیاری)</label>
                            <input
                                type="date"
                                name="birth_date"
                                id="birth_date"
                                class="form-control"
                                value="<?= htmlspecialchars($old['birth_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">رمز عبور</label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                تکرار رمز عبور
                            </label>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            ثبت‌نام
                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        قبلاً ثبت‌نام کرده‌اید؟
                        <a href="<?= BASE_URL ?>/login">ورود به حساب</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>
```