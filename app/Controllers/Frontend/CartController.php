<?php

declare(strict_types=1);

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;

class CartController extends Controller
{
    /**
     * نمایش سبد خرید
     */
    public function index(): void
    {
        Session::start();

        $cart = Session::get('cart', []);

        $products = [];
        $total = 0;

        if (!empty($cart)) {
            $db = Database::getInstance()->getConnection();

            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));

            $stmt = $db->prepare("
                SELECT id, name, price, stock, image
                FROM products
                WHERE id IN ($placeholders)
                AND is_active = 1
            ");

            $stmt->execute($ids);

            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($rows as $product) {
                $id = (int) $product['id'];
                $qty = (int) $cart[$id];

                $product['quantity'] = $qty;
                $product['subtotal'] = (float) $product['price'] * $qty;

                $total += $product['subtotal'];

                $products[] = $product;
            }
        }

        $data = [
            'title' => 'سبد خرید | فروشگاه ایران',
            'products' => $products,
            'total' => $total,
            'csrfToken' => CSRF::token()
        ];

        $this->render(
            'frontend/cart/index',
            $data,
            'frontend/layouts/main'
        );
    }

    /**
     * افزودن محصول به سبد خرید
     */
    public function add(): void
    {
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('درخواست نامعتبر است. صفحه را تازه‌سازی کنید.');
        }

        $id = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($id <= 0) {
            header('Location: ' . BASE_URL . '/products');
            exit;
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("
            SELECT id, stock
            FROM products
            WHERE id = :id
            AND is_active = 1
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        $product = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$product || (int) $product['stock'] <= 0) {
            header('Location: ' . BASE_URL . '/products');
            exit;
        }

        $cart = Session::get('cart', []);

        $currentQuantity = (int) ($cart[$id] ?? 0);
        $newQuantity = min(
            $currentQuantity + $quantity,
            (int) $product['stock'],
            99
        );

        $cart[$id] = $newQuantity;

        Session::set('cart', $cart);

        header('Location: ' . BASE_URL . '/cart?added=1');
        exit;
    }
}
