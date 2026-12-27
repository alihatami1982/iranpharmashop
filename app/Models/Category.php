<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * دریافت تمام دسته‌بندی‌ها
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT id, parent_id, name, slug, is_active, created_at
             FROM categories
             ORDER BY name ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * دریافت دسته‌بندی‌ها به شکل فهرست سلسله‌مراتبی
     *
     * خروجی شامل:
     * id
     * parent_id
     * name
     * level
     * display_name
     */
    public function getTreeList(?int $excludeId = null): array
    {
        $categories = $this->getAll();

        $children = [];

        foreach ($categories as $category) {
            $parentId = (int) ($category['parent_id'] ?? 0);
            $children[$parentId][] = $category;
        }

        $excludedIds = [];

        if ($excludeId !== null) {
            $this->collectDescendants(
                $excludeId,
                $children,
                $excludedIds
            );
            $excludedIds[] = $excludeId;
        }

        $result = [];
        $visited = [];

        $walk = function (int $parentId, int $level) use (
            &$walk,
            &$result,
            &$visited,
            $children,
            $excludedIds
        ): void {
            foreach ($children[$parentId] ?? [] as $category) {
                $id = (int) $category['id'];

                if (
                    in_array($id, $excludedIds, true) ||
                    isset($visited[$id])
                ) {
                    continue;
                }

                $visited[$id] = true;

                $category['level'] = $level;
                $category['display_name'] =
                    str_repeat('— ', $level) . $category['name'];

                $result[] = $category;

                $walk($id, $level + 1);
            }
        };

        $walk(0, 0);

        return $result;
    }

    /**
     * جمع‌آوری شناسه تمام فرزندان یک دسته‌بندی
     */
    private function collectDescendants(
        int $parentId,
        array $children,
        array &$collected
    ): void {
        foreach ($children[$parentId] ?? [] as $category) {
            $id = (int) $category['id'];

            if (in_array($id, $collected, true)) {
                continue;
            }

            $collected[] = $id;

            $this->collectDescendants(
                $id,
                $children,
                $collected
            );
        }
    }

    /**
     * ایجاد دسته‌بندی
     */
    public function create(
        string $name,
        string $slug,
        ?int $parentId = null
    ): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (name, slug, parent_id)
             VALUES (:name, :slug, :parent_id)"
        );

        return $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':parent_id' => $parentId
        ]);
    }

    /**
     * حذف دسته‌بندی
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM categories WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}
