<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Slider
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * دریافت تمام اسلایدها برای پنل مدیریت
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM homepage_slides
            ORDER BY sort_order ASC, id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * دریافت اسلایدهای فعال برای صفحه اصلی
     */
    public function getActive(): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM homepage_slides
            WHERE is_active = 1
            ORDER BY sort_order ASC, id ASC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * دریافت یک اسلاید با شناسه
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM homepage_slides
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $slide = $stmt->fetch(PDO::FETCH_ASSOC);

        return $slide ?: null;
    }

    /**
     * افزودن اسلاید
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO homepage_slides (
                eyebrow,
                title,
                description,
                image,
                image_mobile,
                button_text,
                button_link,
                sort_order,
                is_active
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['eyebrow'],
            $data['title'],
            $data['description'],
            $data['image'],
            $data['image_mobile'],
            $data['button_text'],
            $data['button_link'],
            $data['sort_order'],
            $data['is_active']
        ]);
    }

    /**
     * ویرایش اسلاید
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE homepage_slides SET
                eyebrow = ?,
                title = ?,
                description = ?,
                image = ?,
                image_mobile = ?,
                button_text = ?,
                button_link = ?,
                sort_order = ?,
                is_active = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['eyebrow'],
            $data['title'],
            $data['description'],
            $data['image'],
            $data['image_mobile'],
            $data['button_text'],
            $data['button_link'],
            $data['sort_order'],
            $data['is_active'],
            $id
        ]);
    }

    /**
     * حذف اسلاید
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM homepage_slides
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    /**
     * تغییر وضعیت اسلاید
     */
    public function changeStatus(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE homepage_slides
            SET is_active = IF(is_active = 1, 0, 1)
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }
}
