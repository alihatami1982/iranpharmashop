<?php
$e = static fn($value): string =>
    htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1 id="topTitle">مدیریت اسلایدرها</h1>
        <p id="topSubtitle">مدیریت تصاویر و محتوای اسلایدر صفحه اصلی</p>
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

<section class="page active" id="page-sliders">

    <div class="table-title">
        <div>
            <h2>فهرست اسلایدرهای صفحه اصلی</h2>
            <p>اسلایدهای فعال در صفحه اصلی فروشگاه نمایش داده می‌شوند.</p>
        </div>

        <a href="<?= BASE_URL ?>/admin/sliders/create" class="btn">
            ＋ افزودن اسلاید جدید
        </a>
    </div>

    <div class="card panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th>متن دکمه</th>
                        <th>ترتیب</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($slides)): ?>

                    <?php foreach ($slides as $slide): ?>
                        <tr>
                            <td><?= (int)$slide['id'] ?></td>

                            <td>
                                <div class="product-cell">
                                    <span class="thumb">
                                        <img
                                            src="<?= BASE_URL ?>/uploads/sliders/<?= $e($slide['image']) ?>"
                                            alt="<?= $e($slide['title']) ?>"
                                            width="70"
                                            style="max-height:50px; object-fit:cover;"
                                        >
                                    </span>
                                </div>
                            </td>

                            <td>
                                <b><?= $e($slide['title']) ?></b>
                                <?php if (!empty($slide['eyebrow'])): ?>
                                    <br>
                                    <small><?= $e($slide['eyebrow']) ?></small>
                                <?php endif; ?>
                            </td>

                            <td><?= $e($slide['button_text'] ?: '—') ?></td>

                            <td><?= (int)$slide['sort_order'] ?></td>

                            <td>
                                <?php if ((int)$slide['is_active'] === 1): ?>
                                    <span class="status active-status">فعال</span>
                                <?php else: ?>
                                    <span class="status inactive-status">غیرفعال</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a
                                    href="<?= BASE_URL ?>/admin/sliders/edit/<?= (int)$slide['id'] ?>"
                                    class="btn soft small"
                                >
                                    ویرایش
                                </a>

                                <form
                                    method="POST"
                                    action="<?= BASE_URL ?>/admin/sliders/change-status/<?= (int)$slide['id'] ?>"
                                    style="display:inline;"
                                    onsubmit="return confirm('وضعیت این اسلاید تغییر کند؟');"
                                >
                                    <button type="submit" class="btn soft small">
                                        <?= (int)$slide['is_active'] === 1
                                            ? 'غیرفعال‌سازی'
                                            : 'فعال‌سازی' ?>
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="<?= BASE_URL ?>/admin/sliders/delete/<?= (int)$slide['id'] ?>"
                                    style="display:inline;"
                                    onsubmit="return confirm('آیا از حذف این اسلاید اطمینان دارید؟');"
                                >
                                    <button type="submit" class="btn soft btn-danger small">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            هنوز اسلایدی ثبت نشده است.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</section>