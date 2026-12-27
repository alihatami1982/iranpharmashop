<?php
$e = static fn($value): string =>
    htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1 id="topTitle">ویرایش اسلایدر</h1>
        <p id="topSubtitle">ویرایش محتوای اسلاید صفحه اصلی</p>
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
            <h2>ویرایش اطلاعات اسلاید</h2>
        </div>

        <a href="<?= BASE_URL ?>/admin/sliders" class="btn soft">
            بازگشت به فهرست
        </a>
    </div>

    <div class="card panel">

        <form
            method="POST"
            action="<?= BASE_URL ?>/admin/sliders/update/<?= (int)$slide['id'] ?>"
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
                        value="<?= $e($slide['eyebrow']) ?>"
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
                        value="<?= $e($slide['title']) ?>"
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
                        value="<?= $e($slide['button_text']) ?>"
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
                        value="<?= $e($slide['button_link']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="sort_order">ترتیب نمایش</label>
                    <input
                        class="field"
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="<?= (int)$slide['sort_order'] ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="is_active">وضعیت</label>
                    <select class="field" id="is_active" name="is_active">
                        <option value="1" <?= (int)$slide['is_active'] === 1 ? 'selected' : '' ?>>
                            فعال
                        </option>
                        <option value="0" <?= (int)$slide['is_active'] === 0 ? 'selected' : '' ?>>
                            غیرفعال
                        </option>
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
                ><?= $e($slide['description']) ?></textarea>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>تصویر فعلی دسکتاپ</label>

                    <div style="margin:10px 0;">
                        <img
                            src="<?= BASE_URL ?>/uploads/sliders/<?= $e($slide['image']) ?>"
                            alt="<?= $e($slide['title']) ?>"
                            style="max-width:250px; max-height:130px; object-fit:cover; border-radius:8px;"
                        >
                    </div>

                    <label for="image">انتخاب تصویر جدید دسکتاپ</label>
                    <input
                        class="field"
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>در صورت انتخاب نکردن، تصویر فعلی حفظ می‌شود.</small>
                </div>

                <div class="form-group">
                    <label>تصویر فعلی موبایل</label>

                    <?php if (!empty($slide['image_mobile'])): ?>
                        <div style="margin:10px 0;">
                            <img
                                src="<?= BASE_URL ?>/uploads/sliders/<?= $e($slide['image_mobile']) ?>"
                                alt="تصویر موبایل"
                                style="max-width:180px; max-height:130px; object-fit:cover; border-radius:8px;"
                            >
                        </div>
                    <?php else: ?>
                        <p>تصویر موبایل جداگانه ثبت نشده است.</p>
                    <?php endif; ?>

                    <label for="image_mobile">انتخاب تصویر جدید موبایل</label>
                    <input
                        class="field"
                        type="file"
                        id="image_mobile"
                        name="image_mobile"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>در صورت انتخاب نکردن، تصویر فعلی حفظ می‌شود.</small>
                </div>

            </div>

            <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
                <button type="submit" class="btn">
                    ذخیره تغییرات
                </button>

                <a href="<?= BASE_URL ?>/admin/sliders" class="btn soft">
                    انصراف
                </a>
            </div>

        </form>

    </div>

</section>