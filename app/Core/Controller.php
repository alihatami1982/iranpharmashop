<?php
namespace App\Core;

use App\Core\Database;
use PDO;

class Controller {

    protected function render(
        string $view,
        array $data = [],
        string $layout = 'frontend/layouts/main'
    ) {

        // دریافت دسته‌بندی‌های فعال برای منوی فروشگاه
        if ($layout === 'frontend/layouts/main' && !isset($data['categories'])) {

            $db = Database::getInstance()->getConnection();

            $stmt = $db->prepare("
                SELECT id, name, slug
                FROM categories
                WHERE is_active = 1
                ORDER BY name ASC
            ");

            $stmt->execute();

            $data['categories'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // استخراج داده‌ها در ویو
        extract($data);

        $viewFile = VIEW_PATH . '/' . $view . '.php';
        $layoutFile = VIEW_PATH . '/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            die("View file not found: $viewFile");
        }

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        include $layoutFile;
    }
}