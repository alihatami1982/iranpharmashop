<?php
// app/Models/Product.php

namespace App\Models;

use App\Core\Database;

class Product {
    private $db;

    public function __construct() {
        // اتصال به دیتابیس از طریق کلاس Database که قبلاً ساختیم
        $this->db = Database::getInstance()->getConnection(); 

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
    
}
