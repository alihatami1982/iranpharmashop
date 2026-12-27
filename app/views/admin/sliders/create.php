<?php
$e = static fn($value): string =>
    htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1 id="topTitle">افزودن اسلایدر</h1>
        <p id="topSubtitle">ثبت اسلاید جدید برای صفحه اصلی فروشگاه</p>
    </div>

    <div class="search">
        <span>⌕</span>
        <input placeholder="جستجو در پنل...">
    </div>

    <button class="icon-btn" aria-label="اعلان‌ها">♧<i class="dot"></i></button>

    <div class="user-top">
        <div class="avatar">م</div>
        <div><b>مدیر فروشگاه</b><small>خوش آمدید</small></div>
    </div>
</header>

<section class="page active">

    <div class="table-title">
        <div>
            <h2>اطلاعات اسلاید جدید</h2>
        </div>

        <a href="<?= BASE_URL ?>/admin/sliders" class="btn soft">
            بازگشت به فهرست
        </a>
    </div>

    <div class="card panel">
        <form
            method="POST"
            action="<?= BASE_URL ?>/admin/sliders/store"
            enctype="multipart/form-data"
        >

            <div class="form-grid">

                <div class="form-group">
                    <label for="eyebrow">متن بالای عنوان</label>
                    <input
                        class="field"
                        type="text"
                        id="eyebrow"
                        name="eyebrow"
                        maxlength="150"
                        placeholder="مثلاً پیشنهاد ویژه"
                    >
                </div>

                <div class="form-group">
                    <label for="title">عنوان اصلی *</label>
                    <input
                        class="field"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        required
                        placeholder="عنوان اسلایدر"
                    >
                </div>

                <div class="form-group">
                    <label for="button_text">متن دکمه</label>
                    <input
                        class="field"
                        type="text"
                        id="button_text"
                        name="button_text"
                        maxlength="100"
                        placeholder="مشاهده محصولات"
                    >
                </div>

                <div class="form-group">
                    <label for="button_link">لینک دکمه</label>
                    <input
                        class="field"
                        type="text"
                        id="button_link"
                        name="button_link"
                        maxlength="500"
                        placeholder="/products"
                    >
                </div>

                <div class="form-group">
                    <label for="sort_order">ترتیب نمایش</label>
                    <input
                        class="field"
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="0"
                    >
                </div>

                <div class="form-group">
                    <label for="is_active">وضعیت</label>
                    <select class="field" id="is_active" name="is_active">
                        <option value="1" selected>فعال</option>
                        <option value="0">غیرفعال</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label for="description">توضیحات اسلایدر</label>
                <textarea
                    class="field"
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="توضیحات کوتاه اسلایدر..."
                ></textarea>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="image">تصویر اصلی (دسکتاپ) *</label>
                    <input
                        class="field"
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >
                    <small>فرمت JPG، PNG یا WEBP - حداکثر ۲ مگابایت</small>
                </div>

                <div class="form-group">
                    <label for="image_mobile">تصویر موبایل (اختیاری)</label>
                    <input
                        class="field"
                        type="file"
                        id="image_mobile"
                        name="image_mobile"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>در صورت خالی بودن، تصویر اصلی استفاده می‌شود.</small>
                </div>

            </div>

            <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
                <button type="submit" class="btn">
                    ثبت اسلایدر
                </button>

                <a href="<?= BASE_URL ?>/admin/sliders" class="btn soft">
                    انصراف
                </a>
            </div>

        </form>
    </div>

</section>