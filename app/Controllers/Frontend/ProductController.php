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

    public function show($id)
    {
        $db = Database::getInstance()->getConnection();

        // دریافت اطلاعات محصول
        $stmt = $db->prepare("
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
            WHERE p.id = :id
            AND p.is_active = 1
            LIMIT 1
        ");

        $stmt->execute([
            'id' => (int) $id
        ]);

        $product = $stmt->fetch(\PDO::FETCH_ASSOC);

        // دریافت محصولات پیشنهادی
        $relatedStmt = $db->prepare("
            SELECT
                p.id,
                p.name,
                p.old_price,
                p.price,
                p.stock,
                p.image,
                p.category_id,
                c.name AS category
            FROM products p
            LEFT JOIN categories c
                ON c.id = p.category_id
            WHERE p.is_active = 1
            AND p.stock > 0
            AND p.id != :id
            ORDER BY p.created_at DESC
            LIMIT 4
            ");

        $relatedStmt->execute([
        'id' => (int) $id
        ]);

        $relatedProducts = $relatedStmt->fetchAll(\PDO::FETCH_ASSOC);

        // اگر محصول وجود نداشت
        if (!$product) {
            http_response_code(404);
            exit('محصول مورد نظر پیدا نشد.');
        }

        $data = [
            'title' => $product['name'] . ' | فروشگاه ایران',
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ];

        $this->render(
            'frontend/products/show',
            $data,
            'frontend/layouts/main'
        );
    }
    
}
