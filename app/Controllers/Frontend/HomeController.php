<?php

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Slider;
use PDO;

class HomeController extends Controller
{
    public function index()
    {
        $db = Database::getInstance()->getConnection();

        $catStmt = $db->prepare("
            SELECT id, name, slug, parent_id
            FROM categories
            WHERE is_active = 1
            ORDER BY name ASC
        ");
        $catStmt->execute();
        $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

        $prodStmt = $db->prepare("
            SELECT
                p.id, p.name, p.description, p.old_price, p.price,
                p.stock, p.image, p.category_id, p.sku,
                c.name AS category
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.is_active = 1 AND p.stock > 0
            ORDER BY p.created_at DESC
            LIMIT 8
        ");
        $prodStmt->execute();
        $products = $prodStmt->fetchAll(PDO::FETCH_ASSOC);

        $sliderModel = new Slider();
        $slides = $sliderModel->getActive();

        $data = [
            'title' => 'صفحه اصلی | فروشگاه ایران',
            'categories' => $categories,
            'products' => $products,
            'slides' => $slides
        ];

        $this->render(
            'frontend/home/index',
            $data,
            'frontend/layouts/main'
        );
    }
}