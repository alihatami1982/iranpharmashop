<?php
// app/Models/Product.php

namespace App\Models;

use App\Core\Database;
use PDO;


class Product {
    private $db;

    public function __construct() {
        // اتصال به دیتابیس از طریق کلاس Database که قبلاً ساختیم
        $this->db = Database::getInstance()->getConnection(); 

    }

    // متدی برای گرفتن نام تصویر فعلی محصول
    // این متد هنگامبروزرسانی محصول، عکس قبلی را به ما نشان می دهد تا آن را پاک کنیم.
    public function getProductNameImage($id) {
        $sql = "SELECT image FROM products WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['image'] : null;
    }


    // متدی برای گرفتن همه دسته های محصولات
    public function getAllCategories() {
        $stmt = $this->db->prepare("SELECT id, name FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // متدی برای یافتن یک محصول با شماره آی دی
    public function findById($id) {
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // چون هر محصول یک شناسه منحصر به فرد دارد، fetch فقط یک سطر برمی‌گرداند
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // متدی برای گرفتن همه محصولات
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM products");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // متدی برای درج محصول جدید در دیتابیس
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO products (name, description, price, image, category) VALUES (:name, :description, :price, :image, :category)");
        return $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'image' => $data['image'] ?? 'default.jpg', // اگر عکسی نبود پیش‌فرض بگذارد
            'category' => $data['category']
        ]);
    }

    // متد بروزرسانی محصول
    public function update($id, $data) {
        // ساختن کوئری داینامیک برای آپدیت (برای اینکه اگر فیلدی فرستاده نشد، بقیه تغییر نکنند)
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['name'])) {
            $fields[] = "name = :name";
            $params[':name'] = $data['name'];
        }
        if (isset($data['description'])) {
            $fields[] = "description = :description";
            $params[':description'] = $data['description'];
        }
        if (isset($data['old_price'])) {
            $fields[] = "old_price = :old_price";
            $params[':old_price'] = $data['old_price'];
        }
        if (isset($data['price'])) {
            $fields[] = "price = :price";
            $params[':price'] = $data['price'];
        }
        if (!empty($data['image'])) {
            $fields[] = "image = :image";
            $params[':image'] = $data['image'];
        }
        if (isset($data['category_id'])) {
            $fields[] = "category_id = :category_id";
            $params[':category_id'] = $data['category_id'];
        }
        if (isset($data['stock'])) {
            $fields[] = "stock = :stock";
            $params[':stock'] = $data['stock'];
        }
        if (isset($data['sku'])) {
            $fields[] = "sku = :sku";
            $params[':sku'] = $data['sku'];
        }

        if (empty($fields)) return false;

        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    // متد حذف کالا
    public function delete($id) {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    // متد غیرفعال‌سازی محصول و فعال‌سازی مجدد.
    public function changeStatus($id, $status)
    {
        $sql = "UPDATE products
                SET is_active = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }
    
}
