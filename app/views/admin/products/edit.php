<!-- views/admin/products/index.php -->
<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>
    <div class="title">
        <h1 id="topTitle"><?= $title ?></h1>
        <p id="topSubtitle">ویرایش محصول فروشگاه ایران</p>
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
            <h2>ویرایش <?= htmlspecialchars($product['name']) ?></h2>
        </div>
    </div>

    <div class="card panel">
        <!-- تگ فرم باید بیرون از grid باشد تا ستون‌های داخل آن بتوانند به درستی چیده شوند -->
        <!-- <form id="editProductForm" method="POST"> -->
        <form id="editProductForm" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
            
            <!-- ستون اول (اطلاعات اصلی محصول) -->
            <div class="form-col main-col">
                <h3 class="form-title">اطلاعات محصول</h3>
                
                <!-- شناسه محصول برای ارسال به متد update -->
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                

                <div class="form-group">
                    <label>نام محصول</label>
                    <input type="text" name="name" class="field" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>دسته‌بندی</label>
                    <select name="category_id" class="field" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= ($category['id'] == $product['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['display_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row"> <!-- استفاده از یک ردیف برای قیمت‌ها در دسکتاپ -->
                    <div class="form-group">
                        <label>قیمت قدیم</label>
                        <input type="number" name="old_price" class="field" value="<?= htmlspecialchars($product['old_price']) ?>">
                    </div>
                    <div class="form-group">
                        <label>قیمت جدید</label>
                        <input type="number" name="price" class="field" value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>موجودی</label>
                        <input type="number" name="stock" class="field" value="<?= htmlspecialchars($product['stock']) ?>">
                    </div>
                    <div class="form-group">
                        <label>کد کالا</label>
                        <input type="text" name="sku" class="field" value="<?= htmlspecialchars($product['sku']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>توضیحات</label>
                    <textarea name="description" class="field" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
            </div>

            <!-- ستون دوم (تصویر و موارد جانبی) -->
            <div class="form-col sidebar-col">
                <h3 class="form-title">تصویر</h3>
                
                <div class="form-group text-center">
                    <label>تصویر فعلی</label>
                    <div class="image-preview-container" style="margin-bottom: 15px;">
                        <img src="<?= BASE_URL . '/uploads/products/' . $product['image'] ?>" 
                             alt="Product Image" 
                             style="width: 100%; max-width: 200px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                    </div>
                </div>

                <div class="form-group">
                    <label>تغییر تصویر (اختیاری)</label>
                    <input type="file" name="image" class="field">
                </div>

                <!-- دکمه‌های عملیاتی در ستون دوم یا پایین فرم -->
                <div class="form-actions" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                    <a href="products.php" class="btn btn-secondary">انصراف</a>
                </div>
            </div>

            </div> <!-- پایان form-grid -->
        </form>
</div>

</section>

<script>
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const productId = document.querySelector('input[name="id"]').value;
        const targetUrl = '<?= BASE_URL ?>/admin/products/update/' + productId;

        // console.log("ارسال درخواست به: " + targetUrl);

        fetch(targetUrl, {
            method: 'POST',
            body: formData
        })
        .then(async response => {

    const rawText = await response.text();

    let data;

    try {
        data = JSON.parse(rawText);
    } catch (error) {
        console.error('پاسخ نامعتبر سرور:', rawText);
        throw new Error('پاسخ سرور JSON معتبر نیست.');
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || 'خطا در ذخیره اطلاعات');
    }

    return data;
    })
    .then(data => {

    alert('محصول با موفقیت بروزرسانی شد!');

    // window.location.href = '<?= BASE_URL ?>/admin/products';

    })
    .catch(error => {

    console.error('Error:', error);

    alert('خطا: ' + error.message);

    });
    });
</script>