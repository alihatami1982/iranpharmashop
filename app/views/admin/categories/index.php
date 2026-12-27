<?php

$e = static fn($value): string =>
    htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');

$categories = $categories ?? [];

/*
 * ساخت درخت از فهرست مرتب‌شده دسته‌بندی‌ها
 */
$categoryMap = [];
$categoryTree = [];

foreach ($categories as $category) {
    $category['children'] = [];
    $categoryMap[(int)$category['id']] = $category;
}

foreach ($categoryMap as $id => &$category) {
    $parentId = (int)($category['parent_id'] ?? 0);

    if ($parentId > 0 && isset($categoryMap[$parentId])) {
        $categoryMap[$parentId]['children'][] = &$category;
    } else {
        $categoryTree[] = &$category;
    }
}
unset($category);

/*
 * تعداد تمام زیرمجموعه‌های هر دسته
 */
$countChildren = static function (array $node) use (&$countChildren): int {
    $count = count($node['children']);

    foreach ($node['children'] as $child) {
        $count += $countChildren($child);
    }

    return $count;
};

/*
 * نمایش بازگشتی درخت
 */
$renderTree = function (array $nodes) use (
    &$renderTree,
    $e,
    $countChildren
): void {

    echo '<ul class="category-tree-list">';

    foreach ($nodes as $node):

        $id = (int)$node['id'];
        $name = (string)$node['name'];
        $parentId = (int)($node['parent_id'] ?? 0);
        $children = $node['children'];
        $hasChildren = !empty($children);
        $childrenCount = $countChildren($node);
        ?>

        <li class="category-node">

            <div class="category-row">

                <div class="category-main">

                    <?php if ($hasChildren): ?>

                        <button
                            type="button"
                            class="tree-toggle"
                            aria-expanded="true"
                            aria-label="باز و بسته کردن زیرمجموعه‌ها">

                            <span class="toggle-icon">−</span>

                        </button>

                    <?php else: ?>

                        <span class="tree-leaf"></span>

                    <?php endif; ?>

                    <span class="category-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6.5A1.5 1.5 0 0 1 4.5 5H10l2 2h7.5A1.5 1.5 0 0 1 21 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5z"/>
                        </svg>
                    </span>

                    <div class="category-details">

                        <div class="category-title">
                            <strong><?= $e($name) ?></strong>

                            <?php if ($parentId === 0): ?>
                                <span class="root-label">دسته اصلی</span>
                            <?php endif; ?>
                        </div>

                        <div class="category-meta">

                            <?php if ($hasChildren): ?>
                                <span>
                                    <?= $childrenCount ?> زیرمجموعه
                                </span>
                            <?php else: ?>
                                <span>بدون زیرمجموعه</span>
                            <?php endif; ?>

                            <span class="status-dot <?= !empty($node['is_active']) ? 'active' : 'inactive' ?>"></span>

                            <span>
                                <?= !empty($node['is_active']) ? 'فعال' : 'غیرفعال' ?>
                            </span>

                        </div>

                    </div>

                </div>

                <div class="category-actions">

                    <button
                        type="button"
                        class="action-btn edit-action"
                        title="ویرایش دسته‌بندی"
                        onclick="editCategory(
                            <?= $id ?>,
                            <?= $e(json_encode($name, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)) ?>,
                            <?= $parentId ?>
                        )">

                        <span>✏️</span>
                        <span class="action-label">ویرایش</span>

                    </button>

                    <form
                        action="<?= BASE_URL ?>/admin/categories/delete/<?= $id ?>"
                        method="POST"
                        onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟');">

                        <button
                            type="submit"
                            class="action-btn delete-action"
                            title="حذف دسته‌بندی">

                            <span>🗑</span>
                            <span class="action-label">حذف</span>

                        </button>

                    </form>

                    <form
                        action="<?= BASE_URL ?>/admin/categories/change-status/<?= $id ?>"
                        method="POST">

                        <button
                            type="submit"
                            class="action-btn status-action"
                            title="<?= !empty($node['is_active']) ? 'غیرفعال‌سازی' : 'فعال‌سازی' ?>">

                            <span><?= !empty($node['is_active']) ? '⏸' : '▶' ?></span>
                            <span class="action-label">
                                <?= !empty($node['is_active']) ? 'غیرفعال' : 'فعال‌سازی' ?>
                            </span>

                        </button>

                    </form>

                </div>

            </div>

            <?php if ($hasChildren): ?>
                <div class="category-children">
                    <?php $renderTree($children); ?>
                </div>
            <?php endif; ?>

        </li>

    <?php
    endforeach;

    echo '</ul>';
};
?>

