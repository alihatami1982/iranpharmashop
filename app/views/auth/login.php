<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h3 class="text-center mb-2">ورود به حساب کاربری</h3>

                    <p class="text-center text-muted mb-4">
                        برای ادامه شماره موبایل و رمز عبور خود را وارد کنید.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/login/authenticate" method="POST">

                        <?= \App\Core\CSRF::field() ?>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">
                                شماره موبایل
                            </label>

                            <input
                                type="tel"
                                class="form-control"
                                id="mobile"
                                name="mobile"
                                value="<?= htmlspecialchars($mobile ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="09123456789"
                                maxlength="11"
                                required
                                autocomplete="username"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                رمز عبور
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                            >
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            ورود
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
