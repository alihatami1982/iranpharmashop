<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;
use App\Core\Database;

class CategoryController extends Controller
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    /**
     * نمایش فهرست دسته‌بندی‌ها
     */
    public function index()
    {
        $categories = $this->categoryModel->getTreeList();

        $data = [
            'title' => 'مدیریت دسته‌بندی‌ها',
            'categories' => $categories
        ];

        $this->render(
            'admin/categories/index',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * نمایش فرم ایجاد دسته‌بندی
     */
    public function create()
    {
        $data = [
            'title' => 'افزودن دسته‌بندی جدید',
            'categories' => $this->categoryModel->getTreeList()
        ];

        $this->render(
            'admin/categories/create',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * ثبت دسته‌بندی جدید
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/categories');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $parentId = (int) ($_POST['parent_id'] ?? 0);

        if ($name === '') {
            die('نام دسته‌بندی الزامی است.');
        }

        if ($parentId > 0) {
            $db = Database::getInstance()->getConnection();

            $stmt = $db->prepare(
                "SELECT COUNT(*) FROM categories WHERE id = ?"
            );
            $stmt->execute([$parentId]);

            if (!$stmt->fetchColumn()) {
                die('دسته‌بندی والد معتبر نیست.');
            }
        }

        $slug = strtolower(
            trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-')
        );

        if ($slug === '') {
            $slug = $name;
        }

        try {
            $this->categoryModel->create(
                $name,
                $slug,
                $parentId > 0 ? $parentId : null
            );

            header('Location: ' . BASE_URL . '/admin/categories');
            exit;

        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                die('این نام یا اسلاگ قبلاً ثبت شده است.');
            }

            throw $e;
        }
    }

    /**
     * ویرایش دسته‌بندی
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/categories');
            exit;
        }

        $id = (int) $id;
        $name = trim($_POST['name'] ?? '');
        $parentId = (int) ($_POST['parent_id'] ?? 0);

        if ($id <= 0 || $name === '') {
            die('اطلاعات دسته‌بندی معتبر نیست.');
        }

        $db = Database::getInstance()->getConnection();

        // بررسی وجود دسته‌بندی
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM categories WHERE id = ?"
        );
        $stmt->execute([$id]);

        if (!$stmt->fetchColumn()) {
            die('دسته‌بندی موردنظر پیدا نشد.');
        }

        // جلوگیری از انتخاب خود دسته و زیرمجموعه‌های آن
        if ($parentId > 0) {
            $allowedParents = $this->categoryModel->getTreeList($id);

            $allowedIds = array_map(
                static fn($category) => (int) $category['id'],
                $allowedParents
            );

            if (!in_array($parentId, $allowedIds, true)) {
                die('دسته‌بندی والد انتخاب‌شده معتبر نیست.');
            }
        }

        $slug = strtolower(
            trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-')
        );

        if ($slug === '') {
            $slug = $name;
        }

        try {
            $stmt = $db->prepare("
                UPDATE categories
                SET name = ?, slug = ?, parent_id = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $slug,
                $parentId > 0 ? $parentId : null,
                $id
            ]);

            header('Location: ' . BASE_URL . '/admin/categories');
            exit;

        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                die('این نام یا اسلاگ قبلاً ثبت شده است.');
            }

            throw $e;
        }
    }

    /**
     * حذف دسته‌بندی
     */
    public function delete($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            die('شناسه دسته‌بندی معتبر نیست.');
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM categories WHERE parent_id = ?"
        );
        $stmt->execute([$id]);

        if ((int) $stmt->fetchColumn() > 0) {
            die('ابتدا زیرمجموعه‌های این دسته‌بندی را حذف یا جابه‌جا کنید.');
        }

        try {
            $this->categoryModel->delete($id);

            header('Location: ' . BASE_URL . '/admin/categories');
            exit;

        } catch (\PDOException $e) {
            die('حذف دسته‌بندی انجام نشد.');
        }
    }


    //  تغییر وضعیت فعال / غیرفعال دسته‌بندی
    public function changeStatus($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            die('شناسه دسته‌بندی معتبر نیست.');
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare(
            "SELECT is_active FROM categories WHERE id = ?"
        );
        $stmt->execute([$id]);

        $category = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$category) {
            die('دسته‌بندی موردنظر پیدا نشد.');
        }

        $newStatus = (int) $category['is_active'] === 1 ? 0 : 1;

        $stmt = $db->prepare(
            "UPDATE categories SET is_active = ? WHERE id = ?"
        );

        $stmt->execute([$newStatus, $id]);

        header('Location: ' . BASE_URL . '/admin/categories');
        exit;
    }
}
