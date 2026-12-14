<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Cart
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * دریافت شناسه سبد مشتری
     * در صورت نبودن سبد، آن را ایجاد می‌کند.
     */
    public function getOrCreateCartId(int $userId): int
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('شناسه کاربر معتبر نیست.');
        }

        $stmt = $this->db->prepare("
            INSERT INTO carts (user_id)
            VALUES (:user_id)
            ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        ");

        $stmt->execute([
            'user_id' => $userId
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * دریافت اقلام سبد خرید مشتری
     */
    public function getItems(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                ci.id,
                ci.product_id,
                ci.quantity,
                p.name,
                p.price,
                p.old_price,
                p.stock,
                p.image
            FROM carts c
            INNER JOIN cart_items ci
                ON ci.cart_id = c.id
            INNER JOIN products p
                ON p.id = ci.product_id
            WHERE c.user_id = :user_id
              AND p.is_active = 1
            ORDER BY ci.created_at DESC
        ");

        $stmt->execute([
            'user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * دریافت سبد به شکل product_id => quantity
     */
    public function getQuantities(int $userId): array
    {
        $items = $this->getItems($userId);

        $cart = [];

        foreach ($items as $item) {
            $cart[(int) $item['product_id']] = (int) $item['quantity'];
        }

        return $cart;
    }


    /**
     * افزودن محصول به سبد خرید مشتری
     */
    public function addItem(int $userId, int $productId, int $quantity = 1): bool
    {
        if ($userId <= 0 || $productId <= 0 || $quantity <= 0) {
            throw new \InvalidArgumentException('اطلاعات سبد خرید معتبر نیست.');
        }

        // بررسی فعال بودن محصول و موجودی آن
        $stmt = $this->db->prepare("
            SELECT stock
            FROM products
            WHERE id = :product_id
              AND is_active = 1
            LIMIT 1
        ");

        $stmt->execute([
            'product_id' => $productId
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product || (int) $product['stock'] <= 0) {
            throw new \RuntimeException('محصول در حال حاضر موجود نیست.');
        }

        $stock = (int) $product['stock'];

        // محدودیت تعداد محصول
        $quantity = min($quantity, $stock, 99);

        // دریافت یا ایجاد سبد مشتری
        $cartId = $this->getOrCreateCartId($userId);

        // افزودن محصول یا افزایش تعداد محصول قبلی
        $stmt = $this->db->prepare("
            INSERT INTO cart_items (
                cart_id,
                product_id,
                quantity
            ) VALUES (
                :cart_id,
                :product_id,
                :quantity
            )
            ON DUPLICATE KEY UPDATE
                quantity = LEAST(quantity + VALUES(quantity), :stock, 99)
        ");

        return $stmt->execute([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'stock' => $stock
        ]);
    }


    /**
     * حذف یک محصول از سبد خرید مشتری
     */
    public function removeItem(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            throw new \InvalidArgumentException('اطلاعات ورودی معتبر نیست.');
        }

        $stmt = $this->db->prepare("
            DELETE ci
            FROM cart_items ci
            INNER JOIN carts c ON c.id = ci.cart_id
            WHERE c.user_id = :user_id
              AND ci.product_id = :product_id
        ");

        return $stmt->execute([
            'user_id' => $userId,
            'product_id' => $productId
        ]);
    }


    /**
     * به‌روزرسانی تعداد یک محصول در سبد مشتری
     */
    public function updateItem(int $userId, int $productId, int $quantity): bool
    {
        if ($userId <= 0 || $productId <= 0 || $quantity <= 0) {
            throw new \InvalidArgumentException('اطلاعات ورودی معتبر نیست.');
        }

        $stmt = $this->db->prepare("
            SELECT stock
            FROM products
            WHERE id = :product_id
              AND is_active = 1
            LIMIT 1
        ");

        $stmt->execute([
            'product_id' => $productId
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product || (int) $product['stock'] <= 0) {
            return $this->removeItem($userId, $productId);
        }

        $quantity = min($quantity, (int) $product['stock'], 99);

        $stmt = $this->db->prepare("
            UPDATE cart_items ci
            INNER JOIN carts c ON c.id = ci.cart_id
            SET ci.quantity = :quantity
            WHERE c.user_id = :user_id
              AND ci.product_id = :product_id
        ");

        return $stmt->execute([
            'quantity' => $quantity,
            'user_id' => $userId,
            'product_id' => $productId
        ]);
    }


    /**
     * خالی کردن سبد خرید مشتری
     */
    public function clearCart(int $userId): bool
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('شناسه کاربر معتبر نیست.');
        }

        $stmt = $this->db->prepare("
            DELETE ci
            FROM cart_items ci
            INNER JOIN carts c ON c.id = ci.cart_id
            WHERE c.user_id = :user_id
        ");

        return $stmt->execute([
            'user_id' => $userId
        ]);
    }

    /**
     * ادغام سبد خرید مهمان با سبد مشتری
     */
    public function mergeSessionCart(int $userId, array $sessionCart): void
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('شناسه کاربر معتبر نیست.');
        }

        if (empty($sessionCart)) {
            return;
        }

        foreach ($sessionCart as $productId => $quantity) {
            $productId = (int) $productId;
            $quantity = (int) $quantity;

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $this->addItem($userId, $productId, $quantity);
        }
    }


}
