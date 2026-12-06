<?php

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;

class ProductController extends Controller
{
    public function index()
    {
        $db = Database::getInstance()->getConnection();

        // دریافت عبارت جست‌وجو و نوع مرتب‌سازی
        $q = trim($_GET['q'] ?? '');
        $sort = $_GET['sort'] ?? '';

        // مرتب‌سازی مجاز
        $orderBy = 'p.created_at DESC';

        if ($sort === 'price_asc') {
            $orderBy = 'p.price ASC';
        } elseif ($sort === 'price_desc') {
            $orderBy = 'p.price DESC';
        }

        // دریافت محصولات فعال و موجود
        $sql = "
            SELECT
                p.id,
                p.name,
                p.description,
                p.old_price,
                p.price,
                p.stock,
                p.image,
                p.category_id,
                p.sku,
                c.name AS category
            FROM products p
            LEFT JOIN categories c
                ON c.id = p.category_id
            WHERE p.is_active = 1
              AND p.stock > 0
        ";

        $params = [];

        // جست‌وجو در نام محصول و دسته‌بندی
        if ($q !== '') {
            $sql .= "
                AND (
                    p.name LIKE :search
                    OR c.name LIKE :search
                )
            ";

            $params['search'] = '%' . $q . '%';
        }

        $sql .= " ORDER BY " . $orderBy;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $products = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // دریافت دسته‌بندی‌های فعال
        $catStmt = $db->prepare("
            SELECT id, name, slug
            FROM categories
            WHERE is_active = 1
            ORDER BY name ASC
        ");

        $catStmt->execute();

        $categories = $catStmt->fetchAll(\PDO::FETCH_ASSOC);

        $data = [
            'title' => 'همه محصولات | فروشگاه ایران',
            'products' => $products,
            'categories' => $categories,
            'q' => $q,
            'sort' => $sort
        ];

        $this->render(
            'frontend/products/index',
            $data,
            'frontend/layouts/main'
        );
    }
}
