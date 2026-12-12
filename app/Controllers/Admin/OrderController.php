<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\CSRF;
use PDO;

class OrderController extends Controller
{
    /**
     * نمایش فهرست سفارش‌ها
     */
    public function index(): void
    {
        $db = Database::getInstance()->getConnection();

        $sql = "
            SELECT
                id,
                order_number,
                customer_name,
                customer_mobile,
                total_amount,
                payable_amount,
                status,
                payment_status,
                created_at
            FROM orders
            ORDER BY id DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [
            'title' => 'مدیریت سفارش‌ها',
            'orders' => $orders
        ];

        $this->render(
            'admin/orders/index',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * نمایش جزئیات سفارش
     */
    public function show($id): void
    {
        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("
            SELECT *
            FROM orders
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([':id' => (int) $id]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            http_response_code(404);
            exit('سفارش مورد نظر پیدا نشد.');
        }

        $stmt = $db->prepare("
            SELECT *
            FROM order_items
            WHERE order_id = :order_id
        ");

        $stmt->execute([':order_id' => (int) $id]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $db->prepare("
            SELECT *
            FROM order_addresses
            WHERE order_id = :order_id
            LIMIT 1
        ");

        $stmt->execute([':order_id' => (int) $id]);

        $address = $stmt->fetch(PDO::FETCH_ASSOC);

        $data = [
            'title' => 'جزئیات سفارش',
            'order' => $order,
            'items' => $items,
            'address' => $address
        ];

        $this->render(
            'admin/orders/show',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * تغییر وضعیت سفارش
     */
    public function updateStatus($id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('روش درخواست نامعتبر است.');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(403);
            exit('درخواست نامعتبر است. لطفاً صفحه را دوباره بارگذاری کنید.');
        }

        $allowedStatuses = [
            'pending',
            'processing',
            'shipped',
            'delivered',
            'cancelled'
        ];

        $status = $_POST['status'] ?? '';

        if (!in_array($status, $allowedStatuses, true)) {
            http_response_code(400);
            exit('وضعیت سفارش معتبر نیست.');
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("
            UPDATE orders
            SET status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            ':status' => $status,
            ':id' => (int) $id
        ]);

        header('Location: ' . BASE_URL . '/admin/orders/show/' . (int) $id);
        exit;
    }
}
