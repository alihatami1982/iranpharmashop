<!-- views/admin/products/index.php -->
<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>
    <div class="title">
        <h1 id="topTitle">لیست محصولات</h1>
        <p id="topSubtitle">نمای کلی محصولات فروشگاه شما</p>
    </div>
    <div class="search"><span>⌕</span><input placeholder="جستجو در پنل..."></div>
    <button class="icon-btn" aria-label="اعلان‌ها">♧<i class="dot"></i></button>
    <div class="user-top">
        <div class="avatar">م</div>
        <div><b>مدیر فروشگاه</b><small>خوش آمدید</small></div>
    </div>
</header>
            
<section class="page active" id="page-products">
    <div class="table-title">
        <div>
            <h2>فهرست کالاهای آرایشی و بهداشتی فروشگاه</h2>
        </div><button class="btn" onclick="openModal('productModal')">＋ افزودن محصول</button>
    </div>
  
    <div class="card panel">
        <div class="table-wrap">
            <table id="productTable">
                <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>کالا</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>کد کالا</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= $product['id']; ?></td>
                                <td>
                                    <div class="product-cell"><span class="thumb">
                                        <?php
                                        if (!empty($product['image'])) {
                                            ?>
                                                <img src="<?= BASE_URL; ?>/uploads/products/<?= $product['image']; ?>" width="25px"  >
                                            <?php
                                        } else {
                                            ?>
                                                <img src="<?= BASE_URL; ?>/uploads/products/icon.png" width="25px"  >
                                            
                                        <?php
                                        }
                                        ?>
                                        </span><b><?= $product['name']; ?></b>
                                    </div>                                    
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($product['category_name'] ?? 'بدون دسته بندی') ?>
                                    </span>
                                </td>
                                <td><?= number_format($product['price']); ?></td>
                                <td><?= $product['stock']; ?></td>
                                <td><?= $product['sku']; ?></td>
                                <td>
                                    <?php if ((int)$product['is_active'] === 1): ?>

                                        <span class="status active-status">فعال</span>

                                    <?php else: ?>

                                        <span class="status inactive-status">غیرفعال</span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a href="<?= BASE_URL; ?>/admin/products/edit/<?= $product['id']; ?>"
                                    class="btn soft small">
                                        ویرایش
                                    </a>

                                    <?php if ((int)$product['is_active'] === 1): ?>

                                        <button
                                            type="button"
                                            class="btn soft btn-warning change-status"
                                            data-id="<?= $product['id']; ?>"
                                            data-status="0">
                                            غیرفعال‌سازی
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="btn soft btn-success change-status"
                                            data-id="<?= $product['id']; ?>"
                                            data-status="1">
                                            فعال‌سازی
                                        </button>

                                    <?php endif; ?>

                                    <button
                                        type="button"
                                        class="btn soft btn-danger delete-product"
                                        data-id="<?= $product['id']; ?>">
                                        حذف
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">محصولی یافت نشد.</td>
                        </tr>
                    <?php endif; ?>
                 
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- مودال افزودن محصول جدید -->
<div class="modal-backdrop" id="productModal" onclick="backdropClose(event,'productModal')">
    <div class="modal">
        <div class="panel-head">
            <h3>افزودن محصول جدید</h3>
            <button class="mobile-close" onclick="closeModal('productModal')">✕</button>
        </div>
        
        <!-- اضافه کردن تگ فرم -->
        <form id="addProductForm">
            <div class="form-grid">
                <div class="form-group">
                    <label>نام محصول</label>
                    <input class="field" type="text" name="name" id="name" required placeholder="مثلاً کرم آبرسان">
                </div>
                <div class="form-group">
                    <label>دسته‌بندی</label>
                    <select class="field" name="category_id">
                        <option value="">انتخاب کنید...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>">
                                <?= htmlspecialchars($category['display_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>قیمت قدیم (ریال)</label>
                    <input class="field" id="old-price" name="old_price" placeholder="۰">
                </div>
                <div class="form-group">
                    <label for="price">قیمت اصلی (ریال)</label>
                    <input type="number" class="field" id="price" name="price" required>
                </div>
                <div class="form-group"><label>موجودی</label><input class="field" name="stock" placeholder="۰"></div>
                <div class="form-group"><label>کد کالا</label><input class="field" name="sku" placeholder="SKU"></div>
            </div>
            <div class="form-group">
                <label for="description">توضیحات</label>
                <textarea class="field" id="description" name="description" rows="4"></textarea>
            </div>
            <br>
            <div class="form-group">
                <label>تصویر اصلی</label>
                <input type="file" class="field" name="image" accept="image/*" required>
            </div>
            
            <!-- تغییر دکمه از onclick به type="submit" -->
            <button type="submit" class="btn" style="margin-top:15px">ثبت محصول</button>
        </form>
    </div>
</div>

<!-- کد جاوا برای ثبت محصول جدید. -->
<script>
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
        e.preventDefault(); // جلوگیری از رفرش شدن خودکار صفحه

        // جمع‌آوری داده‌ها از فرم
        const formData = new FormData(this);
        fetch('/iran/public/admin/products/store', {
            method: 'POST',
            body: formData
        })

        .then(response => response.json()) // فرض بر این است که سرور JSON برمی‌گرداند
        .then(data => {
            if (data.success) {
                alert('محصول با موفقیت ثبت شد!');
                closeModal('productModal'); // بستن مودال
                this.reset(); // خالی کردن فرم
                location.reload(); // رفرش صفحه برای نمایش محصول جدید در لیست
            } else {
                alert('خطا: ' + (data.message || 'خطایی رخ داد'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('خطا در ارتباط با سرور!');
        });
    });
</script>


<!-- کد جاوا برای حذف کردن محصول. -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.delete-product').forEach(button => {

            button.addEventListener('click', function () {

                const productId = this.dataset.id;

                if (!confirm('آیا از حذف این محصول اطمینان دارید؟')) {
                    return;
                }

                const targetUrl =
                    '<?= BASE_URL ?>/admin/products/delete/' + productId;

                // جلوگیری از کلیک مجدد
                button.disabled = true;

                fetch(targetUrl, {
                    method: 'POST'
                })
                .then(async response => {

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'حذف محصول ناموفق بود.');
                    }

                    return data;
                })
                .then(data => {

                    alert(data.message);

                    // حذف ردیف محصول از جدول
                    const row = button.closest('tr');

                    if (row) {
                        row.remove();
                    }

                })
                .catch(error => {

                    console.error(error);

                    alert('خطا: ' + error.message);

                    button.disabled = false;

                });

            });

        });

    });
</script>

<!-- کد جاوا برای غیرفعال‌سازی محصول و فعال‌سازی مجدد. -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.change-status').forEach(button => {

            button.addEventListener('click', async function () {

                const productId = this.dataset.id;
                const newStatus = this.dataset.status;

                const message = newStatus === '0'
                    ? 'آیا از غیرفعال کردن این محصول اطمینان دارید؟'
                    : 'آیا می‌خواهید این محصول دوباره فعال شود؟';

                if (!confirm(message)) {
                    return;
                }

                button.disabled = true;

                const formData = new FormData();
                formData.append('status', newStatus);

                try {

                    const response = await fetch(
                        '<?= BASE_URL ?>/admin/products/change-status/' + productId,
                        {
                            method: 'POST',
                            body: formData
                        }
                    );

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'تغییر وضعیت ناموفق بود.');
                    }

                    // به‌روزرسانی صفحه برای نمایش دکمه و وضعیت جدید
                    location.reload();

                } catch (error) {

                    alert('خطا: ' + error.message);

                    button.disabled = false;

                }

            });

        });

    });
</script>

       
            
