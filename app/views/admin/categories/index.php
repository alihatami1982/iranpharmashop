<!-- app/Views/admin/categories/index.php -->
<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>
    <div class="title">
        <h1 id="topTitle">دسته‌بندی‌های</h1>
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
        <button class="btn" onclick="openModal('categoryModal')">  ＋ دسته‌بندی جدید</button>
    </div>

    <style>
        .category {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}

.category-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.category-info small {
    color: var(--muted);
    font-size: 12px;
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
                        <b><?= htmlspecialchars($cat['name']); ?></b>
                        <!-- <small><?= (int)$cat['id']; ?> محصول</small> -->
                    </div>

                    <div class="category-actions">

                        <!-- ویرایش -->
                        <a href="<?= BASE_URL ?>/admin/categories/edit/<?= (int)$cat['id']; ?>"
                        class="btn small btn-edit">
                            ✏️ ویرایش
                        </a>

                        <!-- حذف -->
                        <form action="<?= BASE_URL ?>/admin/categories/delete/<?= (int)$cat['id']; ?>"
                            method="POST"
                            onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟');">

                            <button type="submit" class="btn small btn-delete">
                                🗑 حذف
                            </button>
                        </form>

                        <!-- فعال / غیرفعال -->
                        <form action="<?= BASE_URL ?>/admin/categories/change-status/<?= (int)$cat['id']; ?>"
                            method="POST">

                            <button type="submit" class="btn small btn-status">
                                <?= !empty($cat['is_active']) ? '⏸ غیرفعال‌سازی' : '▶ فعال‌سازی'; ?>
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

<!-- <style>
    #categoryModal .modal-content {
    border: none;
    border-radius: 14px;
    overflow: hidden;
    }

    #categoryModal .modal-header {
        background: var(--mint);
        border-bottom: 1px solid var(--line);
    }

    #categoryModal .modal-title {
        color: var(--deep);
        font-weight: 700;
    }

    #categoryModal .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        font-family: inherit;
    }

    #categoryModal .form-control:focus {
        border-color: var(--g);
        outline: none;
        box-shadow: 0 0 0 3px rgba(8, 116, 67, .1);
    }
</style> -->


<!-- مودال افزودن دسته‌بندی جدید -->
<div class="modal-backdrop"
     id="categoryModal"
     onclick="backdropClose(event,'categoryModal')">

    <div class="modal">

        <div class="panel-head">
            <h3>افزودن دسته‌بندی جدید</h3>

            <button class="mobile-close"
                    type="button"
                    onclick="closeModal('categoryModal')">
                ✕
            </button>
        </div>

        <form action="<?= BASE_URL ?>/admin/categories/store"
              method="POST"
              id="addCategoryForm">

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

                    <select class="field"
                            name="parent_id"
                            id="parent-id">

                        <option value="0">بدون دسته والد</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id'] ?>">
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <div class="form-group">
                <label for="category-description">توضیحات</label>

                <textarea
                    class="field"
                    name="description"
                    id="category-description"
                    rows="3"
                    placeholder="توضیحات دسته‌بندی (اختیاری)"></textarea>
            </div>

            <button type="submit"
                    class="btn"
                    style="margin-top:15px">
                ثبت دسته‌بندی
            </button>

        </form>

    </div>
</div>