<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>

    <div class="title">
        <h1 id="topTitle">دسته‌بندی‌ها</h1>
        <p id="topSubtitle">مدیریت ساختار دسته‌بندی فروشگاه</p>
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

<section class="page active" id="page-categories">

    <div class="table-title category-page-title">
        <div>
            <h2>ساختار دسته‌بندی‌ها</h2>
            <p>مدیریت دسته‌های اصلی و زیرمجموعه‌های محصولات</p>
        </div>

        <button class="btn" type="button" onclick="openCategoryModal()">
            ＋ دسته‌بندی جدید
        </button>
    </div>

    <style>
        /* Category tree */

        .category-tree-panel {
            background: var(--card, #fff);
            border: 1px solid var(--line, #e8ebef);
            border-radius: 15px;
            padding: 18px;
            overflow: hidden;
        }

        .category-tree-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--line, #e8ebef);
            margin-bottom: 12px;
        }

        .category-tree-heading strong {
            font-size: 14px;
        }

        .category-tree-heading span {
            color: var(--muted);
            font-size: 12px;
        }

        .category-tree-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .category-node {
            position: relative;
        }

        .category-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 67px;
            padding: 10px 12px;
            border-radius: 10px;
            transition: background .2s ease;
        }

        .category-row:hover {
            background: var(--soft, #f7f9fb);
        }

        .category-main {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .tree-toggle,
        .tree-leaf {
            width: 25px;
            height: 25px;
            min-width: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tree-toggle {
            border: 1px solid var(--line, #e0e5e9);
            background: var(--card, #fff);
            border-radius: 7px;
            cursor: pointer;
            color: var(--text, #344054);
            font-size: 17px;
            font-weight: 600;
            font-family: inherit;
        }

        .tree-toggle:hover {
            border-color: var(--g, #087443);
            color: var(--g, #087443);
        }

        .tree-leaf {
            position: relative;
        }

        .tree-leaf::after {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #b7c1cc;
        }

        .category-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(8, 116, 67, .09);
            color: var(--g, #087443);
        }

        .category-icon svg {
            width: 21px;
            height: 21px;
        }

        .category-details {
            min-width: 0;
        }

        .category-title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .category-title strong {
            font-size: 13px;
            color: var(--text, #273444);
            overflow-wrap: anywhere;
        }

        .root-label {
            font-size: 10px;
            color: var(--g, #087443);
            background: rgba(8, 116, 67, .09);
            padding: 3px 7px;
            border-radius: 20px;
        }

        .category-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 5px;
            color: var(--muted, #8993a0);
            font-size: 11px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 4px;
        }

        .status-dot.active {
            background: #20a46b;
        }

        .status-dot.inactive {
            background: #d97777;
        }

        /* Nested branches */

        .category-children {
            position: relative;
            margin-right: 24px;
            padding-right: 27px;
            border-right: 1px solid var(--line, #e1e6eb);
        }

        .category-children > .category-tree-list > .category-node::before {
            content: "";
            position: absolute;
            right: -27px;
            top: 33px;
            width: 26px;
            border-top: 1px solid var(--line, #e1e6eb);
        }

        .category-node:last-child > .category-children {
            border-right-color: transparent;
        }

        /* Action buttons */

        .category-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .category-actions form {
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 33px;
            padding: 6px 9px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            white-space: nowrap;
            transition: filter .2s ease;
        }

        .action-btn:hover {
            filter: brightness(.94);
        }

        .edit-action {
            background: #eaf2ff;
            color: #2863ad;
        }

        .delete-action {
            background: #fff0f0;
            color: #d33b3b;
        }

        .status-action {
            background: #fff5df;
            color: #a66a12;
        }

        .category-empty {
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
        }

        .category-empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        /* Mobile */

        @media (max-width: 700px) {

            .category-page-title {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 12px;
            }

            .category-page-title > .btn {
                width: 100%;
            }

            .category-tree-panel {
                padding: 10px;
                border-radius: 12px;
            }

            .category-tree-heading {
                padding: 8px 4px 13px;
            }

            .category-row {
                flex-wrap: wrap;
                gap: 8px;
                padding: 10px 6px;
                min-height: 0;
            }

            .category-main {
                gap: 7px;
            }

            .category-icon {
                width: 34px;
                height: 34px;
                min-width: 34px;
            }

            .category-icon svg {
                width: 19px;
                height: 19px;
            }

            .category-title strong {
                font-size: 12px;
            }

            .category-meta {
                font-size: 10px;
            }

            .category-actions {
                width: 100%;
                padding-right: 42px;
                gap: 5px;
            }

            .action-btn {
                min-height: 34px;
                padding: 6px 8px;
                font-size: 10px;
            }

            .category-children {
                margin-right: 12px;
                padding-right: 15px;
            }

            .category-children > .category-tree-list > .category-node::before {
                right: -15px;
                width: 14px;
            }

            .tree-toggle,
            .tree-leaf {
                width: 21px;
                min-width: 21px;
                height: 24px;
            }
        }

        @media (max-width: 380px) {

            .category-actions {
                padding-right: 28px;
            }

            .action-btn {
                padding: 6px;
            }

            .action-label {
                display: none;
            }

            .category-children {
                margin-right: 8px;
                padding-right: 11px;
            }

            .category-children > .category-tree-list > .category-node::before {
                right: -11px;
                width: 10px;
            }
        }

    </style>

    <div class="category-tree-panel">

        <div class="category-tree-heading">
            <strong>درخت دسته‌بندی‌ها</strong>
            <span><?= count($categories) ?> دسته‌بندی</span>
        </div>

        <?php if (!empty($categoryTree)): ?>

            <?php $renderTree($categoryTree); ?>

        <?php else: ?>

            <div class="category-empty">
                <div class="category-empty-icon">📂</div>
                <strong>هنوز دسته‌بندی‌ای ثبت نشده است.</strong>
                <p>برای شروع، اولین دسته‌بندی فروشگاه را ایجاد کنید.</p>
            </div>

        <?php endif; ?>

    </div>

</section>

<!-- Add/Edit Modal -->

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

    const categoryTreeData = <?= json_encode(
        array_map(
            static fn($category) => [
                'id' => (int)$category['id'],
                'parent_id' => (int)($category['parent_id'] ?? 0),
                'name' => (string)$category['name'],
                'display_name' => (string)($category['display_name'] ?? $category['name'])
            ],
            $categories
        ),
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    // باز و بسته کردن شاخه‌ها
    document.querySelectorAll('.tree-toggle').forEach(button => {

        button.addEventListener('click', function () {

            const node = this.closest('.category-node');
            const children = node.querySelector(':scope > .category-children');

            if (!children) {
                return;
            }

            const expanded = this.getAttribute('aria-expanded') === 'true';

            this.setAttribute('aria-expanded', String(!expanded));
            children.hidden = expanded;

            this.querySelector('.toggle-icon').textContent =
                expanded ? '+' : '−';

        });

    });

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

                categoryTreeData.forEach(category => {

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

        categoryTreeData.forEach(category => {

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
