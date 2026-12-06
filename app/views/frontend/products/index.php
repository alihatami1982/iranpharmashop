<section class="container mt-4">

    <!-- مسیر صفحه -->
    <div class="breadcrumb-line">
        <a href="<?= BASE_URL ?>/">خانه</a> / فروشگاه
    </div>

    <!-- عنوان صفحه -->
    <div class="section-heading">
        <div>
            <h2>همه محصولات</h2>
            <p>محصولات آرایشی، بهداشتی و مراقبتی فروشگاه ایران</p>
        </div>

        <span><?= count($products) ?> محصول</span>
    </div>

    <div class="row g-4">

        <!-- ستون فیلترها -->
        <aside class="col-lg-3">

            <div class="filter-box">

                <h3>دسته‌بندی‌ها</h3>

                <?php foreach ($categories as $c): ?>
                    <a class="filter-link"
                       href="<?= BASE_URL ?>/products?category=<?= (int) $c['id'] ?>">
                        🧴
                        <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>

                <hr>

                <h3>مرتب‌سازی</h3>

                <form method="GET" action="<?= BASE_URL ?>/products">

                    <input
                        type="hidden"
                        name="q"
                        value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <select
                        class="form-select"
                        name="sort"
                        onchange="this.form.submit()"
                    >
                        <option value="">پیش‌فرض</option>

                        <option value="price_asc"
                            <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                            ارزان‌ترین
                        </option>

                        <option value="price_desc"
                            <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                            گران‌ترین
                        </option>
                    </select>

                </form>

            </div>

        </aside>

        <!-- فهرست محصولات -->
        <section class="col-lg-9">

            <div class="row row-cols-2 row-cols-md-3 g-3">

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
                                        <?= htmlspecialchars(
                                            $product['name'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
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

                                    <a class="btn btn-add" href="<?= BASE_URL ?>/product/<?= (int) $product['id'] ?>">
                                        <i class="bi bi-eye"></i>
                                        مشاهده محصول
                                    </a>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h3>محصولی پیدا نشد</h3>
                            <p>عبارت جستجو یا فیلترها را تغییر بده.</p>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </div>

</section>
