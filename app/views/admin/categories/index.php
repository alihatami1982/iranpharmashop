<?php
$e = static fn($value): string =>
    htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>
    <div class="title">
        <h1 id="topTitle">دسته‌بندی‌ها</h1>
        <p id="topSubtitle">نمای کلی دسته‌بندی‌های فروشگاه شما</p>
    </div>
    <div class="search"><span>⌕</span><input placeholder="جستجو در پنل..."></div>
    <button class="icon-btn" aria-label="اعلان‌ها">♧<i class="dot"></i></button>
    <div class="user-top">
        <div class="avatar">م</div>
        <div><b>مدیر فروشگاه</b><small>خوش آمدید</small></div>
    </div>
</header>

<section class="page active" id="page-categories">

    <div class="table-title">
        <div>
            <h2>فهرست دسته‌بندی‌های فروشگاه</h2>
            <p>گروه‌بندی محصولات فروشگاه</p>
        </div>

        <button class="btn" type="button" onclick="openCategoryModal()">
            ＋ دسته‌بندی جدید
        </button>
    </div>

    <style>
        .category {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            position: relative;
        }

        .category-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .category-info small {
            color: var(--muted);
            font-size: 12px;
        }

        .category-name {
            display: flex;
            align-items: center;
            gap: 7px;
            line-height: 1.8;
        }

        .category-level {
            color: var(--muted);
            font-size: 12px;
        }

        .category-parent {
            color: var(--muted);
            font-size: 11px;
        }

        .category-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            width: 100%;
            margin-top: auto;
        }

        .category-actions form {
            margin: 0;
        }

        .category-actions .btn {
            font-family: inherit;
            cursor: pointer;
            font-size: 11px;
            padding: 7px 9px;
        }

        .btn-edit {
            background: #eaf2ff;
            color: #2863ad;
        }

        .btn-delete {
            background: #fff0f0;
            color: #d33b3b;
        }

        .btn-status {
            background: #fff5df;
            color: #a66a12;
        }

        .category-actions .btn:hover {
            filter: brightness(.95);
        }
    </style>

    <div class="category-grid">

        <?php if (!empty($categories)): ?>

            <?php foreach ($categories as $cat): ?>

                <div class="card category">

                    <span class="thumb">🧴</span>

                    <div class="category-info">

                        <b class="category-name">
                            <?php if ((int)($cat['level'] ?? 0) > 0): ?>
                                <span class="category-level">└</span>
                            <?php endif; ?>

                            <?= $e($cat['name']) ?>
                        </b>

                        <?php if (!empty($cat['parent_id'])): ?>
                            <small>
                                زیرمجموعه دسته والد
                            </small>
                        <?php else: ?>
                            <small>دسته اصلی</small>
                        <?php endif; ?>

                    </div>

                    <div class="category-actions">

                        <button
                            type="button"
                            class="btn small btn-edit"
                            onclick="editCategory(
                                <?= (int)$cat['id'] ?>,
                                <?= $e(json_encode($cat['name'], JSON_UNESCAPED_UNICODE)) ?>,
                                <?= (int)($cat['parent_id'] ?? 0) ?>
                            )">
                            ✏️ ویرایش
                        </button>

                        <form
                            action="<?= BASE_URL ?>/admin/categories/delete/<?= (int)$cat['id'] ?>"
                            method="POST"
                            onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟');">

                            <button type="submit" class="btn small btn-delete">
                                🗑 حذف
                            </button>
                        </form>

                        <form
                            action="<?= BASE_URL ?>/admin/categories/change-status/<?= (int)$cat['id'] ?>"
                            method="POST">

                            <button type="submit" class="btn small btn-status">
                                <?= !empty($cat['is_active']) ? '⏸ غیرفعال‌سازی' : '▶ فعال‌سازی' ?>
                            </button>
                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="card">
                <h2>هیچ دسته‌ای وجود ندارد.</h2>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- مودال افزودن و ویرایش دسته‌بندی -->

<div class="modal-backdrop"
     id="categoryModal"
     onclick="backdropClose(event,'categoryModal')">

    <div class="modal">

        <div class="panel-head">

            <h3 id="categoryModalTitle">افزودن دسته‌بندی جدید</h3>

            <button class="mobile-close"
                    type="button"
                    onclick="closeModal('categoryModal')">
                ✕
            </button>

        </div>

        <form
            action="<?= BASE_URL ?>/admin/categories/store"
            method="POST"
            id="categoryForm">

            <div class="form-grid">

                <div class="form-group">

                    <label for="category-name">نام دسته‌بندی</label>

                    <input
                        class="field"
                        type="text"
                        name="name"
                        id="category-name"
                        required
                        placeholder="مثلاً مراقبت از پوست">

                </div>

                <div class="form-group">

                    <label for="parent-id">دسته والد</label>

                    <select
                        class="field"
                        name="parent_id"
                        id="parent-id">

                        <option value="0">بدون دسته والد</option>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= (int)$category['id'] ?>">
                                <?= $e($category['display_name'] ?? $category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <button
                type="submit"
                class="btn"
                id="categorySubmitBtn"
                style="margin-top:15px">

                ثبت دسته‌بندی

            </button>

        </form>

    </div>

</div>

<script>
    const categoryBaseUrl = <?= json_encode(BASE_URL) ?>;

    const categoryTree = <?= json_encode(
        array_map(
            static fn($category) => [
                'id' => (int)$category['id'],
                'parent_id' => (int)($category['parent_id'] ?? 0),
                'name' => (string)$category['name'],
                'display_name' => (string)($category['display_name'] ?? $category['name'])
            ],
            $categories ?? []
        ),
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    function openCategoryModal() {

        const form = document.getElementById('categoryForm');

        form.reset();

        form.action = categoryBaseUrl + '/admin/categories/store';

        populateParentOptions();

        document.getElementById('categoryModalTitle').textContent =
            'افزودن دسته‌بندی جدید';

        document.getElementById('categorySubmitBtn').textContent =
            'ثبت دسته‌بندی';

        document.getElementById('categoryModal').classList.add('show');
    }

    function editCategory(id, name, parentId) {

        const form = document.getElementById('categoryForm');

        form.reset();

        populateParentOptions(id);

        document.getElementById('category-name').value = name;

        document.getElementById('parent-id').value = parentId || 0;

        form.action = categoryBaseUrl + '/admin/categories/update/' + id;

        document.getElementById('categoryModalTitle').textContent =
            'ویرایش دسته‌بندی';

        document.getElementById('categorySubmitBtn').textContent =
            'ذخیره تغییرات';

        document.getElementById('categoryModal').classList.add('show');
    }

    function populateParentOptions(excludeId = null) {

        const select = document.getElementById('parent-id');

        select.innerHTML = '';

        const rootOption = document.createElement('option');
        rootOption.value = '0';
        rootOption.textContent = 'بدون دسته والد';

        select.appendChild(rootOption);

        const excluded = new Set();

        if (excludeId !== null) {

            excluded.add(Number(excludeId));

            let changed = true;

            while (changed) {

                changed = false;

                categoryTree.forEach(category => {

                    if (
                        excluded.has(Number(category.parent_id)) &&
                        !excluded.has(Number(category.id))
                    ) {
                        excluded.add(Number(category.id));
                        changed = true;
                    }

                });

            }

        }

        categoryTree.forEach(category => {

            if (excluded.has(Number(category.id))) {
                return;
            }

            const option = document.createElement('option');

            option.value = category.id;
            option.textContent = category.display_name;

            select.appendChild(option);

        });

    }
</script>
